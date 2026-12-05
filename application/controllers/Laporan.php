<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
        if (!in_array($this->session->userdata('role'), ['admin', 'manager'])) {
            redirect('dashboard');
        }
        $this->load->model('M_laporan');
    }

    public function index()
    {
        $jenis     = $this->input->get('jenis', TRUE) ?: 'stok';
        $status    = $this->input->get('status', TRUE) ?: '';
        $tgl_awal  = $this->input->get('tgl_awal', TRUE) ?: date('Y-m-01');
        $tgl_akhir = $this->input->get('tgl_akhir', TRUE) ?: date('Y-m-d');

        $hasil = [];
        if ($jenis === 'masuk') {
            $hasil = $this->M_laporan->get_laporan_masuk($tgl_awal, $tgl_akhir);
        } elseif ($jenis === 'keluar') {
            $hasil = $this->M_laporan->get_laporan_keluar($tgl_awal, $tgl_akhir);
        } else {
            $jenis = 'stok';
            $hasil = $this->M_laporan->get_laporan_stok($status);
        }

        $data = [
            'title'       => 'Laporan Stok & Mutasi',
            'active_menu' => 'laporan',
            'jenis'       => $jenis,
            'status'      => $status,
            'tgl_awal'    => $tgl_awal,
            'tgl_akhir'   => $tgl_akhir,
            'hasil'       => $hasil
        ];

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('v_laporan', $data);
        $this->load->view('templates/footer');
    }
}