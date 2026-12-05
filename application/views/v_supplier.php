<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-0">Data Supplier</h4>
        <small class="text-secondary">Daftar pemasok barang dan kontak vendor logistik</small>
    </div>
    <button type="button" class="btn btn-sm btn-red px-3" data-bs-toggle="modal" data-bs-target="#modalTambahSupplier">
        <i class="bi bi-plus-lg me-1"></i> Tambah Supplier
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
    <div class="row">
        <div class="col-md-5">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-white text-danger"><i class="bi bi-search"></i></span>
                <input type="text" id="searchSupplier" class="form-control" placeholder="Cari nama supplier, nomor telepon, atau alamat...">
            </div>
        </div>
    </div>
</div>

<!-- Tabel Data Supplier -->
<div class="lt-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th style="width: 55px;">No</th>
                    <th>Nama Supplier</th>
                    <th style="width: 180px;">No. Telepon</th>
                    <th>Alamat</th>
                    <th class="text-end" style="width: 120px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($supplier)): ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Belum ada data supplier terdaftar.</td>
                    </tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($supplier as $s): ?>
                        <tr class="baris-supplier">
                            <td><?= $no++; ?></td>
                            <td class="fw-semibold"><?= htmlspecialchars($s['nama_supplier']); ?></td>
                            <td>
                                <?php if (!empty($s['no_telp'])): ?>
                                    <span class="badge bg-light text-dark border">
                                        <i class="bi bi-telephone text-danger me-1"></i><?= htmlspecialchars($s['no_telp']); ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-secondary"><?= htmlspecialchars($s['alamat'] ?: '-'); ?></td>
                            <td class="text-end">
                                <button type="button" class="btn btn-sm btn-outline-secondary"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEditSupplier<?= $s['id_supplier']; ?>">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <a href="<?= base_url('supplier/hapus/' . $s['id_supplier']); ?>"
                                   class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('Hapus supplier <?= htmlspecialchars($s['nama_supplier']); ?>?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Edit Supplier (Di luar tabel) -->
<?php if (!empty($supplier)): ?>
    <?php foreach ($supplier as $s): ?>
        <div class="modal fade" id="modalEditSupplier<?= $s['id_supplier']; ?>" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <form action="<?= base_url('supplier/edit'); ?>" method="POST" class="modal-content">
                    <div class="modal-header bg-danger text-white py-2">
                        <h6 class="modal-title fw-bold"><i class="bi bi-pencil-square me-1"></i> Edit Data Supplier</h6>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="id_supplier" value="<?= $s['id_supplier']; ?>">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Nama Supplier</label>
                            <input type="text" name="nama_supplier" class="form-control" value="<?= htmlspecialchars($s['nama_supplier']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">No. Telepon / WA</label>
                            <input type="text" name="no_telp" class="form-control" value="<?= htmlspecialchars($s['no_telp'] ?? ''); ?>" placeholder="0812xxxxxxxx">
                        </div>
                        <div>
                            <label class="form-label small fw-semibold">Alamat</label>
                            <textarea name="alamat" class="form-control" rows="2" placeholder="Alamat lengkap supplier"><?= htmlspecialchars($s['alamat'] ?? ''); ?></textarea>
                        </div>
                    </div>
                    <div class="modal-footer py-2">
                        <button type="button" class="btn btn-sm btn-light border" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-sm btn-red">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<!-- Modal Tambah Supplier -->
<div class="modal fade" id="modalTambahSupplier" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form action="<?= base_url('supplier/tambah'); ?>" method="POST" class="modal-content">
            <div class="modal-header bg-danger text-white py-2">
                <h6 class="modal-title fw-bold"><i class="bi bi-truck me-1"></i> Tambah Supplier Baru</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Supplier</label>
                    <input type="text" name="nama_supplier" class="form-control" placeholder="Contoh: PT Sumber Logistik Jaya" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">No. Telepon / WA</label>
                    <input type="text" name="no_telp" class="form-control" placeholder="0812xxxxxxxx">
                </div>
                <div>
                    <label class="form-label small fw-semibold">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="2" placeholder="Alamat gudang / kantor supplier"></textarea>
                </div>
            </div>
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-sm btn-light border" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm btn-red">Simpan Supplier</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('searchSupplier');
        const rows        = document.querySelectorAll('.baris-supplier');

        if (searchInput) {
            searchInput.addEventListener('input', function () {
                const keyword = this.value.toLowerCase().trim();
                rows.forEach(row => {
                    row.style.display = row.textContent.toLowerCase().includes(keyword) ? '' : 'none';
                });
            });
        }
    });
</script>