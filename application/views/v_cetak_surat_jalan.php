<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Surat Jalan — LogiTrack'); ?></title>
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
            letter-spacing: 0.06em;
            padding: 5px 12px;
            border-radius: 4px;
            text-transform: uppercase;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 20px;
            font-size: 0.86rem;
        }
        .info-box {
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 12px 14px;
            background: #f8fafc;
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
            .info-box {
                background: #ffffff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>

<div class="toolbar-dok no-print d-flex flex-wrap justify-content-between align-items-center gap-2 shadow-sm">
    <a href="<?= base_url('barang_keluar'); ?>" class="btn btn-sm btn-light border">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Barang Keluar
    </a>
    <div class="d-flex gap-2">
        <button type="button" onclick="window.print()" class="btn btn-sm btn-danger fw-semibold px-3">
            <i class="bi bi-printer-fill me-1"></i> Cetak Surat Jalan
        </button>
    </div>
</div>

<div class="kertas-surat">
    <!-- Kop Dokumen -->
    <div class="kop-surat">
        <div class="d-flex align-items-center gap-3">
            <div class="bg-danger text-white rounded d-flex align-items-center justify-content-center fw-bold fs-4" style="width: 48px; height: 48px; -webkit-print-color-adjust: exact; print-color-adjust: exact;">
                <i class="bi bi-box-seam-fill"></i>
            </div>
            <div>
                <h5 class="fw-bold mb-0">LOGITRACK <span class="text-danger">WAREHOUSE SYSTEM</span></h5>
                <small class="text-secondary">Dokumen Pengeluaran & Serah Terima Barang Gudang</small>
            </div>
        </div>
        <div class="text-end">
            <div class="badge-dok">Surat Jalan</div>
            <div class="small fw-bold mt-1"><?= htmlspecialchars($trx['kode_transaksi']); ?></div>
        </div>
    </div>

    <!-- Informasi Pengiriman -->
    <div class="info-grid">
        <div class="info-box">
            <div class="text-uppercase text-muted fw-bold mb-1" style="font-size: 0.72rem;">Informasi Transaksi</div>
            <div><strong>No. Surat Jalan:</strong> <?= htmlspecialchars($trx['kode_transaksi']); ?></div>
            <div><strong>Tanggal Keluar:</strong> <?= date('d/m/Y', strtotime($trx['tanggal_keluar'])); ?></div>
            <div><strong>Petugas Gudang:</strong> <?= htmlspecialchars($trx['nama_petugas'] ?? '-'); ?></div>
        </div>
        <div class="info-box">
            <div class="text-uppercase text-muted fw-bold mb-1" style="font-size: 0.72rem;">Tujuan / Penerima</div>
            <div><strong>Tujuan / Penerima:</strong> <?= htmlspecialchars($trx['tujuan']); ?></div>
            <div><strong>Lokasi Rak Asal:</strong> <?= htmlspecialchars($trx['lokasi_rak'] ?: '-'); ?></div>
            <div><strong>Keterangan:</strong> <?= htmlspecialchars($trx['keterangan'] ?: '-'); ?></div>
        </div>
    </div>

    <!-- Rincian Barang -->
    <div class="table-responsive">
        <table class="table table-bordered align-middle small mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 50px;" class="text-center">No</th>
                    <th style="width: 120px;">Kode SKU</th>
                    <th>Nama Barang</th>
                    <th style="width: 100px;" class="text-center">Rak</th>
                    <th style="width: 130px;" class="text-end">Jumlah Keluar</th>
                    <th style="width: 95px;" class="text-center">Satuan</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="text-center">1</td>
                    <td class="fw-bold text-danger"><?= htmlspecialchars($trx['kode_barang'] ?? '-'); ?></td>
                    <td class="fw-semibold"><?= htmlspecialchars($trx['nama_barang'] ?? '-'); ?></td>
                    <td class="text-center"><?= htmlspecialchars($trx['lokasi_rak'] ?: '-'); ?></td>
                    <td class="text-end fw-bold"><?= number_format((int)$trx['jumlah']); ?></td>
                    <td class="text-center"><?= htmlspecialchars($trx['satuan'] ?? 'Unit'); ?></td>
                </tr>
            </tbody>
        </table>
    </div>

    <p class="small text-secondary mt-3 mb-0">
        Barang tersebut di atas telah diperiksa dan diserahkan dalam kondisi baik sesuai rincian jumlah pada surat jalan ini.
    </p>

    <!-- Blok Pengesahan -->
    <div class="ttd-grid">
        <div>
            <div class="fw-semibold">Diserahkan Oleh,</div>
            <div class="text-muted small">Petugas Gudang</div>
            <div class="ttd-ruang"></div>
            <div class="fw-semibold">( <?= htmlspecialchars($trx['nama_petugas'] ?? '............................'); ?> )</div>
        </div>
        <div>
            <div class="fw-semibold">Diterima Oleh,</div>
            <div class="text-muted small">Penerima / Tujuan</div>
            <div class="ttd-ruang"></div>
            <div class="fw-semibold">( <?= htmlspecialchars($trx['tujuan'] ?: '............................'); ?> )</div>
        </div>
        <div>
            <div class="fw-semibold">Mengetahui,</div>
            <div class="text-muted small">Kepala / Manager Gudang</div>
            <div class="ttd-ruang"></div>
            <div class="fw-semibold">( ............................ )</div>
        </div>
    </div>
</div>

</body>
</html>