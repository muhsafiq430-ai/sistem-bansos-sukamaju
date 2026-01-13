<?php
class M_warga extends CI_Model {

    // Ambil semua data warga dari database
    public function get_all_data() {
        return $this->db->get('tb_warga')->result_array();
    }

    // Simpan data baru ke database
    public function insert_data($data) {
        $this->db->insert('tb_warga', $data);
    }

    // Ambil 1 data spesifik (untuk diedit)
    public function get_by_id($id) {
        return $this->db->get_where('tb_warga', ['id_warga' => $id])->row_array();
    }

    // Update data yang sudah ada
    public function update_data($id, $data) {
        $this->db->where('id_warga', $id);
        $this->db->update('tb_warga', $data);
    }

    // Hapus data
    public function delete_data($id) {
        $this->db->where('id_warga', $id);
        $this->db->delete('tb_warga');
    }
}