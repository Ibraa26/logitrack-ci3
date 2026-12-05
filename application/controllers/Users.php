<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Users extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
        if ($this->session->userdata('role') !== 'admin') {
            redirect('dashboard');
        }
        $this->load->model('M_users');
    }

    public function index()
    {
        $data = [
            'title'       => 'Kelola Pengguna',
            'active_menu' => 'users',
            'users'       => $this->M_users->get_all()
        ];

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('v_users', $data);
        $this->load->view('templates/footer');
    }

    public function tambah()
    {
        $nama     = trim($this->input->post('nama_lengkap', TRUE));
        $username = strtolower(trim($this->input->post('username', TRUE)));
        $password = trim($this->input->post('password', TRUE));
        $role     = $this->input->post('role', TRUE);

        if ($nama === '' || $username === '' || $password === '' || !in_array($role, ['admin', 'manager', 'staff'])) {
            $this->session->set_flashdata('error', 'Semua kolom wajib diisi dengan benar.');
            redirect('users');
        }

        if (!$this->M_users->cek_username_unik($username)) {
            $this->session->set_flashdata('error', 'Username "' . $username . '" sudah digunakan akun lain.');
            redirect('users');
        }

        $data = [
            'nama_lengkap' => $nama,
            'username'     => $username,
            'password'     => password_hash($password, PASSWORD_DEFAULT),
            'role'         => $role
        ];

        $this->M_users->insert($data);
        $this->session->set_flashdata('success', 'Pengguna baru berhasil ditambahkan.');
        redirect('users');
    }

    public function edit()
    {
        $id       = (int)$this->input->post('id_user', TRUE);
        $nama     = trim($this->input->post('nama_lengkap', TRUE));
        $username = strtolower(trim($this->input->post('username', TRUE)));
        $password = trim($this->input->post('password', TRUE));
        $role     = $this->input->post('role', TRUE);

        if (!$id || $nama === '' || $username === '' || !in_array($role, ['admin', 'manager', 'staff'])) {
            $this->session->set_flashdata('error', 'Data pengguna tidak lengkap.');
            redirect('users');
        }

        if (!$this->M_users->cek_username_unik($username, $id)) {
            $this->session->set_flashdata('error', 'Username "' . $username . '" sudah digunakan akun lain.');
            redirect('users');
        }

        // Cegah admin mengubah role akunnya sendiri agar tidak terkunci dari menu admin
        if ($id === (int)$this->session->userdata('id_user') && $role !== 'admin') {
            $this->session->set_flashdata('error', 'Anda tidak dapat menurunkan role akun yang sedang digunakan.');
            redirect('users');
        }

        $data = [
            'nama_lengkap' => $nama,
            'username'     => $username,
            'role'         => $role
        ];

        if ($password !== '') {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $this->M_users->update($id, $data);

        // Perbarui session jika mengedit profil sendiri
        if ($id === (int)$this->session->userdata('id_user')) {
            $this->session->set_userdata([
                'nama_lengkap' => $nama,
                'username'     => $username
            ]);
        }

        $this->session->set_flashdata('success', 'Data pengguna berhasil diperbarui.');
        redirect('users');
    }

    public function hapus($id)
    {
        $id = (int)$id;
        if ($id === (int)$this->session->userdata('id_user')) {
            $this->session->set_flashdata('error', 'Akun yang sedang aktif login tidak dapat dihapus.');
            redirect('users');
        }

        $this->M_users->delete($id);
        $this->session->set_flashdata('success', 'Akun pengguna berhasil dihapus.');
        redirect('users');
    }
}