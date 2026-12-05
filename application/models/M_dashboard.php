<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_dashboard extends CI_Model {

    public function get_ringkasan_kpi()
    {
        $total_produk = $this->db->count_all('barang');
        
        $stok_row   = $this->db->select('COALESCE(SUM(stok), 0) AS total_stok')->get('barang')->row();
        $total_stok = $stok_row ? (int)$stok_row->total_stok : 0;

        $stok_menipis = $this->db->where('stok >', 0)
                                 ->where('stok <= stok_minimum', NULL, FALSE)
                                 ->count_all_results('barang');

        $stok_habis = $this->db->where('stok', 0)->count_all_results('barang');

        return [
            'total_produk' => $total_produk,
            'total_stok'   => $total_stok,
            'stok_menipis' => $stok_menipis,
            'stok_habis'   => $stok_habis
        ];
    }

    public function get_barang_kritis($limit = 5)
    {
        return $this->db->select('barang.*, kategori.nama_kategori')
                        ->from('barang')
                        ->join('kategori', 'kategori.id_kategori = barang.id_kategori', 'left')
                        ->where('barang.stok <= barang.stok_minimum', NULL, FALSE)
                        ->order_by('barang.stok', 'ASC')
                        ->limit($limit)
                        ->get()
                        ->result_array();
    }

    public function get_mutasi_terbaru($limit = 6)
    {
        $sql = "(SELECT bm.kode_transaksi, 'MASUK' AS tipe, b.nama_barang, b.satuan, bm.jumlah, bm.tanggal_masuk AS tanggal, bm.created_at, u.nama_lengkap
                 FROM barang_masuk bm
                 JOIN barang b ON bm.id_barang = b.id_barang
                 LEFT JOIN users u ON bm.id_user = u.id_user)
                UNION ALL
                (SELECT bk.kode_transaksi, 'KELUAR' AS tipe, b.nama_barang, b.satuan, bk.jumlah, bk.tanggal_keluar AS tanggal, bk.created_at, u.nama_lengkap
                 FROM barang_keluar bk
                 JOIN barang b ON bk.id_barang = b.id_barang
                 LEFT JOIN users u ON bk.id_user = u.id_user)
                ORDER BY created_at DESC LIMIT ?";
        return $this->db->query($sql, [(int)$limit])->result_array();
    }
}