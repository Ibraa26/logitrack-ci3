<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_users extends CI_Model {

    public function get_all()
    {
        return $this->db->order_by('FIELD(role, "admin", "manager", "staff")', '', FALSE)
                        ->order_by('nama_lengkap', 'ASC')
                        ->get('users')
                        ->result_array();
    }

    public function cek_username_unik($username, $exclude_id = null)
    {
        $this->db->where('username', $username);
        if ($exclude_id !== null) {
            $this->db->where('id_user !=', (int)$exclude_id);
        }
        return $this->db->count_all_results('users') === 0;
    }

    public function insert($data)
    {
        return $this->db->insert('users', $data);
    }

    public function update($id, $data)
    {
        return $this->db->where('id_user', (int)$id)->update('users', $data);
    }

    public function delete($id)
    {
        return $this->db->where('id_user', (int)$id)->delete('users');
    }
}