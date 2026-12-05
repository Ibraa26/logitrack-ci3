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
        $role = $this->session->userdata('role');

        $data = [
            'title'          => 'Barang Keluar',
            'active_menu'    => 'barang_keluar',
            'can_delete'     => in_array($role, ['admin', 'manager']),
            'transaksi'      => $this->M_barang_keluar->get_all(),
            'barang'         => $this->M_barang->get_all(),
            'kode_transaksi' => $this->M_barang_keluar->generate_kode()
        ];

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('v_barang_keluar', $data);
        $this->load->view('templates/footer');
    }

    public function tambah()
    {
        $id_barang      = (int)$this->input->post('id_barang', TRUE);
        $jumlah         = (int)$this->input->post('jumlah', TRUE);
        $tujuan         = trim($this->input->post('tujuan', TRUE));
        $tanggal_keluar = $this->input->post('tanggal_keluar', TRUE);
        $kode_trx       = strtoupper(trim($this->input->post('kode_transaksi', TRUE)));

        if (!$id_barang || $jumlah <= 0 || $tujuan === '' || empty($tanggal_keluar)) {
            $this->session->set_flashdata('error', 'Barang, tujuan pengambilan, tanggal, dan jumlah keluar minimal 1 wajib diisi.');
            redirect('barang_keluar');
        }

        if ($kode_trx === '') {
            $kode_trx = $this->M_barang_keluar->generate_kode();
        }

        $data = [
            'kode_transaksi' => $kode_trx,
            'id_barang'      => $id_barang,
            'jumlah'         => $jumlah,
            'tujuan'         => $tujuan,
            'tanggal_keluar' => $tanggal_keluar,
            'keterangan'     => trim($this->input->post('keterangan', TRUE)),
            'id_user'        => (int)$this->session->userdata('id_user')
        ];

        $hasil = $this->M_barang_keluar->simpan_transaksi($data);
        $this->session->set_flashdata($hasil['status'] ? 'success' : 'error', $hasil['message']);
        redirect('barang_keluar');
    }

    public function hapus($id)
    {
        if (!in_array($this->session->userdata('role'), ['admin', 'manager'])) {
            redirect('barang_keluar');
        }

        $hasil = $this->M_barang_keluar->hapus_transaksi((int)$id);
        $this->session->set_flashdata($hasil['status'] ? 'success' : 'error', $hasil['message']);
        redirect('barang_keluar');
    }
}