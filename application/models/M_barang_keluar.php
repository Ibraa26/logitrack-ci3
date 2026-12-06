<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_barang_keluar extends CI_Model {

    public function get_all()
    {
        return $this->db->select('bk.*, b.kode_barang, b.nama_barang, b.satuan, b.lokasi_rak, u.nama_lengkap')
                        ->from('barang_keluar bk')
                        ->join('barang b', 'b.id_barang = bk.id_barang', 'left')
                        ->join('users u', 'u.id_user = bk.id_user', 'left')
                        ->order_by('bk.tanggal_keluar', 'DESC')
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

    public function simpan_keluar($data_trx)
    {
        $this->db->trans_start();

        $id_barang = (int)$data_trx['id_barang'];
        $jumlah    = (int)$data_trx['jumlah'];

        $barang = $this->db->get_where('barang', ['id_barang' => $id_barang])->row_array();
        if (!$barang) {
            $this->db->trans_complete();
            return ['ok' => false, 'msg' => 'Data barang tidak ditemukan.'];
        }

        if ((int)$barang['stok'] < $jumlah) {
            $this->db->trans_complete();
            return ['ok' => false, 'msg' => 'Stok tidak mencukupi. Sisa stok ' . $barang['nama_barang'] . ': ' . (int)$barang['stok'] . ' ' . $barang['satuan'] . '.'];
        }

        if (empty($data_trx['kode_transaksi'])) {
            $data_trx['kode_transaksi'] = $this->generate_kode();
        }

        $this->db->insert('barang_keluar', $data_trx);
        $this->db->where('id_barang', $id_barang)
                 ->set('stok', 'stok - ' . $jumlah, FALSE)
                 ->update('barang');

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            return ['ok' => false, 'msg' => 'Gagal menyimpan transaksi barang keluar.'];
        }

        return ['ok' => true, 'msg' => 'Transaksi barang keluar berhasil disimpan dan stok telah diperbarui.'];
    }

    public function hapus_keluar($id_keluar)
    {
        $this->db->trans_start();

        $trx = $this->db->get_where('barang_keluar', ['id_keluar' => (int)$id_keluar])->row_array();
        if (!$trx) {
            $this->db->trans_complete();
            return false;
        }

        $this->db->where('id_barang', (int)$trx['id_barang'])
                 ->set('stok', 'stok + ' . (int)$trx['jumlah'], FALSE)
                 ->update('barang');

        $this->db->where('id_keluar', (int)$id_keluar)->delete('barang_keluar');

        $this->db->trans_complete();
        return $this->db->trans_status();
    }
}