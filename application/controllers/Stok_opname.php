<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Stok_opname extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
        if (!in_array($this->session->userdata('role'), ['admin', 'manager'])) {
            redirect('dashboard');
        }
        $this->load->model(['M_stok_opname', 'M_barang']);
    }

    public function index()
    {
        $data = [
            'title'         => 'Stok Opname',
            'active_menu'   => 'stok_opname',
            'kode_otomatis' => $this->M_stok_opname->generate_kode(),
            'barang'        => $this->M_barang->get_all(),
            'riwayat'       => $this->M_stok_opname->get_all()
        ];

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('v_stok_opname', $data);
        $this->load->view('templates/footer');
    }

    public function simpan()
    {
        $id_barang      = (int)$this->input->post('id_barang', TRUE);
        $stok_fisik     = $this->input->post('stok_fisik', TRUE);
        $tanggal_opname = $this->input->post('tanggal_opname', TRUE) ?: date('Y-m-d');
        $alasan         = trim($this->input->post('alasan', TRUE));

        if (!$id_barang || $stok_fisik === '' || $stok_fisik === null || (int)$stok_fisik < 0 || $alasan === '') {
            $this->session->set_flashdata('error', 'Pilih barang, isi stok fisik (>= 0), dan tulis alasan penyesuaian.');
            redirect('stok_opname');
        }

        $id_user = (int)$this->session->userdata('id_user');
        $res = $this->M_stok_opname->simpan_opname($id_barang, (int)$stok_fisik, $tanggal_opname, $alasan, $id_user);

        if ($res['ok']) {
            $this->session->set_flashdata('success', $res['msg']);
        } else {
            $this->session->set_flashdata('error', $res['msg']);
        }

        redirect('stok_opname');
    }
}