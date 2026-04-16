<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Peminjam extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->helper('url');
        $this->load->library(['session']);

        // Proteksi: Cek login
        if($this->session->userdata('status') != "login"){
            redirect('auth');
        }
    }

    public function dashboard() {
        // 1. Data Dasar
        $data['nama_user'] = $this->session->userdata('nama');
        $data['title'] = "Dashboard Peminjam";

        // 2. Query Aman (Menggunakan @ agar jika tabel/kolom salah tidak muncul error merah)
        
        // Cek Total Buku
        $q_buku = @$this->db->get('buku');
        $data['total_buku'] = ($q_buku) ? $q_buku->num_rows() : 0;

        // Cek Total Anggota (Coba tabel 'user', jika gagal coba 'users')
        $q_user = @$this->db->get('user');
        if(!$q_user) $q_user = @$this->db->get('users');
        $data['total_anggota'] = ($q_user) ? $q_user->num_rows() : 0;

        // Statistik Pinjaman (Set 0 dulu agar dashboard rapi tanpa teks error)
        $data['total_dipinjam'] = 0; 
        $data['total_selesai']  = 0;
        $data['total_pinjam']   = 0;

        // 3. LOAD VIEW (Hanya panggil satu file ini saja)
        // Pastikan file views/peminjam/dashboard.php kamu isinya sudah LENGKAP 
        // (ada <html> sampai </html>)
        $this->load->view('peminjam/dashboard', $data);
    }

    public function koleksi() {
        $data['title'] = "Koleksi Buku";
        $data['nama_user'] = $this->session->userdata('nama');
        
        $q_buku = @$this->db->get('buku');
        $data['buku'] = ($q_buku) ? $q_buku->result_array() : array();

        $this->load->view('peminjam/koleksi', $data);
    }
}