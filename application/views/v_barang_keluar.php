<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-0">Transaksi Barang Keluar</h4>
        <small class="text-secondary">Pencatatan pengeluaran stok barang untuk operasional, proyek, atau pengiriman</small>
    </div>
    <button type="button" class="btn btn-sm btn-red px-3" data-bs-toggle="modal" data-bs-target="#modalBarangKeluar">
        <i class="bi bi-box-arrow-up me-1"></i> Catat Barang Keluar
    </button>
</div>

<?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show py-2 small" role="alert">
        <i class="bi bi-check-circle-fill me-1"></i> <?= $this->session->flashdata('success'); ?>
        <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show py-2 small" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-1"></i> <?= $this->session->flashdata('error'); ?>
        <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Bar Pencarian Cepat -->
<div class="lt-card p-3 mb-3">
    <div class="row g-2">
        <div class="col-md-5">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-white text-danger"><i class="bi bi-search"></i></span>
                <input type="text" id="searchKeluar" class="form-control" placeholder="Cari nomor transaksi, barang, tujuan, atau keterangan...">
            </div>
        </div>
    </div>
</div>

<!-- Tabel Riwayat Barang Keluar -->
<div class="lt-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th style="width: 50px;">No</th>
                    <th style="width: 140px;">No. Transaksi</th>
                    <th style="width: 110px;">Tanggal</th>
                    <th>Barang</th>
                    <th>Tujuan / Penerima</th>
                    <th class="text-end" style="width: 125px;">Jumlah Keluar</th>
                    <th>Petugas</th>
                    <th>Keterangan</th>
                    <?php if ($can_delete): ?>
                        <th class="text-end" style="width: 75px;">Aksi</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($transaksi)): ?>
                    <tr>
                        <td colspan="<?= $can_delete ? 9 : 8; ?>" class="text-center text-muted py-4">
                            Belum ada riwayat transaksi barang keluar.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($transaksi as $t): ?>
                        <tr class="baris-keluar">
                            <td><?= $no++; ?></td>
                            <td class="fw-bold text-danger"><?= htmlspecialchars($t['kode_transaksi'] ?? ''); ?></td>
                            <td><?= date('d/m/Y', strtotime($t['tanggal_keluar'])); ?></td>
                            <td>
                                <div class="fw-semibold"><?= htmlspecialchars($t['nama_barang'] ?? '-'); ?></div>
                                <small class="text-muted">
                                    <?= htmlspecialchars($t['kode_barang'] ?? ''); ?>
                                    <?= !empty($t['lokasi_rak']) ? ' • Rak: ' . htmlspecialchars($t['lokasi_rak']) : ''; ?>
                                </small>
                            </td>
                            <td class="fw-medium"><?= htmlspecialchars($t['tujuan'] ?? '-'); ?></td>
                            <td class="text-end">
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle">
                                    -<?= number_format($t['jumlah']) . ' ' . htmlspecialchars($t['satuan'] ?? ''); ?>
                                </span>
                            </td>
                            <td><?= htmlspecialchars($t['nama_lengkap'] ?? '-'); ?></td>
                            <td class="text-secondary"><?= htmlspecialchars($t['keterangan'] ?: '-'); ?></td>
                            <?php if ($can_delete): ?>
                                <td class="text-end">
                                    <a href="<?= base_url('barang_keluar/hapus/' . $t['id_keluar']); ?>"
                                       class="btn btn-sm btn-outline-danger"
                                       title="Batalkan Transaksi"
                                       onclick="return confirm('Batalkan transaksi <?= htmlspecialchars($t['kode_transaksi'] ?? ''); ?>? Stok barang akan dikembalikan ke gudang.')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Catat Barang Keluar -->
<div class="modal fade" id="modalBarangKeluar" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form action="<?= base_url('barang_keluar/tambah'); ?>" method="POST" class="modal-content">
            <div class="modal-header bg-danger text-white py-2">
                <h6 class="modal-title fw-bold"><i class="bi bi-box-arrow-up me-1"></i> Catat Barang Keluar</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Nomor Transaksi</label>
                        <input type="text" name="kode_transaksi" class="form-control fw-bold text-uppercase" value="<?= $kode_transaksi; ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Tanggal Keluar</label>
                        <input type="date" name="tanggal_keluar" class="form-control" value="<?= date('Y-m-d'); ?>" required>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label small fw-semibold">Pilih Barang</label>
                        <select name="id_barang" id="selectBarangKeluar" class="form-select" required>
                            <option value="" data-stok="0" data-satuan="">-- Pilih Barang yang Keluar --</option>
                            <?php foreach ($barang as $b): ?>
                                <option value="<?= $b['id_barang']; ?>"
                                        data-stok="<?= (int)$b['stok']; ?>"
                                        data-satuan="<?= htmlspecialchars($b['satuan']); ?>"
                                        <?= (int)$b['stok'] <= 0 ? 'disabled' : ''; ?>>
                                    [<?= htmlspecialchars($b['kode_barang']); ?>] <?= htmlspecialchars($b['nama_barang']); ?> — (Sisa stok: <?= $b['stok'] . ' ' . htmlspecialchars($b['satuan']); ?><?= !empty($b['lokasi_rak']) ? ' | Rak: ' . htmlspecialchars($b['lokasi_rak']) : ''; ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label small fw-semibold">Tujuan / Penerima Barang</label>
                        <input type="text" name="tujuan" class="form-control" placeholder="Contoh: Tim Teknisi Lapangan / Divisi Produksi / PT Maju" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Jumlah Keluar</label>
                        <input type="number" name="jumlah" id="inputJumlahKeluar" class="form-control fw-bold" min="1" placeholder="0" required>
                        <div class="form-text text-danger fw-semibold" id="infoStokTersedia" style="font-size: 0.75rem;"></div>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label small fw-semibold">Keterangan / No. Bon Permintaan</label>
                        <textarea name="keterangan" class="form-control" rows="2" placeholder="Contoh: Pengambilan material instalasi proyek A"></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-sm btn-light border" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm btn-red">Simpan & Kurangi Stok</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Pencarian tabel
        const searchInput = document.getElementById('searchKeluar');
        const rows        = document.querySelectorAll('.baris-keluar');

        if (searchInput) {
            searchInput.addEventListener('input', function () {
                const keyword = this.value.toLowerCase().trim();
                rows.forEach(row => {
                    row.style.display = row.textContent.toLowerCase().includes(keyword) ? '' : 'none';
                });
            });
        }

        // Batasi input jumlah sesuai sisa stok barang terpilih
        const selectBarang = document.getElementById('selectBarangKeluar');
        const inputJumlah  = document.getElementById('inputJumlahKeluar');
        const infoStok     = document.getElementById('infoStokTersedia');

        if (selectBarang && inputJumlah) {
            selectBarang.addEventListener('change', function () {
                const opt    = this.options[this.selectedIndex];
                const stok   = parseInt(opt.getAttribute('data-stok')) || 0;
                const satuan = opt.getAttribute('data-satuan') || '';

                if (stok > 0) {
                    inputJumlah.max = stok;
                    infoStok.textContent = 'Maksimal tersedia: ' + stok + ' ' + satuan;
                } else {
                    inputJumlah.removeAttribute('max');
                    infoStok.textContent = '';
                }
            });
        }
    });
</script>