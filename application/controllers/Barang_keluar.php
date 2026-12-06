<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Barang_keluar extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
        $this->load->model(['M_barang_keluar', 'M_barang']);
    }

    public function index()
    {
        $data = [
            'title'         => 'Barang Keluar',
            'active_menu'   => 'barang_keluar',
            'kode_otomatis' => $this->M_barang_keluar->generate_kode(),
            'barang'        => $this->M_barang->get_all(),
            'riwayat'       => $this->M_barang_keluar->get_all()
        ];

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('v_barang_keluar', $data);
        $this->load->view('templates/footer');
    }

    public function simpan()
    {
        $id_barang        = (int)$this->input->post('id_barang', TRUE);
        $jumlah           = (int)$this->input->post('jumlah', TRUE);
        $tanggal_keluar   = $this->input->post('tanggal_keluar', TRUE) ?: date('Y-m-d');
        $tujuan           = trim($this->input->post('tujuan', TRUE));
        $keterangan       = trim($this->input->post('keterangan', TRUE));
        $kode_transaksi   = trim($this->input->post('kode_transaksi', TRUE));

        if (!$id_barang || $jumlah < 1 || $tujuan === '') {
            $this->session->set_flashdata('error', 'Pilih barang, isi tujuan/penerima, dan masukkan jumlah keluar minimal 1.');
            redirect('barang_keluar');
        }

        $data_trx = [
            'kode_transaksi' => $kode_transaksi !== '' ? strtoupper($kode_transaksi) : $this->M_barang_keluar->generate_kode(),
            'id_barang'      => $id_barang,
            'jumlah'         => $jumlah,
            'tanggal_keluar' => $tanggal_keluar,
            'tujuan'         => $tujuan,
            'keterangan'     => $keterangan !== '' ? $keterangan : NULL,
            'id_user'        => (int)$this->session->userdata('id_user') ?: NULL
        ];

        $res = $this->M_barang_keluar->simpan_keluar($data_trx);
        if ($res['ok']) {
            $this->session->set_flashdata('success', $res['msg']);
        } else {
            $this->session->set_flashdata('error', $res['msg']);
        }

        redirect('barang_keluar');
    }

    public function hapus($id)
    {
        if (!in_array($this->session->userdata('role'), ['admin', 'manager'])) {
            redirect('barang_keluar');
        }

        if ($this->M_barang_keluar->hapus_keluar((int)$id)) {
            $this->session->set_flashdata('success', 'Transaksi barang keluar dihapus dan stok telah dikembalikan.');
        } else {
            $this->session->set_flashdata('error', 'Transaksi tidak ditemukan atau gagal dihapus.');
        }

        redirect('barang_keluar');
    }
}