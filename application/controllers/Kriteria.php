<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kriteria extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('id_admin')) {
            redirect('auth');
        }
        $this->load->model('M_kriteria');
        $this->load->model('M_warga'); // Kita butuh data warga untuk Dropdown nanti
    }

    public function index() {
        $data['judul'] = 'Data Kriteria Ekonomi';
        $data['kriteria'] = $this->M_kriteria->get_all_data();
        
        $this->load->view('templates/header', $data);
        $this->load->view('kriteria/v_index', $data);
        $this->load->view('templates/footer');
    }

    public function tambah() {
        // Form Validasi
        $this->form_validation->set_rules('id_warga', 'Nama Warga', 'required');
        $this->form_validation->set_rules('penghasilan', 'Penghasilan', 'required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $data['judul'] = 'Input Kriteria Warga';
            // Ambil daftar warga buat isi dropdown pilihan
            $data['warga_list'] = $this->M_warga->get_all_data(); 
            
            $this->load->view('templates/header', $data);
            $this->load->view('kriteria/v_tambah', $data);
            $this->load->view('templates/footer');
        } else {
            // Cek dulu, warga ini sudah dinilai belum?
            $id_warga = $this->input->post('id_warga');
            if($this->M_kriteria->cek_data($id_warga) > 0) {
                $this->session->set_flashdata('message', '<div class="alert alert-warning">Warga ini sudah punya data kriteria! Edit saja.</div>');
                redirect('kriteria');
            }

            // Simpan Data
            $data = [
                'id_warga' => $id_warga,
                'penghasilan' => $this->input->post('penghasilan'),
                'jumlah_tanggungan' => $this->input->post('jumlah_tanggungan'),
                'luas_lantai' => $this->input->post('luas_lantai'),
                'jenis_dinding' => $this->input->post('jenis_dinding'),
                'listrik_watt' => $this->input->post('listrik_watt'),
            ];
            $this->M_kriteria->insert_data($data);
            $this->session->set_flashdata('message', '<div class="alert alert-success">Data Kriteria tersimpan!</div>');
            redirect('kriteria');
        }
    }
    
    public function hapus($id) {
        $this->M_kriteria->delete_data($id);
        redirect('kriteria');
    }
}