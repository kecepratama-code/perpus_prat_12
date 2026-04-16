<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->model('M_Auth');
        $this->load->helper('url');
        $this->load->library('session');
    }

    public function index() {
        // Jika sudah login, langsung lempar ke dashboard masing-masing
        if($this->session->userdata('status') == "login"){
            $role = $this->session->userdata('role');
            if ($role == 'admin' || $role == 'petugas') {
                redirect('admin/dashboard');
            } else {
                redirect('peminjam/dashboard');
            }
        }
        $this->load->view('auth/login');
    }

    public function proses_login() {
        $user = $this->input->post('username');
        $pass = $this->input->post('pwd'); // Pastikan di view login name-nya 'pwd'

        $where = array('username' => $user, 'pwd' => $pass);
        $cek = $this->M_Auth->cek_login("user", $where)->row_array();

        if ($cek) {
            $data_session = array(
                'id_user' => $cek['id'], // Berdasarkan screenshot, kolomnya adalah 'id'
                'nama'    => $cek['nama'],
                'role'    => $cek['role'],
                'status'  => "login"
            );
            $this->session->set_userdata($data_session);

            // Redirect berdasarkan role yang ada di database Anda
            if ($cek['role'] == 'admin' || $cek['role'] == 'petugas') {
                redirect('admin/dashboard');
            } else {
                // Jika role adalah 'user' atau 'anggota', arahkan ke peminjam
                redirect('peminjam/dashboard');
            }
        } else {
            $this->session->set_flashdata('error', 'Username atau Password salah!');
            redirect('auth');
        }
    }

    public function registrasi() {
        $this->load->view('auth/registrasi');
    }

    public function proses_registrasi() {
        $username = $this->input->post('username');

        // 1. CEK DUPLIKAT USERNAME
        $cek_user = $this->db->get_where('user', array('username' => $username))->num_rows();

        if ($cek_user > 0) {
            $this->session->set_flashdata('error', 'Username "' . $username . '" sudah terdaftar.');
            redirect('auth/registrasi');
        } else {
            // 2. DATA UNTUK TABEL USER
            $data_user = array(
                'nama'     => $this->input->post('nama'), 
                'username' => $username,
                'pwd'      => $this->input->post('password'), // Pastikan ini sesuai input view
                'role'     => 'user' // Default role saat daftar adalah 'user'
            );

            // 3. DATA UNTUK TABEL ANGGOTA (Jika Anda memisahkan data profil)
            $data_anggota = array(
                'nis'     => $this->input->post('nis'),
                'kelas'   => $this->input->post('kelas'),
                'jurusan' => $this->input->post('jurusan'),
                'no_telp' => $this->input->post('no_telp')
            );

            $simpan = $this->M_Auth->registrasi_simpan($data_user, $data_anggota);

            if ($simpan) {
                $this->session->set_flashdata('sukses', 'Registrasi Berhasil! Silakan Login.');
                redirect('auth');
            } else {
                $this->session->set_flashdata('error', 'Gagal registrasi!');
                redirect('auth/registrasi');
            }
        }
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('auth');
    }
}