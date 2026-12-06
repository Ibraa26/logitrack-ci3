<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Barang_masuk extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
        $this->load->model(['M_barang_masuk', 'M_barang', 'M_supplier']);
    }

    public function index()
    {
        $data = [
            'title'         => 'Barang Masuk',
            'active_menu'   => 'barang_masuk',
            'kode_otomatis' => $this->M_barang_masuk->generate_kode(),
            'barang'        => $this->M_barang->get_all(),
            'supplier'      => $this->M_supplier->get_all(),
            'riwayat'       => $this->M_barang_masuk->get_all()
        ];

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('v_barang_masuk', $data);
        $this->load->view('templates/footer');
    }

    public function simpan()
    {
        $id_barang      = (int)$this->input->post('id_barang', TRUE);
        $id_supplier    = $this->input->post('id_supplier', TRUE);
        $jumlah         = (int)$this->input->post('jumlah', TRUE);
        $tanggal_masuk  = $this->input->post('tanggal_masuk', TRUE) ?: date('Y-m-d');
        $keterangan     = trim($this->input->post('keterangan', TRUE));
        $kode_transaksi = trim($this->input->post('kode_transaksi', TRUE));

        if (!$id_barang || $jumlah < 1) {
            $this->session->set_flashdata('error', 'Pilih barang dan masukkan jumlah masuk minimal 1.');
            redirect('barang_masuk');
        }

        $data_trx = [
            'kode_transaksi' => $kode_transaksi !== '' ? strtoupper($kode_transaksi) : $this->M_barang_masuk->generate_kode(),
            'id_barang'      => $id_barang,
            'id_supplier'    => ($id_supplier !== '' && $id_supplier !== null) ? (int)$id_supplier : NULL,
            'jumlah'         => $jumlah,
            'tanggal_masuk'  => $tanggal_masuk,
            'keterangan'     => $keterangan !== '' ? $keterangan : NULL,
            'id_user'        => (int)$this->session->userdata('id_user') ?: NULL
        ];

        $res = $this->M_barang_masuk->simpan_masuk($data_trx);
        if ($res['ok']) {
            $this->session->set_flashdata('success', $res['msg']);
        } else {
            $this->session->set_flashdata('error', $res['msg']);
        }

        redirect('barang_masuk');
    }

    public function hapus($id)
    {
        if (!in_array($this->session->userdata('role'), ['admin', 'manager'])) {
            redirect('barang_masuk');
        }

        if ($this->M_barang_masuk->hapus_masuk((int)$id)) {
            $this->session->set_flashdata('success', 'Transaksi barang masuk berhasil dihapus dan stok telah disesuaikan.');
        } else {
            $this->session->set_flashdata('error', 'Transaksi tidak ditemukan atau gagal dihapus.');
        }

        redirect('barang_masuk');
    }
}