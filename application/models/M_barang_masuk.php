<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_barang_masuk extends CI_Model {

    public function get_all()
    {
        return $this->db->select('bm.*, b.kode_barang, b.nama_barang, b.satuan, s.nama_supplier, u.nama_lengkap')
                        ->from('barang_masuk bm')
                        ->join('barang b', 'b.id_barang = bm.id_barang', 'left')
                        ->join('supplier s', 's.id_supplier = bm.id_supplier', 'left')
                        ->join('users u', 'u.id_user = bm.id_user', 'left')
                        ->order_by('bm.id_masuk', 'DESC')
                        ->get()
                        ->result_array();
    }

    public function generate_kode()
    {
        $row = $this->db->select_max('id_masuk')->get('barang_masuk')->row();
        $next_id = ($row && $row->id_masuk) ? ((int)$row->id_masuk + 1) : 1;
        return 'TRX-IN-' . str_pad($next_id, 4, '0', STR_PAD_LEFT);
    }

    public function simpan_transaksi($data)
    {
        $this->db->trans_start();

        $this->db->insert('barang_masuk', $data);

        $this->db->set('stok', 'stok + ' . (int)$data['jumlah'], FALSE)
                 ->where('id_barang', (int)$data['id_barang'])
                 ->update('barang');

        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    public function hapus_transaksi($id_masuk)
    {
        $trx = $this->db->get_where('barang_masuk', ['id_masuk' => (int)$id_masuk])->row_array();
        if (!$trx) {
            return ['status' => FALSE, 'message' => 'Data transaksi tidak ditemukan.'];
        }

        $barang = $this->db->get_where('barang', ['id_barang' => (int)$trx['id_barang']])->row_array();
        if ($barang && (int)$barang['stok'] < (int)$trx['jumlah']) {
            return [
                'status'  => FALSE,
                'message' => 'Transaksi gagal dibatalkan karena sebagian stok barang ini sudah terpakai/keluar.'
            ];
        }

        $this->db->trans_start();

        $this->db->set('stok', 'stok - ' . (int)$trx['jumlah'], FALSE)
                 ->where('id_barang', (int)$trx['id_barang'])
                 ->update('barang');

        $this->db->where('id_masuk', (int)$id_masuk)->delete('barang_masuk');

        $this->db->trans_complete();

        if ($this->db->trans_status()) {
            return ['status' => TRUE, 'message' => 'Transaksi barang masuk dibatalkan dan stok dikembalikan.'];
        }
        return ['status' => FALSE, 'message' => 'Terjadi kesalahan saat membatalkan transaksi.'];
    }
}