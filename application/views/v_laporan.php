<style>
    @media print {
        .lt-topbar, .lt-sidebar, .no-print {
            display: none !important;
        }
        .lt-main {
            margin-left: 0 !important;
            margin-top: 0 !important;
            padding: 0 !important;
        }
        .lt-card {
            border: none !important;
            box-shadow: none !important;
        }
        .print-header {
            display: block !important;
        }
        body {
            background: #ffffff !important;
        }
    }
    .print-header {
        display: none;
    }
</style>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 no-print">
    <div>
        <h4 class="fw-bold mb-0">Laporan Stok & Mutasi Barang</h4>
        <small class="text-secondary">Rekapitulasi posisi stok terkini dan riwayat keluar-masuk barang</small>
    </div>
    <button type="button" onclick="window.print()" class="btn btn-sm btn-red px-3">
        <i class="bi bi-printer-fill me-1"></i> Cetak / Simpan PDF
    </button>
</div>

<!-- Filter Laporan -->
<div class="lt-card p-3 mb-3 no-print">
    <form action="<?= base_url('laporan'); ?>" method="GET" class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label small fw-semibold mb-1">Jenis Laporan</label>
            <select name="jenis" id="jenisLaporan" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="stok" <?= $jenis === 'stok' ? 'selected' : ''; ?>>Posisi Stok Barang</option>
                <option value="masuk" <?= $jenis === 'masuk' ? 'selected' : ''; ?>>Riwayat Barang Masuk</option>
                <option value="keluar" <?= $jenis === 'keluar' ? 'selected' : ''; ?>>Riwayat Barang Keluar</option>
            </select>
        </div>

        <div class="col-md-3" id="boxFilterStatus" style="<?= $jenis !== 'stok' ? 'display:none;' : ''; ?>">
            <label class="form-label small fw-semibold mb-1">Filter Kondisi Stok</label>
            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="" <?= $status === '' ? 'selected' : ''; ?>>Semua Kondisi</option>
                <option value="aman" <?= $status === 'aman' ? 'selected' : ''; ?>>Stok Aman</option>
                <option value="menipis" <?= $status === 'menipis' ? 'selected' : ''; ?>>Stok Menipis</option>
                <option value="habis" <?= $status === 'habis' ? 'selected' : ''; ?>>Stok Habis (0)</option>
            </select>
        </div>

        <div class="col-6 col-md-3 box-filter-tanggal" style="<?= $jenis === 'stok' ? 'display:none;' : ''; ?>">
            <label class="form-label small fw-semibold mb-1">Dari Tanggal</label>
            <input type="date" name="tgl_awal" class="form-control form-control-sm" value="<?= htmlspecialchars($tgl_awal); ?>">
        </div>

        <div class="col-6 col-md-3 box-filter-tanggal" style="<?= $jenis === 'stok' ? 'display:none;' : ''; ?>">
            <label class="form-label small fw-semibold mb-1">Sampai Tanggal</label>
            <input type="date" name="tgl_akhir" class="form-control form-control-sm" value="<?= htmlspecialchars($tgl_akhir); ?>">
        </div>

        <div class="col-md-3">
            <button type="submit" class="btn btn-sm btn-dark w-100">
                <i class="bi bi-funnel me-1"></i> Tampilkan Laporan
            </button>
        </div>
    </form>
</div>

