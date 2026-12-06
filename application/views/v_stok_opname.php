<?php
    $kode_opname_baru = $kode_otomatis ?? ($kode_opname ?? ('SO-' . date('YmdHis')));
    $list_barang      = $barang ?? [];
    $list_riwayat     = $riwayat ?? ($stok_opname ?? []);
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-0">Stok Opname & Penyesuaian Stok</h4>
        <small class="text-secondary">Pencocokan stok fisik rak gudang dengan saldo sistem beserta catatan selisih</small>
    </div>
    <button type="button" class="btn btn-sm btn-red px-3" data-bs-toggle="modal" data-bs-target="#modalStokOpname">
        <i class="bi bi-clipboard-check-fill me-1"></i> Catat Stok Opname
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
                <input type="text" id="searchOpname" class="form-control" placeholder="Cari kode opname, SKU, barang, atau alasan...">
            </div>
        </div>
    </div>
</div>

<div class="lt-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small" id="tabelOpname">
            <thead class="table-light">
                <tr>
                    <th style="width: 50px;">No</th>
                    <th style="width: 115px;">Kode</th>
                    <th style="width: 105px;">Tanggal</th>
                    <th>Barang</th>
                    <th class="text-end" style="width: 110px;">Stok Sistem</th>
                    <th class="text-end" style="width: 110px;">Stok Fisik</th>
                    <th class="text-end" style="width: 120px;">Selisih</th>
                    <th>Alasan / Catatan</th>
                    <th style="width: 130px;">Petugas</th>
                    <th class="text-end" style="width: 75px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($list_riwayat)): ?>
                    <tr>
                        <td colspan="10" class="text-center text-muted py-4">Belum ada catatan stok opname.</td>
                    </tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($list_riwayat as $row): ?>
                        <?php
                            $id_opname = (int)($row['id_opname'] ?? $row['id'] ?? 0);
                            $kode_so   = $row['kode_opname'] ?? ($row['kode_transaksi'] ?? '-');
                            $tgl_so    = $row['tanggal_opname'] ?? ($row['tanggal'] ?? date('Y-m-d'));
                            $selisih   = (int)($row['selisih'] ?? 0);
                            $satuan    = htmlspecialchars($row['satuan'] ?? 'Unit');

                            if ($selisih > 0) {
                                $selisih_text  = '+' . number_format($selisih) . ' ' . $satuan;
                                $selisih_class = 'text-success fw-bold';
                            } elseif ($selisih < 0) {
                                $selisih_text  = number_format($selisih) . ' ' . $satuan;
                                $selisih_class = 'text-danger fw-bold';
                            } else {
                                $selisih_text  = '0 ' . $satuan;
                                $selisih_class = 'text-secondary fw-semibold';
                            }
                        ?>
                        <tr class="baris-opname">
                            <td><?= $no++; ?></td>
                            <td class="fw-bold"><?= htmlspecialchars($kode_so); ?></td>
                            <td><?= date('d/m/Y', strtotime($tgl_so)); ?></td>
                            <td>
                                <div class="fw-semibold"><?= htmlspecialchars($row['nama_barang'] ?? '-'); ?></div>
                                <div class="text-muted" style="font-size: 0.75rem;">
                                    <?= htmlspecialchars($row['kode_barang'] ?? '-'); ?>
                                    <?php if (!empty($row['lokasi_rak'])): ?>
                                        · Rak: <?= htmlspecialchars($row['lokasi_rak']); ?>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="text-end"><?= number_format((int)($row['stok_sistem'] ?? 0)) . ' ' . $satuan; ?></td>
                            <td class="text-end fw-semibold"><?= number_format((int)($row['stok_fisik'] ?? 0)) . ' ' . $satuan; ?></td>
                            <td class="text-end <?= $selisih_class; ?>"><?= $selisih_text; ?></td>
                            <td class="text-secondary"><?= htmlspecialchars($row['alasan'] ?? ($row['keterangan'] ?? '-')); ?></td>
                            <td><?= htmlspecialchars($row['nama_lengkap'] ?? ($row['nama_petugas'] ?? '-')); ?></td>
                            <td class="text-end">
                                <?php if ($id_opname > 0): ?>
                                    <a href="<?= base_url('dokumen/berita_acara/' . $id_opname); ?>"
                                       class="btn btn-sm btn-outline-danger"
                                       title="Cetak Berita Acara">
                                        <i class="bi bi-file-earmark-medical"></i>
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

