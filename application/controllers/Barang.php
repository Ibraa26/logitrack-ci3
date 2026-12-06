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

    public function label($id)
    {
        $id = (int)$id;
        $semua_barang = $this->M_barang->get_all();
        $terpilih = null;

        foreach ($semua_barang as $item) {
            if ((int)$item['id_barang'] === $id) {
                $terpilih = $item;
                break;
            }
        }

        if (!$terpilih) {
            $this->session->set_flashdata('error', 'Data barang tidak ditemukan.');
            redirect('barang');
        }

        $data = [
            'title' => 'Cetak Label — ' . $terpilih['kode_barang'],
            'items' => [$terpilih]
        ];

        $this->load->view('v_cetak_label', $data);
    }

    public function label_semua()
    {
        $semua_barang = $this->M_barang->get_all();
        if (empty($semua_barang)) {
            $this->session->set_flashdata('error', 'Belum ada barang untuk dicetak labelnya.');
            redirect('barang');
        }

        usort($semua_barang, function ($a, $b) {
            return strnatcasecmp($a['kode_barang'], $b['kode_barang']);
        });

        $data = [
            'title' => 'Cetak Semua Label Barang',
            'items' => $semua_barang
        ];

        $this->load->view('v_cetak_label', $data);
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

        $petugas_id = (int)$this->session->userdata('id_user');
        if ($this->M_barang->insert($data, $petugas_id)) {
            $msg = ((int)$data['stok'] > 0)
                ? 'Barang baru berhasil ditambahkan dan stok awal tercatat di riwayat Barang Masuk.'
                : 'Barang baru berhasil ditambahkan.';
            $this->session->set_flashdata('success', $msg);
        } else {
            $this->session->set_flashdata('error', 'Gagal menambahkan barang baru.');
        }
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