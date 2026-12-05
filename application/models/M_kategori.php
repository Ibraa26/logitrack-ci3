<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_kategori extends CI_Model {

    public function get_all()
    {
        return $this->db->select('kategori.*, COUNT(barang.id_barang) AS total_barang')
                        ->from('kategori')
                        ->join('barang', 'barang.id_kategori = kategori.id_kategori', 'left')
                        ->group_by('kategori.id_kategori')
                        ->order_by('kategori.nama_kategori', 'ASC')
                        ->get()
                        ->result_array();
    }

    public function insert($data)
    {
        return $this->db->insert('kategori', $data);
    }

    public function update($id, $data)
    {
        return $this->db->where('id_kategori', $id)->update('kategori', $data);
    }

    public function delete($id)
    {
        return $this->db->where('id_kategori', $id)->delete('kategori');
    }
}