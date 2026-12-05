<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kategori extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
        if (!in_array($this->session->userdata('role'), ['admin', 'manager'])) {
            redirect('dashboard');
        }
        $this->load->model('M_kategori');
    }

    public function index()
    {
        $data = [
            'title'       => 'Kategori Barang',
            'active_menu' => 'kategori',
            'kategori'    => $this->M_kategori->get_all()
        ];

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('v_kategori', $data);
        $this->load->view('templates/footer');
    }

    public function tambah()
    {
        $nama = trim($this->input->post('nama_kategori', TRUE));
        if ($nama !== '') {
            $this->M_kategori->insert(['nama_kategori' => $nama]);
            $this->session->set_flashdata('success', 'Kategori berhasil ditambahkan.');
        }
        redirect('kategori');
    }

    public function edit()
    {
        $id   = (int)$this->input->post('id_kategori', TRUE);
        $nama = trim($this->input->post('nama_kategori', TRUE));
        if ($id && $nama !== '') {
            $this->M_kategori->update($id, ['nama_kategori' => $nama]);
            $this->session->set_flashdata('success', 'Kategori berhasil diperbarui.');
        }
        redirect('kategori');
    }

    public function hapus($id)
    {
        $this->M_kategori->delete((int)$id);
        $this->session->set_flashdata('success', 'Kategori berhasil dihapus.');
        redirect('kategori');
    }
}