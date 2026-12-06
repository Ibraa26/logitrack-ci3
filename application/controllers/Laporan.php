<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
        if (!in_array($this->session->userdata('role'), ['admin', 'manager'])) {
            redirect('dashboard');
        }
        $this->load->model('M_laporan');
    }

    private function rekap_per_satuan($rows, $field_jumlah)
    {
        $rekap = [];
        foreach ($rows as $row) {
            $jumlah = isset($row[$field_jumlah]) ? (int)$row[$field_jumlah] : 0;
            $satuan = isset($row['satuan']) && trim($row['satuan']) !== '' ? trim($row['satuan']) : 'Unit';
            $key = strtolower($satuan);

            if (!isset($rekap[$key])) {
                $rekap[$key] = [
                    'satuan' => $satuan,
                    'jumlah' => 0
                ];
            }
            $rekap[$key]['jumlah'] += $jumlah;
        }
        return array_values($rekap);
    }

    public function index()
    {
        $jenis     = $this->input->get('jenis', TRUE) ?: 'stok';
        $status    = $this->input->get('status', TRUE) ?: '';
        $tgl_awal  = $this->input->get('tgl_awal', TRUE) ?: date('Y-m-01');
        $tgl_akhir = $this->input->get('tgl_akhir', TRUE) ?: date('Y-m-d');

        $hasil = [];
        $rekap_satuan = [];

        if ($jenis === 'masuk') {
            $hasil = $this->M_laporan->get_laporan_masuk($tgl_awal, $tgl_akhir);
            $rekap_satuan = $this->rekap_per_satuan($hasil, 'jumlah');
        } elseif ($jenis === 'keluar') {
            $hasil = $this->M_laporan->get_laporan_keluar($tgl_awal, $tgl_akhir);
            $rekap_satuan = $this->rekap_per_satuan($hasil, 'jumlah');
        } else {
            $jenis = 'stok';
            $hasil = $this->M_laporan->get_laporan_stok($status);
            $rekap_satuan = $this->rekap_per_satuan($hasil, 'stok');
        }

        $data = [
            'title'        => 'Laporan Stok & Mutasi',
            'active_menu'  => 'laporan',
            'jenis'        => $jenis,
            'status'       => $status,
            'tgl_awal'     => $tgl_awal,
            'tgl_akhir'    => $tgl_akhir,
            'hasil'        => $hasil,
            'rekap_satuan' => $rekap_satuan
        ];

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('v_laporan', $data);
        $this->load->view('templates/footer');
    }

    public function export_csv()
    {
        $jenis     = $this->input->get('jenis', TRUE) ?: 'stok';
        $status    = $this->input->get('status', TRUE) ?: '';
        $tgl_awal  = $this->input->get('tgl_awal', TRUE) ?: date('Y-m-01');
        $tgl_akhir = $this->input->get('tgl_akhir', TRUE) ?: date('Y-m-d');

        if ($jenis === 'masuk') {
            $hasil = $this->M_laporan->get_laporan_masuk($tgl_awal, $tgl_akhir);
            $rekap_satuan = $this->rekap_per_satuan($hasil, 'jumlah');
            $filename = 'laporan_barang_masuk_' . $tgl_awal . '_sd_' . $tgl_akhir . '.csv';
            $headers = ['No', 'No. Transaksi', 'Tanggal', 'Kode SKU', 'Nama Barang', 'Supplier', 'Jumlah Masuk', 'Satuan', 'Petugas'];
        } elseif ($jenis === 'keluar') {
            $hasil = $this->M_laporan->get_laporan_keluar($tgl_awal, $tgl_akhir);
            $rekap_satuan = $this->rekap_per_satuan($hasil, 'jumlah');
            $filename = 'laporan_barang_keluar_' . $tgl_awal . '_sd_' . $tgl_akhir . '.csv';
            $headers = ['No', 'No. Transaksi', 'Tanggal', 'Kode SKU', 'Nama Barang', 'Tujuan / Penerima', 'Jumlah Keluar', 'Satuan', 'Petugas'];
        } else {
            $jenis = 'stok';
            $hasil = $this->M_laporan->get_laporan_stok($status);
            $rekap_satuan = $this->rekap_per_satuan($hasil, 'stok');
            $suffix = $status !== '' ? '_' . $status : '_semua';
            $filename = 'laporan_posisi_stok' . $suffix . '_' . date('Y-m-d') . '.csv';
            $headers = ['No', 'Kode SKU', 'Nama Barang', 'Kategori', 'Supplier', 'Lokasi Rak', 'Stok Fisik', 'Satuan', 'Stok Minimum', 'Status'];
        }

        $delimiter = ';';

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

        fputcsv($output, $headers, $delimiter);

        $no = 1;
        foreach ($hasil as $r) {
            if ($jenis === 'masuk') {
                fputcsv($output, [
                    $no++,
                    $r['kode_transaksi'],
                    date('d/m/Y', strtotime($r['tanggal_masuk'])),
                    $r['kode_barang'],
                    $r['nama_barang'],
                    $r['nama_supplier'] ?? '-',
                    (int)$r['jumlah'],
                    $r['satuan'] ?? 'Unit',
                    $r['nama_lengkap'] ?? '-'
                ], $delimiter);
            } elseif ($jenis === 'keluar') {
                fputcsv($output, [
                    $no++,
                    $r['kode_transaksi'],
                    date('d/m/Y', strtotime($r['tanggal_keluar'])),
                    $r['kode_barang'],
                    $r['nama_barang'],
                    $r['tujuan'],
                    (int)$r['jumlah'],
                    $r['satuan'] ?? 'Unit',
                    $r['nama_lengkap'] ?? '-'
                ], $delimiter);
            } else {
                if ((int)$r['stok'] === 0) {
                    $label_status = 'HABIS';
                } elseif ((int)$r['stok'] <= (int)$r['stok_minimum']) {
                    $label_status = 'MENIPIS';
                } else {
                    $label_status = 'AMAN';
                }

                fputcsv($output, [
                    $no++,
                    $r['kode_barang'],
                    $r['nama_barang'],
                    $r['nama_kategori'] ?? '-',
                    $r['nama_supplier'] ?? '-',
                    $r['lokasi_rak'] ?: '-',
                    (int)$r['stok'],
                    $r['satuan'] ?? 'Unit',
                    (int)$r['stok_minimum'],
                    $label_status
                ], $delimiter);
            }
        }

        if (!empty($rekap_satuan)) {
            fputcsv($output, [], $delimiter);
            fputcsv($output, ['Rekap Total per Satuan', 'Jumlah'], $delimiter);
            foreach ($rekap_satuan as $rk) {
                fputcsv($output, [$rk['satuan'], (int)$rk['jumlah']], $delimiter);
            }
        }

        fclose($output);
        exit;
    }
}