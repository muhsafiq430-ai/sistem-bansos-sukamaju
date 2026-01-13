<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Portal extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Tidak perlu cek login admin, karena ini untuk umum
    }

    public function index() {
        $this->load->view('v_portal');
    }

    public function cek_nik() {
        $nik = $this->input->post('nik');

        // --- MULAI PERBAIKAN LOGIKA DI SINI ---
        
        // 1. Cari dulu data Warga berdasarkan NIK
        // (Kita cari di tabel tb_warga dulu apakah NIK ini ada?)
        $warga = $this->db->get_where('tb_warga', ['nik' => $nik])->row_array();

        if($warga) {
            // Jika NIK ditemukan, baru kita cari nilainya di tabel penilaian
            // Ambil data nilai berdasarkan id_warga yang ketemu tadi
            $this->db->select('*');
            $this->db->from('tb_nilai');
            $this->db->where('id_warga', $warga['id_warga']);
            $hasil = $this->db->get()->row_array();

            if($hasil) {
                // Skenario 1: Datanya ada di warga DAN sudah dinilai
                $data['hasil'] = $hasil;
                $data['warga'] = $warga;
                $data['pesan'] = 'ditemukan';
            } else {
                // Skenario 2: Datanya ada di warga TAPI belum dinilai
                $data['warga'] = $warga;
                $data['pesan'] = 'belum_dinilai';
            }
        } else {
            // Skenario 3: NIK tidak terdaftar sama sekali
            $data['pesan'] = 'tidak_terdaftar';
        }

        // Tampilkan hasil ke halaman depan
        $this->load->view('v_portal', $data);
    }
}