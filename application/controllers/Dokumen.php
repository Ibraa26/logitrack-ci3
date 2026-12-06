<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dokumen extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
        $this->load->database();
    }

    public function surat_jalan($id)
    {
        $id = (int)$id;

        $row = $this->db->select('bk.*, b.kode_barang, b.nama_barang, b.satuan, b.lokasi_rak, u.nama_lengkap AS nama_petugas')
                        ->from('barang_keluar bk')
                        ->join('barang b', 'b.id_barang = bk.id_barang', 'left')
                        ->join('users u', 'u.id_user = bk.id_user', 'left')
                        ->where('bk.id_keluar', $id)
                        ->get()
                        ->row_array();

        if (!$row) {
            $this->session->set_flashdata('error', 'Data transaksi barang keluar tidak ditemukan.');
            redirect('barang_keluar');
        }

        $data = [
            'title' => 'Surat Jalan — ' . $row['kode_transaksi'],
            'trx'   => $row
        ];

        $this->load->view('v_cetak_surat_jalan', $data);
    }

    public function berita_acara($id)
    {
        if (!in_array($this->session->userdata('role'), ['admin', 'manager'])) {
            redirect('dashboard');
        }

        $id = (int)$id;

        $row = $this->db->select('so.*, b.kode_barang, b.nama_barang, b.satuan, b.lokasi_rak, u.nama_lengkap AS nama_petugas')
                        ->from('stok_opname so')
                        ->join('barang b', 'b.id_barang = so.id_barang', 'left')
                        ->join('users u', 'u.id_user = so.id_user', 'left')
                        ->where('so.id_opname', $id)
                        ->get()
                        ->row_array();

        if (!$row) {
            $this->session->set_flashdata('error', 'Data stok opname tidak ditemukan.');
            redirect('stok_opname');
        }

        $data = [
            'title'  => 'Berita Acara — ' . $row['kode_opname'],
            'opname' => $row
        ];

        $this->load->view('v_cetak_berita_acara', $data);
    }
}