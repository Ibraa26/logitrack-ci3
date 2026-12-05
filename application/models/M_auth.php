<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_auth extends CI_Model {

    public function cek_user($username)
    {
        return $this->db->get_where('users', ['username' => $username])->row_array();
    }
}