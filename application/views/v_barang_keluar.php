<?php
    $kode_trx     = $kode_otomatis ?? ($kode_transaksi ?? ('TRX-OUT-' . date('YmdHis')));
    $list_barang  = $barang ?? [];
    $list_riwayat = $riwayat ?? ($barang_keluar ?? []);
?>

<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-0">Transaksi Barang Keluar</h4>
        <small class="text-secondary">Pencatatan pengeluaran barang gudang, scan QR SKU, validasi stok, dan cetak surat jalan</small>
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

<!-- Bar Pencarian -->
<div class="lt-card p-3 mb-3">
    <div class="row">
        <div class="col-md-5">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-white text-danger"><i class="bi bi-search"></i></span>
                <input type="text" id="searchKeluar" class="form-control" placeholder="Cari no. transaksi, barang, tujuan, atau keterangan...">
            </div>
        </div>
    </div>
</div>

<!-- Tabel Barang Keluar -->
<div class="lt-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small" id="tabelKeluar">
            <thead class="table-light">
                <tr>
                    <th style="width: 50px;">No</th>
                    <th style="width: 145px;">No. Transaksi</th>
                    <th style="width: 105px;">Tanggal</th>
                    <th>Barang</th>
                    <th>Tujuan / Penerima</th>
                    <th class="text-end" style="width: 125px;">Jumlah Keluar</th>
                    <th style="width: 130px;">Petugas</th>
                    <th>Keterangan</th>
                    <th class="text-end" style="width: 110px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($list_riwayat)): ?>
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">Belum ada transaksi barang keluar.</td>
                    </tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($list_riwayat as $row): ?>
                        <?php
                            $id_keluar = (int)($row['id_keluar'] ?? $row['id'] ?? 0);
                            $tgl_raw   = $row['tanggal_keluar'] ?? ($row['tanggal'] ?? date('Y-m-d'));
                            $satuan_tx = htmlspecialchars($row['satuan'] ?? 'Unit');
                        ?>
                        <tr class="baris-keluar">
                            <td><?= $no++; ?></td>
                            <td class="fw-bold"><?= htmlspecialchars($row['kode_transaksi'] ?? '-'); ?></td>
                            <td><?= date('d/m/Y', strtotime($tgl_raw)); ?></td>
                            <td>
                                <div class="fw-semibold"><?= htmlspecialchars($row['nama_barang'] ?? '-'); ?></div>
                                <div class="text-muted" style="font-size: 0.75rem;"><?= htmlspecialchars($row['kode_barang'] ?? '-'); ?></div>
                            </td>
                            <td><?= htmlspecialchars($row['tujuan'] ?? '-'); ?></td>
                            <td class="text-end">
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle fw-semibold">
                                    -<?= number_format((int)($row['jumlah'] ?? 0)) . ' ' . $satuan_tx; ?>
                                </span>
                            </td>
                            <td><?= htmlspecialchars($row['nama_lengkap'] ?? ($row['nama_petugas'] ?? '-')); ?></td>
                            <td class="text-secondary"><?= htmlspecialchars($row['keterangan'] ?? '-'); ?></td>
                            <td class="text-end">
                                <?php if ($id_keluar > 0): ?>
                                    <a href="<?= base_url('dokumen/surat_jalan/' . $id_keluar); ?>"
                                       target="_blank"
                                       class="btn btn-sm btn-outline-danger"
                                       title="Cetak Surat Jalan">
                                        <i class="bi bi-file-earmark-text"></i>
                                    </a>
                                    <?php if (in_array($this->session->userdata('role'), ['admin', 'manager'])): ?>
                                        <a href="<?= base_url('barang_keluar/hapus/' . $id_keluar); ?>"
                                           class="btn btn-sm btn-outline-secondary"
                                           title="Hapus & Kembalikan Stok"
                                           onclick="return confirm('Hapus transaksi <?= htmlspecialchars($row['kode_transaksi'] ?? ''); ?>? Stok barang akan dikembalikan.')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Catat Barang Keluar -->
