<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Cek apakah sudah login?
        if (!$this->session->userdata('id_admin')) {
            redirect('auth');
        }
    }

    public function index() {
        // 1. Ambil data user dari session
        $data['nama'] = $this->session->userdata('username'); 
        $data['level'] = 'Administrator'; 
        $data['judul'] = 'Dashboard Sistem Bansos';

        // 2. Hitung Statistik untuk Widget (Supaya tidak error di view)
        // Gunakan angka 0 jika tabel masih kosong untuk mencegah error
        $data['total_warga'] = $this->db->count_all('tb_warga');
        $data['total_kriteria'] = $this->db->count_all('tb_kriteria');
        $data['sudah_dinilai'] = $this->db->count_all('tb_nilai');
        
        // Hitung manual yang layak
        $this->db->where('status_akhir', 'Sangat Layak');
        $this->db->or_where('status_akhir', 'Layak');
        $data['penerima_layak'] = $this->db->count_all_results('tb_nilai');

        // 3. Load Tampilan
        $this->load->view('templates/header', $data);
        $this->load->view('v_dashboard', $data);
        $this->load->view('templates/footer');
    }

} // <--- KURUNG INI YANG TADI HILANG! (JANGAN DIHAPUS)