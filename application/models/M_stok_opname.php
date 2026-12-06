<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_stok_opname extends CI_Model {

    public function get_all()
    {
        return $this->db->select('so.*, b.kode_barang, b.nama_barang, b.satuan, b.lokasi_rak, u.nama_lengkap')
                        ->from('stok_opname so')
                        ->join('barang b', 'b.id_barang = so.id_barang', 'left')
                        ->join('users u', 'u.id_user = so.id_user', 'left')
                        ->order_by('so.tanggal_opname', 'DESC')
                        ->order_by('so.id_opname', 'DESC')
                        ->get()
                        ->result_array();
    }

    public function generate_kode()
    {
        $row = $this->db->select_max('id_opname')->get('stok_opname')->row();
        $next_id = ($row && $row->id_opname) ? ((int)$row->id_opname + 1) : 1;
        return 'SO-' . str_pad($next_id, 4, '0', STR_PAD_LEFT);
    }

    public function simpan_opname($id_barang, $stok_fisik, $tanggal_opname, $alasan, $id_user)
    {
        $this->db->trans_start();

        $barang = $this->db->get_where('barang', ['id_barang' => (int)$id_barang])->row_array();
        if (!$barang) {
            $this->db->trans_complete();
            return ['ok' => false, 'msg' => 'Data barang tidak ditemukan.'];
        }

        $stok_sistem = (int)$barang['stok'];
        $stok_fisik  = (int)$stok_fisik;
        $selisih     = $stok_fisik - $stok_sistem;

        $data_opname = [
            'kode_opname'    => $this->generate_kode(),
            'id_barang'      => (int)$id_barang,
            'stok_sistem'    => $stok_sistem,
            'stok_fisik'     => $stok_fisik,
            'selisih'        => $selisih,
            'tanggal_opname' => $tanggal_opname,
            'alasan'         => $alasan,
            'id_user'        => $id_user ? (int)$id_user : NULL
        ];

        $this->db->insert('stok_opname', $data_opname);
        $this->db->where('id_barang', (int)$id_barang)->update('barang', ['stok' => $stok_fisik]);

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            return ['ok' => false, 'msg' => 'Gagal menyimpan penyesuaian stok opname.'];
        }

        return ['ok' => true, 'msg' => 'Stok opname berhasil disimpan. Stok sistem disesuaikan menjadi ' . number_format($stok_fisik) . ' ' . $barang['satuan'] . '.'];
    }
}