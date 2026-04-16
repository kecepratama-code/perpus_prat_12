<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_perpustakaan extends CI_Model {

    // Fungsi universal untuk mengambil data dari tabel manapun
    public function get_data($table) {
        return $this->db->get($table);
    }

    // --- TAMBAHAN BARU: Fungsi universal untuk menghitung jumlah baris ---
    // Anda bisa menggunakannya untuk tabel apa saja (buku, anggota, dll)
    public function count_data($table) {
        return $this->db->count_all($table);
    }

    // Fungsi untuk input data
    public function insert_data($data, $table) {
        $this->db->insert($table, $data);
    }

    // Fungsi untuk update data
    public function update_data($where, $data, $table) {
        $this->db->where($where);
        $this->db->update($table, $data);
    }

    // Fungsi untuk hapus data
    public function delete_data($where, $table) {
        $this->db->where($where);
        $this->db->delete($table);
    }
}