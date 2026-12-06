<?php
    $kode_trx_masuk = $kode_otomatis ?? ($kode_transaksi ?? ('TRX-IN-' . date('YmdHis')));
    $list_barang    = $barang ?? ($data_barang ?? []);
    $list_supplier  = $supplier ?? ($data_supplier ?? []);
    $list_riwayat   =$riwayat ?? ($barang_masuk ?? ($transaksi ?? []));
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-0">Transaksi Barang Masuk</h4>
        <small class="text-secondary">Pencatatan penerimaan barang dari supplier, scan QR SKU, dan penambahan stok gudang</small>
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

<div class="lt-card p-3 mb-3">
    <div class="row">
        <div class="col-md-5">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-white text-danger"><i class="bi bi-search"></i></span>
                <input type="text" id="searchMasuk" class="form-control" placeholder="Cari no. transaksi, barang, supplier, atau keterangan...">
            </div>
        </div>
    </div>
</div>

<div class="lt-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small" id="tabelMasuk">
            <thead class="table-light">
                <tr>
                    <th style="width: 50px;">No</th>
                    <th style="width: 145px;">No. Transaksi</th>
                    <th style="width: 105px;">Tanggal</th>
                    <th>Barang</th>
                    <th>Supplier</th>
                    <th class="text-end" style="width: 125px;">Jumlah Masuk</th>
                    <th style="width: 130px;">Petugas</th>
                    <th>Keterangan</th>
                    <th class="text-end" style="width: 80px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($list_riwayat)): ?>
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">Belum ada transaksi barang masuk.</td>
                    </tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($list_riwayat as$row): ?>
                        <?php
                            $id_masuk = (int)($row['id_masuk'] ?? $row['id'] ?? 0);$tgl_raw  = $row['tanggal_masuk'] ?? ($row['tanggal'] ?? date('Y-m-d'));
                            $satuan_t = htmlspecialchars($row['satuan'] ?? 'Unit');
                        ?>
                        <tr class="baris-masuk">
                            <td><?= $no++; ?></td>
                            <td class="fw-bold"><?= htmlspecialchars($row['kode_transaksi'] ?? '-'); ?></td>
                            <td><?= date('d/m/Y', strtotime($tgl_raw)); ?></td>
                            <td>
                                <div class="fw-semibold"><?= htmlspecialchars($row['nama_barang'] ?? '-'); ?></div>
                                <div class="text-muted" style="font-size: 0.75rem;"><?= htmlspecialchars($row['kode_barang'] ?? '-'); ?></div>
                            </td>
                            <td><?= htmlspecialchars($row['nama_supplier'] ?? '-'); ?></td>
                            <td class="text-end">
                                <span class="badge bg-success-subtle text-success border border-success-subtle fw-semibold">
                                    +<?= number_format((int)($row['jumlah'] ?? 0)) . ' ' .$satuan_t; ?>
                                </span>
                            </td>
                            <td><?= htmlspecialchars($row['nama_lengkap'] ?? ($row['nama_petugas'] ?? '-')); ?></td>
                            <td class="text-secondary"><?= htmlspecialchars($row['keterangan'] ?? '-'); ?></td>
                            <td class="text-end">
                                <?php if ($id_masuk > 0 && in_array($this->session->userdata('role'), ['admin', 'manager'])): ?>
                                    <a href="<?= base_url('barang_masuk/hapus/' . $id_masuk); ?>"
                                       class="btn btn-sm btn-outline-danger"
                                       title="Hapus Transaksi"
                                       onclick="return confirm('Hapus transaksi <?= htmlspecialchars($row['kode_transaksi'] ?? ''); ?>?')">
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

