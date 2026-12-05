<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_barang_keluar extends CI_Model {

    public function get_all()
    {
        return $this->db->select('bk.*, b.kode_barang, b.nama_barang, b.satuan, b.lokasi_rak, u.nama_lengkap')
                        ->from('barang_keluar bk')
                        ->join('barang b', 'b.id_barang = bk.id_barang', 'left')
                        ->join('users u', 'u.id_user = bk.id_user', 'left')
                        ->order_by('bk.id_keluar', 'DESC')
                        ->get()
                        ->result_array();
    }

    public function generate_kode()
    {
        $row = $this->db->select_max('id_keluar')->get('barang_keluar')->row();
        $next_id = ($row && $row->id_keluar) ? ((int)$row->id_keluar + 1) : 1;
        return 'TRX-OUT-' . str_pad($next_id, 4, '0', STR_PAD_LEFT);
    }

    public function simpan_transaksi($data)
    {
        $barang = $this->db->get_where('barang', ['id_barang' => (int)$data['id_barang']])->row_array();
        if (!$barang) {
            return ['status' => FALSE, 'message' => 'Data barang tidak ditemukan.'];
        }

        if ((int)$barang['stok'] < (int)$data['jumlah']) {
            return [
                'status'  => FALSE,
                'message' => 'Stok tidak mencukupi! Sisa stok ' . $barang['nama_barang'] . ' hanya ' . $barang['stok'] . ' ' . $barang['satuan'] . '.'
            ];
        }

        $cek_kode = $this->db->where('kode_transaksi', $data['kode_transaksi'])->count_all_results('barang_keluar');
        if ($cek_kode > 0) {
            return ['status' => FALSE, 'message' => 'Nomor transaksi ' . $data['kode_transaksi'] . ' sudah digunakan.'];
        }

        $this->db->trans_start();

        $this->db->insert('barang_keluar', $data);

        $this->db->set('stok', 'stok - ' . (int)$data['jumlah'], FALSE)
                 ->where('id_barang', (int)$data['id_barang'])
                 ->update('barang');

        $this->db->trans_complete();

        if ($this->db->trans_status()) {
            return ['status' => TRUE, 'message' => 'Barang keluar berhasil dicatat dan stok otomatis berkurang.'];
        }
        return ['status' => FALSE, 'message' => 'Terjadi kesalahan saat menyimpan transaksi barang keluar.'];
    }

    public function hapus_transaksi($id_keluar)
    {
        $trx = $this->db->get_where('barang_keluar', ['id_keluar' => (int)$id_keluar])->row_array();
        if (!$trx) {
            return ['status' => FALSE, 'message' => 'Data transaksi tidak ditemukan.'];
        }

        $this->db->trans_start();

        $this->db->set('stok', 'stok + ' . (int)$trx['jumlah'], FALSE)
                 ->where('id_barang', (int)$trx['id_barang'])
                 ->update('barang');

        $this->db->where('id_keluar', (int)$id_keluar)->delete('barang_keluar');

        $this->db->trans_complete();

        if ($this->db->trans_status()) {
            return ['status' => TRUE, 'message' => 'Transaksi barang keluar dibatalkan dan stok dikembalikan ke gudang.'];
        }
        return ['status' => FALSE, 'message' => 'Gagal membatalkan transaksi barang keluar.'];
    }
}