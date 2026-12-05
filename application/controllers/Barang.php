<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Barang extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
        $this->load->model(['M_barang', 'M_kategori', 'M_supplier']);
    }

    public function index()
    {
        $role = $this->session->userdata('role');

        $data = [
            'title'         => 'Data Barang',
            'active_menu'   => 'barang',
            'can_manage'    => in_array($role, ['admin', 'manager']),
            'barang'        => $this->M_barang->get_all(),
            'kategori'      => $this->M_kategori->get_all(),
            'supplier'      => $this->M_supplier->get_all(),
            'kode_otomatis' => $this->M_barang->generate_kode()
        ];

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('v_barang', $data);
        $this->load->view('templates/footer');
    }

    public function tambah()
    {
        if (!in_array($this->session->userdata('role'), ['admin', 'manager'])) {
            redirect('barang');
        }

        $kode = strtoupper(trim($this->input->post('kode_barang', TRUE)));
        $nama = trim($this->input->post('nama_barang', TRUE));

        if ($kode === '' || $nama === '') {
            $this->session->set_flashdata('error', 'Kode barang dan nama barang wajib diisi.');
            redirect('barang');
        }

        if (!$this->M_barang->cek_kode_unik($kode)) {
            $this->session->set_flashdata('error', 'Kode barang "' . $kode . '" sudah digunakan.');
            redirect('barang');
        }

        $id_kategori = $this->input->post('id_kategori', TRUE);
        $id_supplier = $this->input->post('id_supplier', TRUE);

        $data = [
            'kode_barang'  => $kode,
            'nama_barang'  => $nama,
            'id_kategori'  => $id_kategori !== '' ? $id_kategori : NULL,
            'id_supplier'  => $id_supplier !== '' ? $id_supplier : NULL,
            'satuan'       => trim($this->input->post('satuan', TRUE)),
            'stok'         => (int)$this->input->post('stok', TRUE),
            'stok_minimum' => (int)$this->input->post('stok_minimum', TRUE),
            'lokasi_rak'   => strtoupper(trim($this->input->post('lokasi_rak', TRUE)))
        ];

        $this->M_barang->insert($data);
        $this->session->set_flashdata('success', 'Barang baru berhasil ditambahkan.');
        redirect('barang');
    }

    public function edit()
    {
        if (!in_array($this->session->userdata('role'), ['admin', 'manager'])) {
            redirect('barang');
        }

        $id   = (int)$this->input->post('id_barang', TRUE);
        $kode = strtoupper(trim($this->input->post('kode_barang', TRUE)));
        $nama = trim($this->input->post('nama_barang', TRUE));

        if (!$id || $kode === '' || $nama === '') {
            $this->session->set_flashdata('error', 'Data tidak lengkap.');
            redirect('barang');
        }

        if (!$this->M_barang->cek_kode_unik($kode, $id)) {
            $this->session->set_flashdata('error', 'Kode barang "' . $kode . '" sudah dipakai item lain.');
            redirect('barang');
        }

        $id_kategori = $this->input->post('id_kategori', TRUE);
        $id_supplier = $this->input->post('id_supplier', TRUE);

        $data = [
            'kode_barang'  => $kode,
            'nama_barang'  => $nama,
            'id_kategori'  => $id_kategori !== '' ? $id_kategori : NULL,
            'id_supplier'  => $id_supplier !== '' ? $id_supplier : NULL,
            'satuan'       => trim($this->input->post('satuan', TRUE)),
            'stok'         => (int)$this->input->post('stok', TRUE),
            'stok_minimum' => (int)$this->input->post('stok_minimum', TRUE),
            'lokasi_rak'   => strtoupper(trim($this->input->post('lokasi_rak', TRUE)))
        ];

        $this->M_barang->update($id, $data);
        $this->session->set_flashdata('success', 'Data barang berhasil diperbarui.');
        redirect('barang');
    }

    public function hapus($id)
    {
        if (!in_array($this->session->userdata('role'), ['admin', 'manager'])) {
            redirect('barang');
        }

        $this->M_barang->delete((int)$id);
        $this->session->set_flashdata('success', 'Data barang berhasil dihapus.');
        redirect('barang');
    }
}