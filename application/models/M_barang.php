<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_barang extends CI_Model {

    public function get_all()
    {
        return $this->db->select('barang.*, kategori.nama_kategori, supplier.nama_supplier')
                        ->from('barang')
                        ->join('kategori', 'kategori.id_kategori = barang.id_kategori', 'left')
                        ->join('supplier', 'supplier.id_supplier = barang.id_supplier', 'left')
                        ->order_by('barang.kode_barang', 'ASC')
                        ->order_by('barang.id_barang', 'ASC')
                        ->get()
                        ->result_array();
    }

    public function generate_kode()
    {
        $row = $this->db->select_max('id_barang')->get('barang')->row();
        $next_id = ($row && $row->id_barang) ? ((int)$row->id_barang + 1) : 1;
        return 'BRG-' . str_pad($next_id, 4, '0', STR_PAD_LEFT);
    }

    public function cek_kode_unik($kode, $exclude_id = null)
    {
        $this->db->where('kode_barang', $kode);
        if ($exclude_id !== null) {
            $this->db->where('id_barang !=', $exclude_id);
        }
        return $this->db->count_all_results('barang') === 0;
    }

    public function insert($data, $petugas_id = null)
    {
        $this->db->trans_start();

        $this->db->insert('barang', $data);
        $id_barang_baru = (int)$this->db->insert_id();

        $stok_awal = isset($data['stok']) ? (int)$data['stok'] : 0;
        if ($id_barang_baru > 0 && $stok_awal > 0) {
            $this->load->model('M_barang_masuk');
            $log_masuk = [
                'kode_transaksi' => $this->M_barang_masuk->generate_kode(),
                'id_barang'      => $id_barang_baru,
                'id_supplier'    => !empty($data['id_supplier']) ? (int)$data['id_supplier'] : NULL,
                'jumlah'         => $stok_awal,
                'tanggal_masuk'  => date('Y-m-d'),
                'keterangan'     => 'Stok awal pendaftaran barang baru (' . $data['kode_barang'] . ')',
                'id_user'        => $petugas_id ? (int)$petugas_id : NULL
            ];
            $this->db->insert('barang_masuk', $log_masuk);
        }

        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    public function update($id, $data)
    {
        return $this->db->where('id_barang', $id)->update('barang', $data);
    }

    public function delete($id)
    {
        return $this->db->where('id_barang', $id)->delete('barang');
    }
}