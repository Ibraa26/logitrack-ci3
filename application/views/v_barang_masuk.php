<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-0">Transaksi Barang Masuk</h4>
        <small class="text-secondary">Pencatatan penerimaan barang dari supplier dan penambahan stok gudang</small>
    </div>
    <button type="button" class="btn btn-sm btn-red px-3" data-bs-toggle="modal" data-bs-target="#modalBarangMasuk">
        <i class="bi bi-box-arrow-in-down me-1"></i> Catat Barang Masuk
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
                <input type="text" id="searchMasuk" class="form-control" placeholder="Cari nomor transaksi, barang, supplier, atau keterangan...">
            </div>
        </div>
    </div>
</div>

<!-- Tabel Riwayat Barang Masuk -->
<div class="lt-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th style="width: 50px;">No</th>
                    <th style="width: 135px;">No. Transaksi</th>
                    <th style="width: 110px;">Tanggal</th>
                    <th>Barang</th>
                    <th>Supplier</th>
                    <th class="text-end" style="width: 120px;">Jumlah Masuk</th>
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
                            Belum ada riwayat transaksi barang masuk.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($transaksi as $t): ?>
                        <tr class="baris-masuk">
                            <td><?= $no++; ?></td>
                            <td class="fw-bold text-danger"><?= htmlspecialchars($t['kode_transaksi'] ?? ''); ?></td>
                            <td><?= date('d/m/Y', strtotime($t['tanggal_masuk'])); ?></td>
                            <td>
                                <div class="fw-semibold"><?= htmlspecialchars($t['nama_barang'] ?? '-'); ?></div>
                                <small class="text-muted"><?= htmlspecialchars($t['kode_barang'] ?? ''); ?></small>
                            </td>
                            <td class="text-secondary"><?= htmlspecialchars($t['nama_supplier'] ?? '-'); ?></td>
                            <td class="text-end">
                                <span class="badge bg-success-subtle text-success border border-success-subtle">
                                    +<?= number_format($t['jumlah']) . ' ' . htmlspecialchars($t['satuan'] ?? ''); ?>
                                </span>
                            </td>
                            <td><?= htmlspecialchars($t['nama_lengkap'] ?? '-'); ?></td>
                            <td class="text-secondary"><?= htmlspecialchars($t['keterangan'] ?: '-'); ?></td>
                            <?php if ($can_delete): ?>
                                <td class="text-end">
                                    <a href="<?= base_url('barang_masuk/hapus/' . $t['id_masuk']); ?>"
                                       class="btn btn-sm btn-outline-danger"
                                       title="Batalkan Transaksi"
                                       onclick="return confirm('Batalkan transaksi <?= htmlspecialchars($t['kode_transaksi'] ?? ''); ?>? Stok barang akan dikurangi kembali.')">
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

<!-- Modal Catat Barang Masuk -->
<div class="modal fade" id="modalBarangMasuk" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form action="<?= base_url('barang_masuk/tambah'); ?>" method="POST" class="modal-content">
            <div class="modal-header bg-danger text-white py-2">
                <h6 class="modal-title fw-bold"><i class="bi bi-box-arrow-in-down me-1"></i> Catat Barang Masuk</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Nomor Transaksi</label>
                        <input type="text" name="kode_transaksi" class="form-control fw-bold text-uppercase" value="<?= $kode_transaksi; ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Tanggal Masuk</label>
                        <input type="date" name="tanggal_masuk" class="form-control" value="<?= date('Y-m-d'); ?>" required>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label small fw-semibold">Pilih Barang</label>
                        <select name="id_barang" id="selectBarangMasuk" class="form-select" required>
                            <option value="">-- Pilih Barang yang Masuk --</option>
                            <?php foreach ($barang as $b): ?>
                                <option value="<?= $b['id_barang']; ?>" data-supplier="<?= $b['id_supplier'] ?? ''; ?>">
                                    [<?= htmlspecialchars($b['kode_barang']); ?>] <?= htmlspecialchars($b['nama_barang']); ?> — (Stok saat ini: <?= $b['stok'] . ' ' . htmlspecialchars($b['satuan']); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label small fw-semibold">Supplier Pengirim</label>
                        <select name="id_supplier" id="selectSupplierMasuk" class="form-select">
                            <option value="">-- Pilih Supplier (Opsional) --</option>
                            <?php foreach ($supplier as $s): ?>
                                <option value="<?= $s['id_supplier']; ?>"><?= htmlspecialchars($s['nama_supplier']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Jumlah Masuk</label>
                        <input type="number" name="jumlah" class="form-control fw-bold" min="1" placeholder="0" required>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label small fw-semibold">Keterangan / No. Surat Jalan</label>
                        <textarea name="keterangan" class="form-control" rows="2" placeholder="Contoh: Restock bulanan / No. SJ-2026-014"></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-sm btn-light border" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm btn-red">Simpan & Tambah Stok</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Pencarian tabel
        const searchInput = document.getElementById('searchMasuk');
        const rows        = document.querySelectorAll('.baris-masuk');

        if (searchInput) {
            searchInput.addEventListener('input', function () {
                const keyword = this.value.toLowerCase().trim();
                rows.forEach(row => {
                    row.style.display = row.textContent.toLowerCase().includes(keyword) ? '' : 'none';
                });
            });
        }

        // Otomatis pilih supplier utama saat barang dipilih
        const selectBarang   = document.getElementById('selectBarangMasuk');
        const selectSupplier = document.getElementById('selectSupplierMasuk');

        if (selectBarang && selectSupplier) {
            selectBarang.addEventListener('change', function () {
                const selectedOption = this.options[this.selectedIndex];
                const defaultSup     = selectedOption.getAttribute('data-supplier');
                if (defaultSup) {
                    selectSupplier.value = defaultSup;
                }
            });
        }
    });
</script>