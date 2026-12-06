<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-0">Master Data Barang</h4>
        <small class="text-secondary">Katalog inventaris, lokasi rak penyimpanan, dan batas stok minimum</small>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <?php if (!empty($barang)): ?>
            <a href="<?= base_url('barang/label_semua'); ?>" target="_blank" class="btn btn-sm btn-outline-danger bg-white px-3">
                <i class="bi bi-qr-code me-1"></i> Cetak Semua Label
            </a>
        <?php endif; ?>
        <?php if ($can_manage): ?>
            <button type="button" class="btn btn-sm btn-red px-3" data-bs-toggle="modal" data-bs-target="#modalTambahBarang">
                <i class="bi bi-plus-lg me-1"></i> Tambah Barang
            </button>
        <?php endif; ?>
    </div>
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

<!-- Bar Pencarian & Filter Cepat -->
<div class="lt-card p-3 mb-3">
    <div class="row g-2">
        <div class="col-md-5">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-white text-danger"><i class="bi bi-search"></i></span>
                <input type="text" id="searchBarang" class="form-control" placeholder="Cari kode SKU, nama barang, atau rak...">
                <button type="button" class="btn btn-outline-danger" id="btnScanBarang" title="Scan QR SKU">
                    <i class="bi bi-qr-code-scan"></i>
                </button>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <select id="filterKategori" class="form-select form-select-sm">
                <option value="">Semua Kategori</option>
                <?php foreach ($kategori as $k): ?>
                    <option value="<?= htmlspecialchars(strtolower($k['nama_kategori'])); ?>">
                        <?= htmlspecialchars($k['nama_kategori']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-md-3">
            <select id="filterStatusStok" class="form-select form-select-sm">
                <option value="">Semua Status Stok</option>
                <option value="aman">Stok Aman</option>
                <option value="menipis">Stok Menipis</option>
                <option value="habis">Stok Habis (0)</option>
            </select>
        </div>
    </div>
    <div id="qrReaderBarang" class="mt-2 rounded overflow-hidden border" style="display: none; max-width: 340px;"></div>
</div>

<!-- Tabel Data Barang -->
<div class="lt-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small" id="tabelBarang">
            <thead class="table-light">
                <tr>
                    <th style="width: 50px;">No</th>
                    <th style="width: 120px;">Kode SKU</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Supplier</th>
                    <th style="width: 100px;">Lokasi Rak</th>
                    <th class="text-end" style="width: 135px;">Stok Fisik</th>
                    <th class="text-end" style="width: 145px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($barang)): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            Belum ada data barang di gudang.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($barang as $b): ?>
                        <?php
                            if ((int)$b['stok'] === 0) {
                                $status_stok = 'habis';
                                $badge_class = 'bg-danger';
                            } elseif ((int)$b['stok'] <= (int)$b['stok_minimum']) {
                                $status_stok = 'menipis';
                                $badge_class = 'bg-warning text-dark';
                            } else {
                                $status_stok = 'aman';
                                $badge_class = 'bg-success-subtle text-success border border-success-subtle';
                            }
                            $kat_nama = $b['nama_kategori'] ?? '-';
                            $sup_nama = $b['nama_supplier'] ?? '-';
                        ?>
                        <tr class="baris-barang"
                            data-kategori="<?= htmlspecialchars(strtolower($kat_nama)); ?>"
                            data-status="<?= $status_stok; ?>">
                            <td><?= $no++; ?></td>
                            <td class="fw-bold text-danger"><?= htmlspecialchars($b['kode_barang']); ?></td>
                            <td class="fw-semibold"><?= htmlspecialchars($b['nama_barang']); ?></td>
                            <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($kat_nama); ?></span></td>
                            <td class="text-secondary"><?= htmlspecialchars($sup_nama); ?></td>
                            <td>
                                <span class="badge bg-dark-subtle text-dark border">
                                    <i class="bi bi-geo-alt-fill text-danger me-1"></i><?= htmlspecialchars($b['lokasi_rak'] ?: '-'); ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <span class="badge <?= $badge_class; ?>">
                                    <?= number_format($b['stok']) . ' ' . htmlspecialchars($b['satuan']); ?>
                                </span>
                                <div class="text-muted" style="font-size: 0.72rem;">Min: <?= (int)$b['stok_minimum']; ?></div>
                            </td>
                            <td class="text-end">
                                <a href="<?= base_url('barang/label/' . $b['id_barang']); ?>"
                                   target="_blank"
                                   class="btn btn-sm btn-outline-danger"
                                   title="Cetak Label QR SKU">
                                    <i class="bi bi-qr-code"></i>
                                </a>
                                <?php if ($can_manage): ?>
                                    <button type="button" class="btn btn-sm btn-outline-secondary"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalEditBarang<?= $b['id_barang']; ?>">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <a href="<?= base_url('barang/hapus/' . $b['id_barang']); ?>"
                                       class="btn btn-sm btn-outline-danger"
                                       onclick="return confirm('Hapus barang <?= htmlspecialchars($b['nama_barang']); ?>? Semua riwayat transaksi barang ini juga akan terhapus.')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if ($can_manage): ?>
<!-- Modal Edit Barang (Di luar tabel) -->
<?php if (!empty($barang)): ?>
    <?php foreach ($barang as $b): ?>
        <div class="modal fade" id="modalEditBarang<?= $b['id_barang']; ?>" tabindex="-1">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <form action="<?= base_url('barang/edit'); ?>" method="POST" class="modal-content">
                    <div class="modal-header bg-danger text-white py-2">
                        <h6 class="modal-title fw-bold"><i class="bi bi-pencil-square me-1"></i> Edit Data Barang</h6>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="id_barang" value="<?= $b['id_barang']; ?>">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Kode Barang / SKU</label>
                                <input type="text" name="kode_barang" class="form-control text-uppercase" value="<?= htmlspecialchars($b['kode_barang']); ?>" required>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label small fw-semibold">Nama Barang</label>
                                <input type="text" name="nama_barang" class="form-control" value="<?= htmlspecialchars($b['nama_barang']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Kategori</label>
                                <select name="id_kategori" class="form-select">
                                    <option value="">-- Pilih Kategori --</option>
                                    <?php foreach ($kategori as $k): ?>
                                        <option value="<?= $k['id_kategori']; ?>" <?= $b['id_kategori'] == $k['id_kategori'] ? 'selected' : ''; ?>>
                                            <?= htmlspecialchars($k['nama_kategori']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Supplier Utama</label>
                                <select name="id_supplier" class="form-select">
                                    <option value="">-- Pilih Supplier --</option>
                                    <?php foreach ($supplier as $s): ?>
                                        <option value="<?= $s['id_supplier']; ?>" <?= $b['id_supplier'] == $s['id_supplier'] ? 'selected' : ''; ?>>
                                            <?= htmlspecialchars($s['nama_supplier']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-semibold">Satuan</label>
                                <input type="text" name="satuan" class="form-control" value="<?= htmlspecialchars($b['satuan']); ?>" placeholder="Pcs / Box / Roll" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-semibold">Stok Fisik</label>
                                <input type="number" name="stok" class="form-control" min="0" value="<?= (int)$b['stok']; ?>" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-semibold">Stok Minimum</label>
                                <input type="number" name="stok_minimum" class="form-control" min="0" value="<?= (int)$b['stok_minimum']; ?>" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-semibold">Lokasi Rak</label>
                                <input type="text" name="lokasi_rak" class="form-control text-uppercase" value="<?= htmlspecialchars($b['lokasi_rak'] ?? ''); ?>" placeholder="RAK-A1">
                            </div>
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

<!-- Modal Tambah Barang -->
<div class="modal fade" id="modalTambahBarang" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form action="<?= base_url('barang/tambah'); ?>" method="POST" class="modal-content">
            <div class="modal-header bg-danger text-white py-2">
                <h6 class="modal-title fw-bold"><i class="bi bi-box-seam me-1"></i> Tambah Barang Baru</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Kode Barang / SKU</label>
                        <input type="text" name="kode_barang" class="form-control text-uppercase fw-bold" value="<?= $kode_otomatis; ?>" required>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label small fw-semibold">Nama Barang</label>
                        <input type="text" name="nama_barang" class="form-control" placeholder="Contoh: Kabel UTP Cat6 Belden 305m" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Kategori</label>
                        <select name="id_kategori" class="form-select">
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach ($kategori as $k): ?>
                                <option value="<?= $k['id_kategori']; ?>"><?= htmlspecialchars($k['nama_kategori']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Supplier Utama</label>
                        <select name="id_supplier" class="form-select">
                            <option value="">-- Pilih Supplier --</option>
                            <?php foreach ($supplier as $s): ?>
                                <option value="<?= $s['id_supplier']; ?>"><?= htmlspecialchars($s['nama_supplier']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Satuan</label>
                        <input type="text" name="satuan" class="form-control" placeholder="Pcs / Box / Unit" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Stok Awal</label>
                        <input type="number" name="stok" class="form-control" min="0" value="0" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Stok Minimum</label>
                        <input type="number" name="stok_minimum" class="form-control" min="0" value="5" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Lokasi Rak</label>
                        <input type="text" name="lokasi_rak" class="form-control text-uppercase" placeholder="RAK-A1">
                    </div>
                </div>
            </div>
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-sm btn-light border" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm btn-red">Simpan Barang</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('searchBarang');
        const filterKat   = document.getElementById('filterKategori');
        const filterStok  = document.getElementById('filterStatusStok');
        const rows        = document.querySelectorAll('.baris-barang');

        function terapkanFilter() {
            const keyword  = searchInput.value.toLowerCase().trim();
            const kategori = filterKat.value;
            const status   = filterStok.value;

            rows.forEach(row => {
                const teksRow   = row.textContent.toLowerCase();
                const rowKat    = row.getAttribute('data-kategori');
                const rowStatus = row.getAttribute('data-status');

                const cocokTeks   = teksRow.includes(keyword);
                const cocokKat    = kategori === '' || rowKat === kategori;
                const cocokStatus = status === '' || rowStatus === status;

                row.style.display = (cocokTeks && cocokKat && cocokStatus) ? '' : 'none';
            });
        }

        if (searchInput) searchInput.addEventListener('input', terapkanFilter);
        if (filterKat)   filterKat.addEventListener('change', terapkanFilter);
        if (filterStok)  filterStok.addEventListener('change', terapkanFilter);

        const btnScanBarang   = document.getElementById('btnScanBarang');
        const readerContainer = document.getElementById('qrReaderBarang');
        let html5QrCode = null;
        let camAktif    = false;

        async function stopKamera() {
            if (html5QrCode && camAktif) {
                try {
                    await html5QrCode.stop();
                    html5QrCode.clear();
                } catch (e) {}
            }
            camAktif = false;
            readerContainer.style.display = 'none';
            if (btnScanBarang) {
                btnScanBarang.innerHTML = '<i class="bi bi-qr-code-scan"></i>';
            }
        }

        if (btnScanBarang) {
            btnScanBarang.addEventListener('click', async function () {
                if (camAktif) {
                    await stopKamera();
                    return;
                }
                if (typeof Html5Qrcode === 'undefined') return;
                readerContainer.style.display = 'block';
                if (!html5QrCode) {
                    html5QrCode = new Html5Qrcode('qrReaderBarang');
                }
                try {
                    await html5QrCode.start(
                        { facingMode: 'environment' },
                        { fps: 10, qrbox: { width: 180, height: 180 } },
                        async (decodedText) => {
                            searchInput.value = decodedText.trim();
                            terapkanFilter();
                            await stopKamera();
                        },
                        () => {}
                    );
                    camAktif = true;
                    btnScanBarang.innerHTML = '<i class="bi bi-stop-circle"></i>';
                } catch (err) {
                    readerContainer.style.display = 'none';
                }
            });
        }
    });
</script>