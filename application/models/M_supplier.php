<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_supplier extends CI_Model {

    public function get_all()
    {
        return $this->db->order_by('nama_supplier', 'ASC')->get('supplier')->result_array();
    }

    public function insert($data)
    {
        return $this->db->insert('supplier', $data);
    }

    public function update($id, $data)
    {
        return $this->db->where('id_supplier', $id)->update('supplier', $data);
    }

    public function delete($id)
    {
        return $this->db->where('id_supplier', $id)->delete('supplier');
    }
}