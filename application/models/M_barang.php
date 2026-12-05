<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_barang extends CI_Model {

    public function get_all()
    {
        return $this->db->select('barang.*, kategori.nama_kategori, supplier.nama_supplier')
                        ->from('barang')
                        ->join('kategori', 'kategori.id_kategori = barang.id_kategori', 'left')
                        ->join('supplier', 'supplier.id_supplier = barang.id_supplier', 'left')
                        ->order_by('barang.id_barang', 'DESC')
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

    public function insert($data)
    {
        return $this->db->insert('barang', $data);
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