<!-- Area Laporan & Cetak -->
<div class="lt-card p-3">
    <!-- Kop Surat Khusus Saat Dicetak -->
    <div class="print-header border-bottom border-2 border-danger pb-2 mb-3">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h5 class="fw-bold mb-0 text-danger">LOGITRACK WAREHOUSE SYSTEM</h5>
                <small class="text-dark">
                    <?php if ($jenis === 'stok'): ?>
                        LAPORAN POSISI STOK BARANG GUDANG
                    <?php elseif ($jenis === 'masuk'): ?>
                        LAPORAN BARANG MASUK (<?= date('d/m/Y', strtotime($tgl_awal)); ?> - <?= date('d/m/Y', strtotime($tgl_akhir)); ?>)
                    <?php else: ?>
                        LAPORAN BARANG KELUAR (<?= date('d/m/Y', strtotime($tgl_awal)); ?> - <?= date('d/m/Y', strtotime($tgl_akhir)); ?>)
                    <?php endif; ?>
                </small>
            </div>
            <div class="text-end small">
                <div>Dicetak oleh: <strong><?= htmlspecialchars($this->session->userdata('nama_lengkap')); ?></strong></div>
                <div>Tanggal cetak: <?= date('d/m/Y H:i'); ?></div>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <?php if ($jenis === 'stok'): ?>
            <!-- TABEL LAPORAN STOK -->
            <table class="table table-bordered table-hover align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th style="width: 45px;">No</th>
                        <th style="width: 115px;">Kode SKU</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Supplier</th>
                        <th style="width: 95px;">Rak</th>
                        <th class="text-end" style="width: 110px;">Stok Fisik</th>
                        <th class="text-center" style="width: 115px;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($hasil)): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Tidak ada data barang sesuai filter.</td>
                        </tr>
                    <?php else: ?>
                        <?php $no = 1; $total_unit = 0; foreach ($hasil as $r): $total_unit += (int)$r['stok']; ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td class="fw-bold"><?= htmlspecialchars($r['kode_barang']); ?></td>
                                <td><?= htmlspecialchars($r['nama_barang']); ?></td>
                                <td><?= htmlspecialchars($r['nama_kategori'] ?? '-'); ?></td>
                                <td><?= htmlspecialchars($r['nama_supplier'] ?? '-'); ?></td>
                                <td><?= htmlspecialchars($r['lokasi_rak'] ?: '-'); ?></td>
                                <td class="text-end fw-semibold"><?= number_format($r['stok']) . ' ' . htmlspecialchars($r['satuan']); ?></td>
                                <td class="text-center">
                                    <?php if ((int)$r['stok'] === 0): ?>
                                        <span class="badge bg-danger">HABIS</span>
                                    <?php elseif ((int)$r['stok'] <= (int)$r['stok_minimum']): ?>
                                        <span class="badge bg-warning text-dark">MENIPIS</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">AMAN</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <tr class="table-light fw-bold">
                            <td colspan="6" class="text-end">Total Akumulasi Unit Stok:</td>
                            <td class="text-end text-danger"><?= number_format($total_unit); ?> Unit</td>
                            <td></td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

        <?php elseif ($jenis === 'masuk'): ?>
            <!-- TABEL LAPORAN BARANG MASUK -->
            <table class="table table-bordered table-hover align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th style="width: 45px;">No</th>
                        <th style="width: 130px;">No. Transaksi</th>
                        <th style="width: 105px;">Tanggal</th>
                        <th>Kode & Nama Barang</th>
                        <th>Supplier</th>
                        <th class="text-end" style="width: 125px;">Jumlah Masuk</th>
                        <th>Petugas</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($hasil)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Tidak ada transaksi barang masuk pada periode ini.</td>
                        </tr>
                    <?php else: ?>
                        <?php $no = 1; $total_masuk = 0; foreach ($hasil as $r): $total_masuk += (int)$r['jumlah']; ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td class="fw-bold"><?= htmlspecialchars($r['kode_transaksi']); ?></td>
                                <td><?= date('d/m/Y', strtotime($r['tanggal_masuk'])); ?></td>
                                <td>[<?= htmlspecialchars($r['kode_barang']); ?>] <?= htmlspecialchars($r['nama_barang']); ?></td>
                                <td><?= htmlspecialchars($r['nama_supplier'] ?? '-'); ?></td>
                                <td class="text-end fw-semibold text-success">+<?= number_format($r['jumlah']) . ' ' . htmlspecialchars($r['satuan']); ?></td>
                                <td><?= htmlspecialchars($r['nama_lengkap'] ?? '-'); ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <tr class="table-light fw-bold">
                            <td colspan="5" class="text-end">Total Barang Masuk Periode Ini:</td>
                            <td class="text-end text-success"><?= number_format($total_masuk); ?> Unit</td>
                            <td></td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

        <?php else: ?>
            <!-- TABEL LAPORAN BARANG KELUAR -->
            <table class="table table-bordered table-hover align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th style="width: 45px;">No</th>
                        <th style="width: 135px;">No. Transaksi</th>
                        <th style="width: 105px;">Tanggal</th>
                        <th>Kode & Nama Barang</th>
                        <th>Tujuan / Penerima</th>
                        <th class="text-end" style="width: 125px;">Jumlah Keluar</th>
                        <th>Petugas</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($hasil)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Tidak ada transaksi barang keluar pada periode ini.</td>
                        </tr>
                    <?php else: ?>
                        <?php $no = 1; $total_keluar = 0; foreach ($hasil as $r): $total_keluar += (int)$r['jumlah']; ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td class="fw-bold"><?= htmlspecialchars($r['kode_transaksi']); ?></td>
                                <td><?= date('d/m/Y', strtotime($r['tanggal_keluar'])); ?></td>
                                <td>[<?= htmlspecialchars($r['kode_barang']); ?>] <?= htmlspecialchars($r['nama_barang']); ?></td>
                                <td><?= htmlspecialchars($r['tujuan']); ?></td>
                                <td class="text-end fw-semibold text-danger">-<?= number_format($r['jumlah']) . ' ' . htmlspecialchars($r['satuan']); ?></td>
                                <td><?= htmlspecialchars($r['nama_lengkap'] ?? '-'); ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <tr class="table-light fw-bold">
                            <td colspan="5" class="text-end">Total Barang Keluar Periode Ini:</td>
                            <td class="text-end text-danger"><?= number_format($total_keluar); ?> Unit</td>
                            <td></td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>