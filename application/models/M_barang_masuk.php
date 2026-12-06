<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_barang_masuk extends CI_Model {

    public function get_all()
    {
        return $this->db->select('bm.*, b.kode_barang, b.nama_barang, b.satuan, b.lokasi_rak, s.nama_supplier, u.nama_lengkap')
                        ->from('barang_masuk bm')
                        ->join('barang b', 'b.id_barang = bm.id_barang', 'left')
                        ->join('supplier s', 's.id_supplier = bm.id_supplier', 'left')
                        ->join('users u', 'u.id_user = bm.id_user', 'left')
                        ->order_by('bm.tanggal_masuk', 'DESC')
                        ->order_by('bm.id_masuk', 'DESC')
                        ->get()
                        ->result_array();
    }

    public function generate_kode()
    {
        $row =$this->db->select_max('id_masuk')->get('barang_masuk')->row();
        $next_id = ($row && $row->id_masuk) ? ((int)$row->id_masuk + 1) : 1;
        return 'TRX-IN-' . str_pad($next_id, 4, '0', STR_PAD_LEFT);
    }

    public function simpan_masuk($data_trx)
    {
        $this->db->trans_start();

        $id_barang = (int)$data_trx['id_barang'];
        $jumlah    = (int)$data_trx['jumlah'];

        $barang = $this->db->get_where('barang', ['id_barang' =>$id_barang])->row_array();
        if (!$barang) {$this->db->trans_complete();
            return ['ok' => false, 'msg' => 'Data barang tidak ditemukan.'];
        }

        if (empty($data_trx['kode_transaksi'])) {
            $data_trx['kode_transaksi'] =$this->generate_kode();
        }

        $this->db->insert('barang_masuk',$data_trx);
        $this->db->where('id_barang',$id_barang)
                 ->set('stok', 'stok + ' . $jumlah, FALSE)
                 ->update('barang');

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            return ['ok' => false, 'msg' => 'Gagal menyimpan transaksi barang masuk.'];
        }

        return ['ok' => true, 'msg' => 'Transaksi barang masuk berhasil disimpan dan stok telah ditambahkan.'];
    }

    public function hapus_masuk($id_masuk)
    {
        $this->db->trans_start();

        $trx = $this->db->get_where('barang_masuk', ['id_masuk' => (int)$id_masuk])->row_array();
        if (!$trx) {$this->db->trans_complete();
            return false;
        }

        $this->db->where('id_barang', (int)$trx['id_barang'])
                 ->set('stok', 'GREATEST(0, stok - ' . (int)$trx['jumlah'] . ')', FALSE)
                 ->update('barang');

        $this->db->where('id_masuk', (int)$id_masuk)->delete('barang_masuk');

        $this->db->trans_complete();
        return $this->db->trans_status();
    }
}