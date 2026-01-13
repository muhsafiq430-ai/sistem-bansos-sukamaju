<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Warga extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Wajib Login! Kalau belum login, tendang ke Auth
        if (!$this->session->userdata('id_admin')) {
            redirect('auth');
        }
        $this->load->model('M_warga'); // Load model yang tadi dibuat
    }

    // Halaman Utama: Menampilkan Tabel Warga
    public function index() {
        $data['judul'] = 'Data Warga';
        $data['warga'] = $this->M_warga->get_all_data(); // Ambil data dari model
        
        // Kita load view (tampilannya)
        $this->load->view('templates/header', $data); // Nanti kita buat header terpisah biar rapi
        $this->load->view('warga/v_index', $data);
        $this->load->view('templates/footer');
    }

    // Halaman Tambah Data
    public function tambah() {
        // Validasi Form
        $this->form_validation->set_rules('nik', 'NIK', 'required|numeric|is_unique[tb_warga.nik]');
        $this->form_validation->set_rules('nama', 'Nama Lengkap', 'required');

        if ($this->form_validation->run() == FALSE) {
            // Jika validasi gagal atau baru buka halaman
            $data['judul'] = 'Tambah Warga';
            $this->load->view('templates/header', $data);
            $this->load->view('warga/v_tambah');
            $this->load->view('templates/footer');
        } else {
            // Jika validasi sukses, simpan ke database
            $data = [
                'nik' => $this->input->post('nik'),
                'nama_lengkap' => $this->input->post('nama'),
                'alamat' => $this->input->post('alamat'),
                'rt_rw' => $this->input->post('rt_rw'),
                'pekerjaan' => $this->input->post('pekerjaan'),
            ];
            $this->M_warga->insert_data($data);
            $this->session->set_flashdata('message', '<div class="alert alert-success">Data berhasil ditambahkan!</div>');
            redirect('warga');
        }
    }

    // Fungsi Hapus
    public function hapus($id) {
        $this->M_warga->delete_data($id);
        $this->session->set_flashdata('message', '<div class="alert alert-danger">Data berhasil dihapus!</div>');
        redirect('warga');
    }
}