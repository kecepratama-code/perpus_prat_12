<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_Auth extends CI_Model {

    public function cek_login($table, $where) {     
        return $this->db->get_where($table, $where);
    }

    public function registrasi_simpan($data_user, $data_anggota) {
        $this->db->trans_start();

        // 1. Simpan ke tabel 'user' untuk login
        $this->db->insert('user', $data_user);
        
        // 2. Ambil ID yang baru saja dibuat di tabel 'user'
        $user_id = $this->db->insert_id();

        // 3. Tambahkan ID tersebut ke data anggota sebagai penghubung
        $data_anggota['id_user'] = $user_id;

        // 4. Simpan ke tabel 'anggota'
        $this->db->insert('anggota', $data_anggota);

        $this->db->trans_complete();
        return $this->db->trans_status();
    }
}