<!-- Modal Catat Stok Opname -->
<div class="modal fade" id="modalStokOpname" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form action="<?= base_url('stok_opname/simpan'); ?>" method="POST" class="modal-content">
            <div class="modal-header bg-danger text-white py-2">
                <h6 class="modal-title fw-bold"><i class="bi bi-clipboard-check-fill me-1"></i> Catat Stok Opname</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Kode Opname</label>
                        <input type="text" name="kode_opname" class="form-control form-control-sm fw-bold bg-light" value="<?= htmlspecialchars($kode_opname_baru); ?>" readonly>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Tanggal Opname</label>
                        <input type="date" name="tanggal_opname" class="form-control form-control-sm" value="<?= date('Y-m-d'); ?>" required>
                    </div>

                    <!-- Scan QR / Input SKU (Live + Foto HP Android) -->
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Scan QR / Input Kode SKU Cepat</label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-light"><i class="bi bi-qr-code-scan text-danger"></i></span>
                            <input type="text" id="skuScanOpname" class="form-control text-uppercase" placeholder="BRG-0001">
                            <button type="button" class="btn btn-dark" id="btnCariSkuOpname">Pilih</button>
                            <button type="button" class="btn btn-outline-danger" id="btnToggleCamOpname" title="Kamera Live (HTTPS/Localhost)">
                                <i class="bi bi-camera-video"></i>
                            </button>
                            <label class="btn btn-danger mb-0" title="Foto Label QR pakai Kamera HP">
                                <i class="bi bi-camera-fill"></i> Foto QR
                                <input type="file" id="fileQrOpname" accept="image/*" capture="environment" hidden>
                            </label>
                        </div>
                        <div id="statusScanOpname" class="form-text text-secondary" style="font-size: 0.74rem;"></div>
                        <div id="qrReaderOpname" class="mt-2 rounded overflow-hidden border" style="display: none;"></div>
                        <div id="qrFileReaderOpname" style="display: none;"></div>
                    </div>

                    <div class="col-12">
                        <label class="form-label small fw-semibold">Pilih Barang</label>
                        <select name="id_barang" id="selectBarangOpname" class="form-select form-select-sm" required>
                            <option value="" data-stok="0" data-satuan="" data-kode="">-- Pilih Barang --</option>
                            <?php foreach ($list_barang as $b): ?>
                                <option value="<?= (int)$b['id_barang']; ?>"
                                        data-kode="<?= htmlspecialchars(strtoupper($b['kode_barang'])); ?>"
                                        data-stok="<?= (int)$b['stok']; ?>"
                                        data-satuan="<?= htmlspecialchars($b['satuan']); ?>">
                                    [<?= htmlspecialchars($b['kode_barang']); ?>] <?= htmlspecialchars($b['nama_barang']); ?> (Sistem: <?= (int)$b['stok']; ?> <?= htmlspecialchars($b['satuan']); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Stok Sistem Saat Ini</label>
                        <input type="text" id="infoStokSistem" class="form-control form-control-sm bg-light" value="0" readonly>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Stok Fisik Hasil Hitung</label>
                        <input type="number" name="stok_fisik" id="inputStokFisik" class="form-control form-control-sm" min="0" placeholder="0" required>
                    </div>
                    <div class="col-12">
                        <div class="p-2 rounded bg-light border small d-flex justify-content-between align-items-center">
                            <span class="text-secondary">Estimasi Selisih (Fisik - Sistem):</span>
                            <span id="previewSelisih" class="fw-bold text-secondary">0</span>
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Alasan Penyesuaian</label>
                        <input type="text" name="alasan" class="form-control form-control-sm" placeholder="Contoh: Barang rusak / selisih hitung rak" required>
                    </div>
                </div>
            </div>
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-sm btn-light border" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm btn-red">Simpan & Sesuaikan Stok</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('searchOpname');
        const rows        = document.querySelectorAll('.baris-opname');

        if (searchInput) {
            searchInput.addEventListener('input', function () {
                const keyword = this.value.toLowerCase().trim();
                rows.forEach(row => {
                    row.style.display = row.textContent.toLowerCase().includes(keyword) ? '' : 'none';
                });
            });
        }

        const selectBarang    = document.getElementById('selectBarangOpname');
        const infoSistem      = document.getElementById('infoStokSistem');
        const inputFisik      = document.getElementById('inputStokFisik');
        const previewSel      = document.getElementById('previewSelisih');
        const skuInput        = document.getElementById('skuScanOpname');
        const btnCariSku      = document.getElementById('btnCariSkuOpname');
        const btnToggleCam    = document.getElementById('btnToggleCamOpname');
        const fileQrInput     = document.getElementById('fileQrOpname');
        const readerContainer = document.getElementById('qrReaderOpname');
        const statusScan      = document.getElementById('statusScanOpname');
        const modalEl         = document.getElementById('modalStokOpname');

        function updatePreviewOpname() {
            const opt = selectBarang.options[selectBarang.selectedIndex];
            const stokSistem = opt ? parseInt(opt.getAttribute('data-stok') || '0', 10) : 0;
            const satuan     = opt ? (opt.getAttribute('data-satuan') || '') : '';

            infoSistem.value = opt && opt.value ? (stokSistem + (satuan ? ' ' + satuan : '')) : '0';

            const fisikVal = parseInt(inputFisik.value, 10);
            if (!opt || !opt.value || isNaN(fisikVal)) {
                previewSel.textContent = '0' + (satuan ? ' ' + satuan : '');
                previewSel.className = 'fw-bold text-secondary';
                return;
            }

            const selisih = fisikVal - stokSistem;
            if (selisih > 0) {
                previewSel.textContent = '+' + selisih + (satuan ? ' ' + satuan : '');
                previewSel.className = 'fw-bold text-success';
            } else if (selisih < 0) {
                previewSel.textContent = selisih + (satuan ? ' ' + satuan : '');
                previewSel.className = 'fw-bold text-danger';
            } else {
                previewSel.textContent = '0' + (satuan ? ' ' + satuan : '');
                previewSel.className = 'fw-bold text-secondary';
            }
        }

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
                    updatePreviewOpname();
                    statusScan.className = 'form-text text-success fw-semibold';
                    statusScan.textContent = 'Barang terdeteksi: ' + opt.text;
                    if (inputFisik) inputFisik.focus();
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
            if (!html5QrCode) html5QrCode = new Html5Qrcode('qrReaderOpname');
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
                    'qrFileReaderOpname',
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

        if (selectBarang) selectBarang.addEventListener('change', updatePreviewOpname);
        if (inputFisik)   inputFisik.addEventListener('input', updatePreviewOpname);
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