<div class="modal fade" id="modalBarangKeluar" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form action="<?= base_url('barang_keluar/simpan'); ?>" method="POST" class="modal-content">
            <div class="modal-header bg-danger text-white py-2">
                <h6 class="modal-title fw-bold"><i class="bi bi-box-arrow-up me-1"></i> Catat Barang Keluar</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">No. Transaksi</label>
                        <input type="text" name="kode_transaksi" class="form-control form-control-sm fw-bold bg-light" value="<?= htmlspecialchars($kode_trx); ?>" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Tanggal Keluar</label>
                        <input type="date" name="tanggal_keluar" class="form-control form-control-sm" value="<?= date('Y-m-d'); ?>" required>
                    </div>

                    <!-- Scan QR / Input Kode SKU -->
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Scan QR / Input Kode SKU Cepat</label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-light"><i class="bi bi-qr-code-scan text-danger"></i></span>
                            <input type="text" id="skuScanKeluar" class="form-control text-uppercase" placeholder="Scan / ketik BRG-0001 lalu tekan Enter">
                            <button type="button" class="btn btn-dark" id="btnCariSkuKeluar">Pilih</button>
                            <button type="button" class="btn btn-outline-danger" id="btnToggleCamKeluar">
                                <i class="bi bi-camera-video me-1"></i> Kamera
                            </button>
                        </div>
                        <div id="statusScanKeluar" class="form-text text-secondary" style="font-size: 0.74rem;"></div>
                        <div id="qrReaderKeluar" class="mt-2 rounded overflow-hidden border" style="display: none;"></div>
                    </div>

                    <div class="col-12">
                        <label class="form-label small fw-semibold">Pilih Barang</label>
                        <select name="id_barang" id="selectBarangKeluar" class="form-select form-select-sm" required>
                            <option value="">-- Pilih Barang --</option>
                            <?php foreach ($list_barang as $b): ?>
                                <option value="<?= (int)$b['id_barang']; ?>"
                                        data-kode="<?= htmlspecialchars(strtoupper($b['kode_barang'])); ?>">
                                    [<?= htmlspecialchars($b['kode_barang']); ?>] <?= htmlspecialchars($b['nama_barang']); ?> (Stok: <?= (int)$b['stok']; ?> <?= htmlspecialchars($b['satuan']); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Tujuan / Penerima</label>
                        <input type="text" name="tujuan" id="tujuanKeluar" class="form-control form-control-sm" placeholder="Contoh: Tim Lapangan / Proyek A" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Jumlah Keluar</label>
                        <input type="number" name="jumlah" id="jumlahKeluar" class="form-control form-control-sm" min="1" placeholder="0" required>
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

        const skuInput        = document.getElementById('skuScanKeluar');
        const btnCariSku      = document.getElementById('btnCariSkuKeluar');
        const btnToggleCam    = document.getElementById('btnToggleCamKeluar');
        const readerContainer = document.getElementById('qrReaderKeluar');
        const statusScan      = document.getElementById('statusScanKeluar');
        const selectBarang    = document.getElementById('selectBarangKeluar');
        const tujuanInput     = document.getElementById('tujuanKeluar');
        const modalEl         = document.getElementById('modalBarangKeluar');

        let html5QrCode = null;
        let camAktif    = false;

        function ekstrakKodeSku(rawText) {
            if (!rawText) return '';
            const trimmed = rawText.trim();
            try {
                const url = new URL(trimmed);
                const cariParam = url.searchParams.get('cari');
                if (cariParam) return cariParam.trim().toUpperCase();
            } catch (e) {}
            return trimmed.toUpperCase();
        }

        function pilihBarangByKode(rawCode) {
            const kode = ekstrakKodeSku(rawCode);
            if (!kode) return false;

            for (let i = 0; i < selectBarang.options.length; i++) {
                const opt = selectBarang.options[i];
                const optKode = (opt.getAttribute('data-kode') || '').toUpperCase();
                if (optKode === kode) {
                    selectBarang.selectedIndex = i;
                    statusScan.className = 'form-text text-success fw-semibold';
                    statusScan.textContent = 'Barang terdeteksi: ' + opt.text;
                    if (tujuanInput) tujuanInput.focus();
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
            if (btnToggleCam) {
                btnToggleCam.innerHTML = '<i class="bi bi-camera-video me-1"></i> Kamera';
            }
        }

        async function toggleKamera() {
            if (camAktif) {
                await stopKamera();
                return;
            }
            if (typeof Html5Qrcode === 'undefined') {
                statusScan.className = 'form-text text-danger';
                statusScan.textContent = 'Library scanner kamera tidak dapat dimuat.';
                return;
            }
            readerContainer.style.display = 'block';
            if (!html5QrCode) {
                html5QrCode = new Html5Qrcode('qrReaderKeluar');
            }
            try {
                await html5QrCode.start(
                    { facingMode: 'environment' },
                    { fps: 10, qrbox: { width: 200, height: 200 } },
                    async (decodedText) => {
                        skuInput.value = ekstrakKodeSku(decodedText);
                        pilihBarangByKode(decodedText);
                        await stopKamera();
                    },
                    () => {}
                );
                camAktif = true;
                btnToggleCam.innerHTML = '<i class="bi bi-stop-circle me-1"></i> Stop';
                statusScan.className = 'form-text text-secondary';
                statusScan.textContent = 'Arahkan kamera ke label QR SKU barang...';
            } catch (err) {
                readerContainer.style.display = 'none';
                statusScan.className = 'form-text text-danger';
                statusScan.textContent = 'Kamera tidak tersedia atau izin kamera ditolak.';
            }
        }

        if (skuInput) {
            skuInput.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    pilihBarangByKode(this.value);
                }
            });
        }
        if (btnCariSku)   btnCariSku.addEventListener('click', () => pilihBarangByKode(skuInput.value));
        if (btnToggleCam) btnToggleCam.addEventListener('click', toggleKamera);
        if (modalEl)      modalEl.addEventListener('hidden.bs.modal', stopKamera);
    });
</script>