<?php
class User_model extends CI_Model {

    public function get_all_users() {
        return $this->db->get('users')->result_array();
    }

    public function get_user_by_id($id) {
        return $this->db->get_where('users', ['id' => $id])->row_array();
    }

    public function insert_user($data) {
        return $this->db->insert('users', $data);
    }

    public function get_user_loan_history($id) {
        // Contoh Join antara tabel peminjaman dan buku
        $this->db->select('peminjaman.*, buku.judul_buku');
        $this->db->from('peminjaman');
        $this->db->join('buku', 'buku.id = peminjaman.id_buku');
        $this->db->where('peminjaman.id_user', $id);
        return $this->db->get()->result_array();
    }
}