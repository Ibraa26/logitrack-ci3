<?php
    $selisih = (int)$opname['selisih'];
    $satuan  = htmlspecialchars($opname['satuan'] ?? 'Unit');
    if ($selisih > 0) {
        $selisih_label = '+' . number_format($selisih) . ' ' . $satuan . ' (Kelebihan Fisik)';
        $selisih_class = 'text-success fw-bold';
    } elseif ($selisih < 0) {
        $selisih_label = number_format($selisih) . ' ' . $satuan . ' (Kekurangan / Selisih Kurang)';
        $selisih_class = 'text-danger fw-bold';
    } else {
        $selisih_label = '0 ' . $satuan . ' (Sesuai / Seimbang)';
        $selisih_class = 'text-secondary fw-semibold';
    }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Berita Acara Stok Opname — LogiTrack'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f1f5f9;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            color: #0f172a;
            margin: 0;
        }
        .toolbar-dok {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 0.8rem 1.25rem;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .kertas-surat {
            max-width: 820px;
            margin: 1.5rem auto;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 28px 32px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.06);
        }
        .kop-surat {
            border-bottom: 3px solid #dc2626;
            padding-bottom: 14px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
        }
        .badge-dok {
            background: #fef2f2;
            color: #dc2626;
            border: 1.5px solid #dc2626;
            font-weight: 800;
            font-size: 0.78rem;
            letter-spacing: 0.05em;
            padding: 5px 12px;
            border-radius: 4px;
            text-transform: uppercase;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .narasi-ba {
            font-size: 0.88rem;
            line-height: 1.6;
            margin-bottom: 18px;
        }
        .ttd-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-top: 28px;
            text-align: center;
            font-size: 0.84rem;
        }
        .ttd-ruang {
            height: 72px;
            border-bottom: 1px dashed #94a3b8;
            margin: 8px 10px;
        }
        @page {
            size: A4 portrait;
            margin: 12mm;
        }
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background: #ffffff !important;
            }
            .kertas-surat {
                margin: 0 !important;
                padding: 0 !important;
                border: none !important;
                box-shadow: none !important;
                max-width: 100% !important;
            }
        }
    </style>
</head>
<body>

<div class="toolbar-dok no-print d-flex flex-wrap justify-content-between align-items-center gap-2 shadow-sm">
    <a href="<?= base_url('stok_opname'); ?>" class="btn btn-sm btn-light border">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Stok Opname
    </a>
    <div class="d-flex gap-2">
        <button type="button" onclick="window.print()" class="btn btn-sm btn-danger fw-semibold px-3">
            <i class="bi bi-printer-fill me-1"></i> Cetak Berita Acara
        </button>
    </div>
</div>

<div class="kertas-surat">
    <!-- Kop Dokumen -->
    <div class="kop-surat">
        <div class="d-flex align-items-center gap-3">
            <div class="bg-danger text-white rounded d-flex align-items-center justify-content-center fw-bold fs-4" style="width: 48px; height: 48px; -webkit-print-color-adjust: exact; print-color-adjust: exact;">
                <i class="bi bi-clipboard-check-fill"></i>
            </div>
            <div>
                <h5 class="fw-bold mb-0">LOGITRACK <span class="text-danger">WAREHOUSE SYSTEM</span></h5>
                <small class="text-secondary">Berita Acara Pemeriksaan Fisik & Penyesuaian Stok Gudang</small>
            </div>
        </div>
        <div class="text-end">
            <div class="badge-dok">Berita Acara</div>
            <div class="small fw-bold mt-1"><?= htmlspecialchars($opname['kode_opname']); ?></div>
        </div>
    </div>

    <!-- Narasi Pembuka -->
    <div class="narasi-ba">
        Pada hari ini tanggal <strong><?= date('d/m/Y', strtotime($opname['tanggal_opname'])); ?></strong>,
        telah dilakukan pemeriksaan stok fisik gudang (<em>Stok Opname</em>) dengan nomor referensi
        <strong><?= htmlspecialchars($opname['kode_opname']); ?></strong> oleh petugas
        <strong><?= htmlspecialchars($opname['nama_petugas'] ?? '-'); ?></strong>, dengan hasil pencocokan sebagai berikut:
    </div>

    <!-- Tabel Hasil Pemeriksaan -->
    <div class="table-responsive">
        <table class="table table-bordered align-middle small mb-3">
            <thead class="table-light">
                <tr>
                    <th style="width: 115px;">Kode SKU</th>
                    <th>Nama Barang</th>
                    <th style="width: 95px;" class="text-center">Lokasi Rak</th>
                    <th style="width: 120px;" class="text-end">Stok Sistem</th>
                    <th style="width: 120px;" class="text-end">Stok Fisik</th>
                    <th style="width: 185px;" class="text-end">Selisih</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="fw-bold text-danger"><?= htmlspecialchars($opname['kode_barang'] ?? '-'); ?></td>
                    <td class="fw-semibold"><?= htmlspecialchars($opname['nama_barang'] ?? '-'); ?></td>
                    <td class="text-center"><?= htmlspecialchars($opname['lokasi_rak'] ?: '-'); ?></td>
                    <td class="text-end"><?= number_format((int)$opname['stok_sistem']) . ' ' . $satuan; ?></td>
                    <td class="text-end fw-semibold"><?= number_format((int)$opname['stok_fisik']) . ' ' . $satuan; ?></td>
                    <td class="text-end <?= $selisih_class; ?>"><?= $selisih_label; ?></td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="p-3 rounded border bg-light small mb-3">
        <div class="fw-bold text-dark mb-1">Keterangan / Alasan Penyesuaian:</div>
        <div class="text-secondary"><?= htmlspecialchars($opname['alasan']); ?></div>
    </div>

    <p class="small text-secondary mb-0">
        Saldo stok pada sistem LogiTrack telah disesuaikan menjadi <strong><?= number_format((int)$opname['stok_fisik']) . ' ' . $satuan; ?></strong> sesuai hasil perhitungan fisik di lapangan. Demikian berita acara ini dibuat untuk dipergunakan sebagaimana mestinya.
    </p>

    <!-- Blok Pengesahan -->
    <div class="ttd-grid">
        <div>
            <div class="fw-semibold">Petugas Pelaksana,</div>
            <div class="text-muted small">Stok Opname</div>
            <div class="ttd-ruang"></div>
            <div class="fw-semibold">( <?= htmlspecialchars($opname['nama_petugas'] ?? '............................'); ?> )</div>
        </div>
        <div>
            <div class="fw-semibold">Pemeriksa / Verifikator,</div>
            <div class="text-muted small">Admin / Inventory</div>
            <div class="ttd-ruang"></div>
            <div class="fw-semibold">( ............................ )</div>
        </div>
        <div>
            <div class="fw-semibold">Menyetujui,</div>
            <div class="text-muted small">Kepala / Manager Gudang</div>
            <div class="ttd-ruang"></div>
            <div class="fw-semibold">( ............................ )</div>
        </div>
    </div>
</div>

</body>
</html>