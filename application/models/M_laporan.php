<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_laporan extends CI_Model {

    public function get_laporan_stok($status = '')
    {
        $this->db->select('b.*, k.nama_kategori, s.nama_supplier')
                 ->from('barang b')
                 ->join('kategori k', 'k.id_kategori = b.id_kategori', 'left')
                 ->join('supplier s', 's.id_supplier = b.id_supplier', 'left');

        if ($status === 'habis') {
            $this->db->where('b.stok', 0);
        } elseif ($status === 'menipis') {
            $this->db->where('b.stok >', 0);
            $this->db->where('b.stok <= b.stok_minimum', NULL, FALSE);
        } elseif ($status === 'aman') {
            $this->db->where('b.stok > b.stok_minimum', NULL, FALSE);
        }

        return $this->db->order_by('b.nama_barang', 'ASC')->get()->result_array();
    }

    public function get_laporan_masuk($tgl_awal, $tgl_akhir)
    {
        return $this->db->select('bm.*, b.kode_barang, b.nama_barang, b.satuan, s.nama_supplier, u.nama_lengkap')
                        ->from('barang_masuk bm')
                        ->join('barang b', 'b.id_barang = bm.id_barang', 'left')
                        ->join('supplier s', 's.id_supplier = bm.id_supplier', 'left')
                        ->join('users u', 'u.id_user = bm.id_user', 'left')
                        ->where('bm.tanggal_masuk >=', $tgl_awal)
                        ->where('bm.tanggal_masuk <=', $tgl_akhir)
                        ->order_by('bm.tanggal_masuk', 'ASC')
                        ->order_by('bm.id_masuk', 'ASC')
                        ->get()
                        ->result_array();
    }

    public function get_laporan_keluar($tgl_awal, $tgl_akhir)
    {
        return $this->db->select('bk.*, b.kode_barang, b.nama_barang, b.satuan, u.nama_lengkap')
                        ->from('barang_keluar bk')
                        ->join('barang b', 'b.id_barang = bk.id_barang', 'left')
                        ->join('users u', 'u.id_user = bk.id_user', 'left')
                        ->where('bk.tanggal_keluar >=', $tgl_awal)
                        ->where('bk.tanggal_keluar <=', $tgl_akhir)
                        ->order_by('bk.tanggal_keluar', 'ASC')
                        ->order_by('bk.id_keluar', 'ASC')
                        ->get()
                        ->result_array();
    }
}