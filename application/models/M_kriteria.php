<?php
class M_kriteria extends CI_Model {

    // Ambil semua data kriteria + Nama Warganya (JOIN)
    public function get_all_data() {
        $this->db->select('tb_kriteria.*, tb_warga.nama_lengkap, tb_warga.nik');
        $this->db->from('tb_kriteria');
        $this->db->join('tb_warga', 'tb_warga.id_warga = tb_kriteria.id_warga');
        return $this->db->get()->result_array();
    }

    // Fungsi untuk menyimpan data baru
    public function insert_data($data) {
        $this->db->insert('tb_kriteria', $data);
    }

    // Hapus data
    public function delete_data($id) {
        $this->db->where('id_kriteria', $id);
        $this->db->delete('tb_kriteria');
    }
    
    // Cek apakah warga ini sudah punya data kriteria? (Biar tidak dobel)
    public function cek_data($id_warga) {
        return $this->db->get_where('tb_kriteria', ['id_warga' => $id_warga])->num_rows();
    }
}