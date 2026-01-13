<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Scoring extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('id_admin')) { redirect('auth'); }
        $this->load->model('M_kriteria'); // Ambil data mentah
        $this->load->model('M_scoring');  // Simpan hasil hitung
    }

    public function index() {
        $data['judul'] = 'Hasil Perankingan (Smart Scoring)';
        $data['hasil'] = $this->M_scoring->get_hasil_ranking();
        
        $this->load->view('templates/header', $data);
        $this->load->view('scoring/v_index', $data);
        $this->load->view('templates/footer');
    }

    // FUNGSI UTAMA: PROSES HITUNG
    public function hitung() {
        // 1. Ambil semua data kriteria warga
        $data_kriteria = $this->M_kriteria->get_all_data();

        // 2. Hapus hasil hitungan lama (Reset)
        $this->M_scoring->kosongkan_nilai();

        // 3. Looping: Hitung skor satu per satu warga
        foreach ($data_kriteria as $row) {
            
            // --- LOGIKA PEMBOBOTAN ---
            
            // C1. Penghasilan (Makin Kecil = Nilai Makin Besar)
            if ($row['penghasilan'] <= 500000) { $n1 = 100; }
            elseif ($row['penghasilan'] <= 1000000) { $n1 = 80; }
            elseif ($row['penghasilan'] <= 2000000) { $n1 = 50; }
            else { $n1 = 10; } // Gaji > 2 Juta nilainya kecil

            // C2. Tanggungan (Makin Banyak = Nilai Makin Besar)
            if ($row['jumlah_tanggungan'] >= 5) { $n2 = 100; }
            elseif ($row['jumlah_tanggungan'] >= 3) { $n2 = 80; }
            elseif ($row['jumlah_tanggungan'] >= 1) { $n2 = 50; }
            else { $n2 = 20; }

            // C3. Luas Lantai (Makin Sempit = Nilai Makin Besar)
            if ($row['luas_lantai'] <= 20) { $n3 = 100; }
            elseif ($row['luas_lantai'] <= 40) { $n3 = 70; }
            else { $n3 = 30; }

            // C4. Jenis Dinding
            if ($row['jenis_dinding'] == 'Bambu') { $n4 = 100; }
            elseif ($row['jenis_dinding'] == 'Kayu') { $n4 = 70; }
            else { $n4 = 20; } // Tembok

            // C5. Listrik
            if ($row['listrik_watt'] <= 450) { $n5 = 100; }
            elseif ($row['listrik_watt'] <= 900) { $n5 = 70; }
            else { $n5 = 20; }

            // --- RUMUS TOTAL SKOR ---
            // Kita bisa kasih bobot persen (Misal: Penghasilan 30%, dll)
            // Di sini kita pakai rata-rata saja biar simpel
            $total = ($n1 + $n2 + $n3 + $n4 + $n5) / 5;

            // Tentukan Status Kelayakan
            if ($total >= 80) { $status = 'Sangat Layak'; }
            elseif ($total >= 60) { $status = 'Layak'; }
            else { $status = 'Tidak Layak'; }

            // Siapkan data untuk disimpan
            $data_simpan = [
                'id_warga' => $row['id_warga'],
                'total_skor' => $total,
                'status_akhir' => $status,
                'tgl_penilaian' => date('Y-m-d')
            ];

            // Simpan ke tb_nilai
            $this->M_scoring->simpan_hasil($data_simpan);
        }

        // Selesai hitung, balik ke halaman tabel
        $this->session->set_flashdata('message', '<div class="alert alert-success">Perhitungan Selesai! Data berhasil diurutkan.</div>');
        redirect('scoring');
    }
}