<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-0">Dashboard Operasional Gudang</h4>
        <small class="text-secondary">Ringkasan inventaris dan pergerakan stok LogiTrack</small>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= base_url('barang_masuk'); ?>" class="btn btn-sm btn-red px-3">
            <i class="bi bi-plus-circle me-1"></i> Barang Masuk
        </a>
        <a href="<?= base_url('barang_keluar'); ?>" class="btn btn-sm btn-outline-danger px-3 bg-white">
            <i class="bi bi-dash-circle me-1"></i> Barang Keluar
        </a>
    </div>
</div>

<!-- 4 Kartu KPI -->
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="lt-card p-3 h-100 border-start border-4 border-danger">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="small text-secondary fw-semibold">Total Jenis Barang</div>
                    <h3 class="fw-bold mb-0 mt-1"><?= number_format($kpi['total_produk']); ?></h3>
                </div>
                <span class="bg-danger-subtle text-danger rounded p-2"><i class="bi bi-box-seam fs-5"></i></span>
            </div>
            <div class="small text-muted mt-2">Item terdaftar di katalog</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="lt-card p-3 h-100 border-start border-4 border-dark">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="small text-secondary fw-semibold">Total Stok Fisik</div>
                    <h3 class="fw-bold mb-0 mt-1"><?= number_format($kpi['total_stok']); ?></h3>
                </div>
                <span class="bg-light text-dark border rounded p-2"><i class="bi bi-layers fs-5"></i></span>
            </div>
            <div class="small text-muted mt-2">Akumulasi seluruh unit</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="lt-card p-3 h-100 border-start border-4 border-warning">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="small text-secondary fw-semibold">Stok Menipis</div>
                    <h3 class="fw-bold mb-0 mt-1 text-warning"><?= number_format($kpi['stok_menipis']); ?></h3>
                </div>
                <span class="bg-warning-subtle text-warning rounded p-2"><i class="bi bi-exclamation-triangle fs-5"></i></span>
            </div>
            <div class="small text-muted mt-2">Menyentuh batas minimum</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="lt-card p-3 h-100 border-start border-4 border-danger">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="small text-secondary fw-semibold">Stok Habis (0)</div>
                    <h3 class="fw-bold mb-0 mt-1 text-danger"><?= number_format($kpi['stok_habis']); ?></h3>
                </div>
                <span class="bg-danger text-white rounded p-2"><i class="bi bi-x-octagon fs-5"></i></span>
            </div>
            <div class="small text-muted mt-2">Perlu segera restock</div>
        </div>
    </div>
</div>

<!-- Tabel Peringatan Stok & Mutasi Terakhir -->
<div class="row g-3">
    <div class="col-lg-6">
        <div class="lt-card h-100">
            <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                <span class="fw-bold small text-uppercase text-danger"><i class="bi bi-bell-fill me-1"></i> Peringatan Stok Minimum</span>
                <a href="<?= base_url('barang'); ?>" class="small text-danger text-decoration-none">Lihat Semua →</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th>Rak</th>
                            <th class="text-end">Sisa Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($barang_kritis)): ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">Semua stok barang dalam kondisi aman.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($barang_kritis as $b): ?>
                                <tr>
                                    <td class="fw-semibold"><?= htmlspecialchars($b['kode_barang']); ?></td>
                                    <td><?= htmlspecialchars($b['nama_barang']); ?></td>
                                    <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($b['lokasi_rak'] ?: '-'); ?></span></td>
                                    <td class="text-end">
                                        <span class="badge <?= $b['stok'] == 0 ? 'bg-danger' : 'bg-warning text-dark'; ?>">
                                            <?= $b['stok'] . ' ' . htmlspecialchars($b['satuan']); ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="lt-card h-100">
            <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                <span class="fw-bold small text-uppercase text-dark"><i class="bi bi-arrow-left-right text-danger me-1"></i> Mutasi Barang Terbaru</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>No. Transaksi</th>
                            <th>Barang</th>
                            <th>Jenis</th>
                            <th class="text-end">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($mutasi_terbaru)): ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">Belum ada transaksi barang masuk atau keluar.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($mutasi_terbaru as $m): ?>
                                <tr>
                                    <td class="fw-semibold"><?= htmlspecialchars($m['kode_transaksi']); ?></td>
                                    <td>
                                        <div><?= htmlspecialchars($m['nama_barang']); ?></div>
                                        <small class="text-muted"><?= date('d/m/Y', strtotime($m['tanggal'])); ?></small>
                                    </td>
                                    <td>
                                        <?php if ($m['tipe'] == 'MASUK'): ?>
                                            <span class="badge bg-success-subtle text-success border border-success-subtle">MASUK</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle">KELUAR</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end fw-bold <?= $m['tipe'] == 'MASUK' ? 'text-success' : 'text-danger'; ?>">
                                        <?= ($m['tipe'] == 'MASUK' ? '+' : '-') . $m['jumlah'] . ' ' . htmlspecialchars($m['satuan']); ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>