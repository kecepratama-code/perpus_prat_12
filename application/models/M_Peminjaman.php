<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_Peminjaman extends CI_Model {

    public function get_all_peminjaman($search = null, $status = null) {
        // Kita ambil nama_buku (bukan judul_buku) sesuai error tadi
        $this->db->select('peminjaman.*, anggota.nama_anggota, buku.nama_buku, buku.penerbit, buku.tahun_terbit');
        $this->db->from('peminjaman');
        $this->db->join('anggota', 'peminjaman.id_anggota = anggota.id_anggota');
        $this->db->join('buku', 'peminjaman.id_buku = buku.id_buku');

        // Fitur pencarian jika ada
        if ($search) {
            $this->db->group_start();
            $this->db->like('anggota.nama_anggota', $search);
            $this->db->or_like('buku.nama_buku', $search);
            $this->db->group_end();
        }

        // Fitur filter status jika ada
        if ($status) {
            $this->db->where('peminjaman.status', $status);
        }

        $this->db->order_by('peminjaman.id_peminjaman', 'DESC');
        return $this->db->get()->result_array();
    }
}