<!-- Modal Catat Barang Masuk -->
<div class="modal fade" id="modalBarangMasuk" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form action="<?= base_url('barang_masuk/simpan'); ?>" method="POST" class="modal-content">
            <div class="modal-header bg-danger text-white py-2">
                <h6 class="modal-title fw-bold"><i class="bi bi-box-arrow-in-down me-1"></i> Catat Barang Masuk</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">No. Transaksi</label>
                        <input type="text" name="kode_transaksi" class="form-control form-control-sm fw-bold bg-light" value="<?= htmlspecialchars($kode_trx_masuk); ?>" readonly>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Tanggal Masuk</label>
                        <input type="date" name="tanggal_masuk" class="form-control form-control-sm" value="<?= date('Y-m-d'); ?>" required>
                    </div>

                    <!-- Scan QR / Input SKU (Live + Foto HP Android) -->
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Scan QR / Input Kode SKU Cepat</label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-light"><i class="bi bi-qr-code-scan text-danger"></i></span>
                            <input type="text" id="skuScanMasuk" class="form-control text-uppercase" placeholder="BRG-0001">
                            <button type="button" class="btn btn-dark" id="btnCariSkuMasuk">Pilih</button>
                            <button type="button" class="btn btn-outline-danger" id="btnToggleCamMasuk" title="Kamera Live (HTTPS/Localhost)">
                                <i class="bi bi-camera-video"></i>
                            </button>
                            <label class="btn btn-danger mb-0" title="Foto Label QR pakai Kamera HP">
                                <i class="bi bi-camera-fill"></i> Foto QR
                                <input type="file" id="fileQrMasuk" accept="image/*" capture="environment" hidden>
                            </label>
                        </div>
                        <div id="statusScanMasuk" class="form-text text-secondary" style="font-size: 0.74rem;"></div>
                        <div id="qrReaderMasuk" class="mt-2 rounded overflow-hidden border" style="display: none;"></div>
                        <div id="qrFileReaderMasuk" style="display: none;"></div>
                    </div>

                    <div class="col-12">
                        <label class="form-label small fw-semibold">Pilih Barang</label>
                        <select name="id_barang" id="selectBarangMasuk" class="form-select form-select-sm" required>
                            <option value="">-- Pilih Barang --</option>
                            <?php foreach ($list_barang as$b): ?>
                                <option value="<?= (int)$b['id_barang']; ?>"
                                        data-kode="<?= htmlspecialchars(strtoupper($b['kode_barang'])); ?>"
                                        data-supplier="<?= htmlspecialchars($b['id_supplier'] ?? ''); ?>">
                                    [<?= htmlspecialchars($b['kode_barang']); ?>] <?= htmlspecialchars($b['nama_barang']); ?> (Stok: <?= (int)$b['stok']; ?> <?= htmlspecialchars($b['satuan']); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Supplier</label>
                        <select name="id_supplier" id="selectSupplierMasuk" class="form-select form-select-sm">
                            <option value="">-- Pilih Supplier --</option>
                            <?php foreach ($list_supplier as$s): ?>
                                <option value="<?= (int)$s['id_supplier']; ?>"><?= htmlspecialchars($s['nama_supplier']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Jumlah Masuk</label>
                        <input type="number" name="jumlah" id="jumlahMasuk" class="form-control form-control-sm" min="1" placeholder="0" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Keterangan</label>
                        <input type="text" name="keterangan" class="form-control form-control-sm" placeholder="Opsional">
                    </div>
                </div>
            </div>
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-sm btn-light border" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm btn-red">Simpan Transaksi</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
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

        const skuInput        = document.getElementById('skuScanMasuk');
        const btnCariSku      = document.getElementById('btnCariSkuMasuk');
        const btnToggleCam    = document.getElementById('btnToggleCamMasuk');
        const fileQrInput     = document.getElementById('fileQrMasuk');
        const readerContainer = document.getElementById('qrReaderMasuk');
        const statusScan      = document.getElementById('statusScanMasuk');
        const selectBarang    = document.getElementById('selectBarangMasuk');
        const selectSupplier  = document.getElementById('selectSupplierMasuk');
        const jumlahInput     = document.getElementById('jumlahMasuk');
        const modalEl         = document.getElementById('modalBarangMasuk');

        let html5QrCode = null;
        let camAktif    = false;

        function pilihBarangByKode(rawCode) {
            const kode = window.LogiTrackQR ? window.LogiTrackQR.ekstrakKode(rawCode) : rawCode.trim().toUpperCase();
            if (!kode) return false;

            for (let i = 0; i < selectBarang.options.length; i++) {
                const opt = selectBarang.options[i];
                const optKode = (opt.getAttribute('data-kode') || '').toUpperCase();
                if (optKode === kode) {
                    selectBarang.selectedIndex = i;
                    const supId = opt.getAttribute('data-supplier');
                    if (supId && selectSupplier) selectSupplier.value = supId;
                    statusScan.className = 'form-text text-success fw-semibold';
                    statusScan.textContent = 'Barang terdeteksi: ' + opt.text;
                    if (jumlahInput) jumlahInput.focus();
                    return true;
                }
            }

            statusScan.className = 'form-text text-danger fw-semibold';
            statusScan.textContent = 'Kode SKU "' + kode + '" tidak ditemukan di katalog barang.';
            return false;
        }

        async function stopKamera() {
            if (html5QrCode && camAktif) {
                try {
                    await html5QrCode.stop();
                    html5QrCode.clear();
                } catch (e) {}
            }
            camAktif = false;
            readerContainer.style.display = 'none';
            if (btnToggleCam) btnToggleCam.innerHTML = '<i class="bi bi-camera-video"></i>';
        }

        async function toggleKamera() {
            if (camAktif) { await stopKamera(); return; }
            if (typeof Html5Qrcode === 'undefined') {
                statusScan.className = 'form-text text-danger';
                statusScan.textContent = 'Gunakan tombol Foto QR atau ketik kode SKU manual.';
                return;
            }
            readerContainer.style.display = 'block';
            if (!html5QrCode) html5QrCode = new Html5Qrcode('qrReaderMasuk');
            try {
                await html5QrCode.start(
                    { facingMode: 'environment' },
                    { fps: 10, qrbox: { width: 200, height: 200 } },
                    async (decodedText) => {
                        const kode = window.LogiTrackQR.ekstrakKode(decodedText);
                        skuInput.value = kode;
                        pilihBarangByKode(kode);
                        await stopKamera();
                    },
                    () => {}
                );
                camAktif = true;
                btnToggleCam.innerHTML = '<i class="bi bi-stop-circle"></i>';
                statusScan.className = 'form-text text-secondary';
                statusScan.textContent = 'Arahkan kamera ke label QR SKU...';
            } catch (err) {
                readerContainer.style.display = 'none';
                statusScan.className = 'form-text text-warning fw-semibold';
                statusScan.textContent = 'Kamera live diblokir browser HTTP. Klik tombol "Foto QR" di sebelahnya.';
            }
        }

        if (fileQrInput) {
            fileQrInput.addEventListener('change', function () {
                const file = this.files[0];
                if (!file) return;
                statusScan.className = 'form-text text-secondary';
                statusScan.textContent = 'Membaca QR dari foto...';
                window.LogiTrackQR.scanDariFile(
                    file,
                    'qrFileReaderMasuk',
                    (kode) => {
                        skuInput.value = kode;
                        pilihBarangByKode(kode);
                    },
                    (errMsg) => {
                        statusScan.className = 'form-text text-danger fw-semibold';
                        statusScan.textContent = errMsg;
                    }
                );
                this.value = '';
            });
        }

        if (skuInput) {
            skuInput.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') { e.preventDefault(); pilihBarangByKode(this.value); }
            });
        }
        if (btnCariSku)   btnCariSku.addEventListener('click', () => pilihBarangByKode(skuInput.value));
        if (btnToggleCam) btnToggleCam.addEventListener('click', toggleKamera);
        if (modalEl)      modalEl.addEventListener('hidden.bs.modal', stopKamera);
    });
</script>