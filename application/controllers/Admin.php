<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Cek Login
        if($this->session->userdata('status') != "login"){
            redirect(base_url("index.php/auth"));
        }

        // Cek Role
        $role = $this->session->userdata('role');
        if (! in_array($role, array('admin', 'petugas'))) {
            redirect(base_url("index.php/peminjam/dashboard"));
        }

        // Load Models
        $this->load->model(['M_perpustakaan', 'M_Auth', 'M_Peminjaman']); 
        $this->load->library('form_validation');
    }

    public function dashboard() {
        $data['title'] = "Dashboard Admin";
        $data['total_buku'] = $this->db->count_all('buku');
        $data['total_anggota'] = $this->db->where('role', 'anggota')->from('user')->count_all_results();
        // Perbaikan: sesuaikan nama kolom status (apakah 'status' atau 'status_peminjaman'?)
        $data['total_pinjam'] = $this->db->where('status', 'dipinjam')->from("peminjaman")->count_all_results();
        
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('admin/dashboard', $data);
        $this->load->view('templates/footer');
    }

    // --- MANAJEMEN BUKU (TAMBAHAN UNTUK FIX 404) ---

    public function koleksi_buku() {
        $search = $this->input->get('q');
        $this->db->from('buku');
        if ($search) {
            $this->db->group_start()
                     ->like('judul_buku', $search)
                     ->or_like('penerbit', $search)
                     ->group_end();
        }
        $data['buku'] = $this->db->get()->result_array();
        $data['q'] = $search;
        $data['title'] = "Koleksi Buku";

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('admin/koleksi_buku', $data);
        $this->load->view('templates/footer');
    }

    public function tambah_buku() {
        $data_buku = array(
            'judul_buku' => $this->input->post('judul_buku'),
            'penulis'    => $this->input->post('penulis'),
            'penerbit'   => $this->input->post('penerbit'),
            'tahun_terbit' => $this->input->post('tahun_terbit'),
            'stok'       => $this->input->post('stok')
        );
        $this->db->insert('buku', $data_buku);
        $this->session->set_flashdata('pesan', '<div class="alert alert-success">Buku Berhasil Ditambah!</div>');
        redirect('admin/koleksi_buku');
    }

    public function edit_buku($id) {
        $data['title'] = "Edit Buku";
        $data['buku'] = $this->db->get_where('buku', array('id_buku' => $id))->row_array();

        if ($this->input->post()) {
            $update = array(
                'judul_buku' => $this->input->post('judul_buku'),
                'penulis'    => $this->input->post('penulis'),
                'penerbit'   => $this->input->post('penerbit'),
                'tahun_terbit' => $this->input->post('tahun_terbit'),
                'stok'       => $this->input->post('stok')
            );
            $this->db->where('id_buku', $id);
            $this->db->update('buku', $update);
            $this->session->set_flashdata('pesan', '<div class="alert alert-info">Buku Berhasil Diupdate!</div>');
            redirect('admin/koleksi_buku');
        } else {
            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar', $data);
            $this->load->view('admin/edit_buku', $data);
            $this->load->view('templates/footer');
        }
    }

    public function hapus_buku($id) {
        $this->db->delete('buku', array('id_buku' => $id));
        $this->session->set_flashdata('pesan', '<div class="alert alert-danger">Buku Berhasil Dihapus!</div>');
        redirect('admin/koleksi_buku');
    }

    // --- MANAJEMEN ANGGOTA ---

    public function data_anggota() {
        $search = $this->input->get('q');
        $this->db->select('user.id, user.nama, user.username, anggota.nis, anggota.kelas, anggota.jurusan, anggota.nama_anggota, anggota.no_telp');
        $this->db->from('user');
        $this->db->join('anggota', 'anggota.id_user = user.id', 'left');
        $this->db->where('user.role', 'anggota');
        if ($search) {
            $this->db->group_start()
                     ->like('user.nama', $search)
                     ->or_like('user.username', $search)
                     ->group_end();
        }
        $data['anggota'] = $this->db->get()->result_array();
        $data['q'] = $search;
        $data['title'] = "Data Anggota";

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('admin/data_anggota', $data);
        $this->load->view('templates/footer');
    }

    public function simpan_anggota() {
        $username = $this->input->post('username');
        $cek_user = $this->db->get_where('user', array('username' => $username))->num_rows();

        if ($cek_user > 0) {
            $this->session->set_flashdata('pesan', '<div class="alert alert-danger">Username sudah terdaftar.</div>');
            redirect('admin/data_anggota');
            return;
        }

        $nama = $this->input->post('nama');
        $data_user = array(
            'nama' => $nama, 
            'username' => $username, 
            'pwd' => password_hash($this->input->post('password'), PASSWORD_DEFAULT), 
            'role' => 'anggota'
        );
        $data_anggota = array(
            'nis' => $this->input->post('nis'), 
            'nama_anggota' => $nama, 
            'kelas' => $this->input->post('kelas'), 
            'jurusan' => $this->input->post('jurusan'), 
            'no_telp' => $this->input->post('no_telp')
        );

        $this->M_Auth->registrasi_simpan($data_user, $data_anggota);
        redirect('admin/data_anggota');
    }

    public function hapus_anggota($id) {
        $this->db->trans_start();
        $this->db->delete('anggota', array('id_user' => $id));
        $this->db->delete('user', array('id' => $id));
        $this->db->trans_complete();
        redirect('admin/data_anggota');
    }

    // --- TRANSAKSI ---

    public function transaksi() {
        $search = $this->input->get('q');
        $status = $this->input->get('status');
        $data['transaksi'] = $this->M_Peminjaman->get_all_peminjaman($search, $status);
        $data['q'] = $search;
        $data['status'] = $status;
        $data['title'] = "Transaksi Peminjaman";

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('admin/transaksi', $data);
        $this->load->view('templates/footer');
    }

    public function kembalikan($id) {
        $pinjam = $this->db->get_where('peminjaman', array('id_peminjaman' => $id))->row();
        if ($pinjam) {
            $data_update = array('status' => 'kembali', 'tanggal_kembali' => date('Y-m-d'));
            $this->db->where('id_peminjaman', $id);
            $this->db->update('peminjaman', $data_update);

            $buku = $this->db->get_where('buku', array('id_buku' => $pinjam->id_buku))->row();
            if ($buku) {
                $this->db->where('id_buku', $pinjam->id_buku);
                $this->db->update('buku', array('stok' => $buku->stok + 1));
            }
        }
        redirect('admin/transaksi');
    }
}