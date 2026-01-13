<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('id_admin')) { redirect('auth'); }
        $this->load->model('M_scoring'); // Kita pinjam model scoring yang sudah ada
    }

    public function index() {
        $data['judul'] = 'Laporan Hasil Seleksi';
        $data['hasil'] = $this->M_scoring->get_hasil_ranking(); // Ambil data ranking
        
        $this->load->view('laporan/v_cetak', $data); // Halaman khusus cetak (tanpa header/footer web)
    }
}