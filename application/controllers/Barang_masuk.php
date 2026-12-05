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
        $role = $this->session->userdata('role');

        $data = [
            'title'          => 'Barang Masuk',
            'active_menu'    => 'barang_masuk',
            'can_delete'     => in_array($role, ['admin', 'manager']),
            'transaksi'      => $this->M_barang_masuk->get_all(),
            'barang'         => $this->M_barang->get_all(),
            'supplier'       => $this->M_supplier->get_all(),
            'kode_transaksi' => $this->M_barang_masuk->generate_kode()
        ];

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('v_barang_masuk', $data);
        $this->load->view('templates/footer');
    }

    public function tambah()
    {
        $id_barang     = (int)$this->input->post('id_barang', TRUE);
        $id_supplier   = $this->input->post('id_supplier', TRUE);
        $jumlah        = (int)$this->input->post('jumlah', TRUE);
        $tanggal_masuk = $this->input->post('tanggal_masuk', TRUE);
        $kode_trx      = strtoupper(trim($this->input->post('kode_transaksi', TRUE)));

        if (!$id_barang || $jumlah <= 0 || empty($tanggal_masuk)) {
            $this->session->set_flashdata('error', 'Pilih barang, tanggal, dan jumlah masuk minimal 1.');
            redirect('barang_masuk');
        }

        if ($kode_trx === '') {
            $kode_trx = $this->M_barang_masuk->generate_kode();
        }

        $data = [
            'kode_transaksi' => $kode_trx,
            'id_barang'      => $id_barang,
            'id_supplier'    => $id_supplier !== '' ? (int)$id_supplier : NULL,
            'jumlah'         => $jumlah,
            'tanggal_masuk'  => $tanggal_masuk,
            'keterangan'     => trim($this->input->post('keterangan', TRUE)),
            'id_user'        => (int)$this->session->userdata('id_user')
        ];

        if ($this->M_barang_masuk->simpan_transaksi($data)) {
            $this->session->set_flashdata('success', 'Barang masuk berhasil dicatat dan stok otomatis bertambah.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menyimpan transaksi. Pastikan nomor transaksi belum digunakan.');
        }

        redirect('barang_masuk');
    }

    public function hapus($id)
    {
        if (!in_array($this->session->userdata('role'), ['admin', 'manager'])) {
            redirect('barang_masuk');
        }

        $hasil = $this->M_barang_masuk->hapus_transaksi((int)$id);
        $this->session->set_flashdata($hasil['status'] ? 'success' : 'error', $hasil['message']);
        redirect('barang_masuk');
    }
}