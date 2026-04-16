<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Cek login jika perlu, agar dashboard tidak bisa diakses sembarang orang
        // if (!$this->session->userdata('email')) { redirect('auth'); }
        
        $this->load->model('User_model');
        $this->load->library('form_validation');
    }

    /**
     * Dashboard Utama User
     */
    public function index() {
        $data['title'] = "Dashboard Peminjaman";
        // Mengambil data user yang sedang login dari session
        $data['user'] = $this->db->get_where('users', ['email' => $this->session->userdata('email')])->row_array();
        
        // Memanggil komponen template secara lengkap agar layout tidak berantakan
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data); // Pastikan sidebar dipanggil
        $this->load->view('templates/topbar', $data);    // Pastikan topbar dipanggil
        $this->load->view('user/index', $data);        // Konten utama
        $this->load->view('templates/footer');
    }

    /**
     * Profil User & Riwayat Peminjaman
     */
    public function profile($id = null) {
        // Jika ID kosong, ambil ID dari session (user lihat profil sendiri)
        if ($id === null) {
            $user_session = $this->db->get_where('users', ['email' => $this->session->userdata('email')])->row_array();
            $id = $user_session['id'];
        }

        $data['title']   = "Profil Saya";
        $data['user']    = $this->User_model->get_user_by_id($id);
        $data['history'] = $this->User_model->get_user_loan_history($id);

        if (!$data['user']) {
            show_404();
        }

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('user/profile', $data);
        $this->load->view('templates/footer');
    }

    /**
     * Tambah User Baru
     */
    public function add() {
        $this->form_validation->set_rules('nama', 'Nama', 'required|trim');
        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email|is_unique[users.email]');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = "Tambah Anggota";
            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar', $data);
            $this->load->view('templates/topbar', $data);
            $this->load->view('user/add_form', $data);
            $this->load->view('templates/footer');
        } else {
            $save_data = [
                'nama'   => htmlspecialchars($this->input->post('nama', true)),
                'email'  => htmlspecialchars($this->input->post('email', true)),
                'status' => 'aktif',
                'date_created' => time()
            ];
            
            $this->User_model->insert_user($save_data);
            $this->session->set_flashdata('message', '<div class="alert alert-success">User berhasil ditambahkan!</div>');
            redirect('user');
        }
    }

    /**
     * Hapus User
     */
    public function delete($id) {
        $this->User_model->delete_user($id);
        $this->session->set_flashdata('message', '<div class="alert alert-danger">User berhasil dihapus!</div>');
        redirect('user');
    }
}