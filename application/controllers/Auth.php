<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library('form_validation');
    }

    public function index() {
        if ($this->session->userdata('id_admin')) {
            redirect('dashboard');
        }

        $this->form_validation->set_rules('username', 'Username', 'trim|required');
        $this->form_validation->set_rules('password', 'Password', 'trim|required');

        if ($this->form_validation->run() == false) {
            $this->load->view('v_login');
        } else {
            $this->_login();
        }
    }

    private function _login() {
        $username = $this->input->post('username');
        $password = $this->input->post('password');

        if ($username == 'admin' && $password == 'admin123') {
            $data = [
                'id_admin' => 1,
                'username' => 'admin' // Pastikan ini tersimpan
            ];
            $this->session->set_userdata($data);
            redirect('dashboard');
        } else {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Password Salah!</div>');
            redirect('auth');
        }
    }

    // --- FUNGSI LOGOUT YANG DIPERBAIKI ---
    public function logout() {
        // Hapus data sesi secara spesifik
        $this->session->unset_userdata('id_admin');
        $this->session->unset_userdata('username');
        
        // Hancurkan sesi sepenuhnya
        $this->session->sess_destroy();

        // Redirect ke halaman login
        redirect('auth');
    }
}