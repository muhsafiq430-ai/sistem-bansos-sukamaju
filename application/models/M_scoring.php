<?php
class M_scoring extends CI_Model {

    // Ambil hasil ranking yang sudah diurutkan dari nilai tertinggi
    public function get_hasil_ranking() {
        $this->db->select('tb_nilai.*, tb_warga.nama_lengkap, tb_warga.nik, tb_warga.alamat');
        $this->db->from('tb_nilai');
        $this->db->join('tb_warga', 'tb_warga.id_warga = tb_nilai.id_warga');
        $this->db->order_by('total_skor', 'DESC'); // Urutkan dari skor terbesar (Prioritas)
        return $this->db->get()->result_array();
    }

    // Kosongkan tabel nilai sebelum hitung ulang (biar tidak dobel)
    public function kosongkan_nilai() {
        $this->db->truncate('tb_nilai'); 
    }

    // Simpan hasil hitungan
    public function simpan_hasil($data) {
        $this->db->insert('tb_nilai', $data);
    }
}