<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Supplier extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
        if (!in_array($this->session->userdata('role'), ['admin', 'manager'])) {
            redirect('dashboard');
        }
        $this->load->model('M_supplier');
    }

    public function index()
    {
        $data = [
            'title'       => 'Data Supplier',
            'active_menu' => 'supplier',
            'supplier'    => $this->M_supplier->get_all()
        ];

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('v_supplier', $data);
        $this->load->view('templates/footer');
    }

    public function tambah()
    {
        $nama = trim($this->input->post('nama_supplier', TRUE));
        if ($nama === '') {
            $this->session->set_flashdata('error', 'Nama supplier wajib diisi.');
            redirect('supplier');
        }

        $data = [
            'nama_supplier' => $nama,
            'no_telp'       => trim($this->input->post('no_telp', TRUE)),
            'alamat'        => trim($this->input->post('alamat', TRUE))
        ];

        $this->M_supplier->insert($data);
        $this->session->set_flashdata('success', 'Data supplier berhasil ditambahkan.');
        redirect('supplier');
    }

    public function edit()
    {
        $id   = (int)$this->input->post('id_supplier', TRUE);
        $nama = trim($this->input->post('nama_supplier', TRUE));

        if (!$id || $nama === '') {
            $this->session->set_flashdata('error', 'Data supplier tidak valid.');
            redirect('supplier');
        }

        $data = [
            'nama_supplier' => $nama,
            'no_telp'       => trim($this->input->post('no_telp', TRUE)),
            'alamat'        => trim($this->input->post('alamat', TRUE))
        ];

        $this->M_supplier->update($id, $data);
        $this->session->set_flashdata('success', 'Data supplier berhasil diperbarui.');
        redirect('supplier');
    }

    public function hapus($id)
    {
        $this->M_supplier->delete((int)$id);
        $this->session->set_flashdata('success', 'Data supplier berhasil dihapus.');
        redirect('supplier');
    }
}