<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? htmlspecialchars($title) : 'Cetak Label — LogiTrack'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <style>
        body {
            background-color: #f8fafc;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            color: #1e293b;
            margin: 0;
        }
        .toolbar-cetak {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 0.85rem 1.25rem;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .label-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(310px, 1fr));
            gap: 14px;
            padding: 1.25rem;
            max-width: 1160px;
            margin: 0 auto;
        }
        .sku-label {
            background: #ffffff;
            border: 1.5px solid #1e293b;
            border-radius: 6px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            break-inside: avoid;
            page-break-inside: avoid;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .sku-label-header {
            background-color: #dc2626;
            color: #ffffff;
            padding: 6px 10px;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.03em;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 10px;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .sku-brand {
            white-space: nowrap;
            flex-shrink: 0;
        }
        .sku-kat {
            text-align: right;
            line-height: 1.25;
            font-weight: 600;
            word-break: break-word;
        }
        .sku-label-body {
            padding: 10px 12px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .sku-qr-box {
            width: 82px;
            height: 82px;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            padding: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            background: #ffffff;
        }
        .sku-qr-box img,
        .sku-qr-box canvas {
            width: 100% !important;
            height: 100% !important;
            display: block;
        }
        .sku-info {
            min-width: 0;
            flex: 1;
        }
        .sku-code {
            font-size: 1rem;
            font-weight: 800;
            color: #dc2626;
            line-height: 1.15;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .sku-name {
            font-size: 0.85rem;
            font-weight: 700;
            color: #0f172a;
            margin-top: 3px;
            line-height: 1.25;
            word-break: break-word;
        }
        .sku-meta {
            font-size: 0.74rem;
            color: #475569;
            margin-top: 4px;
        }
        .sku-rak {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
            font-weight: 700;
            font-size: 0.74rem;
            padding: 2px 7px;
            border-radius: 4px;
            margin-top: 5px;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        @page {
            size: A4 portrait;
            margin: 10mm;
        }
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background: #ffffff !important;
            }
            .label-grid {
                padding: 0;
                max-width: 100%;
                grid-template-columns: repeat(2, 1fr);
                gap: 10px;
            }
        }
    </style>
</head>
<body>

<div class="toolbar-cetak no-print d-flex flex-wrap justify-content-between align-items-center gap-2 shadow-sm">
    <div class="d-flex align-items-center gap-2">
        <a href="<?= base_url('barang'); ?>" class="btn btn-sm btn-light border">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Data Barang
        </a>
        <span class="fw-bold small text-dark ms-1">
            <i class="bi bi-qr-code text-danger me-1"></i> <?= htmlspecialchars($title ?? 'Cetak Label SKU'); ?>
        </span>
    </div>

    <div class="d-flex align-items-center gap-2">
        <label for="jumlahSalinan" class="small fw-semibold mb-0">Salinan / Label:</label>
        <input type="number" id="jumlahSalinan" class="form-control form-control-sm" value="1" min="1" max="50" style="width: 72px;">
        <button type="button" onclick="renderLabels()" class="btn btn-sm btn-dark">
            <i class="bi bi-arrow-repeat me-1"></i> Terapkan
        </button>
        <button type="button" onclick="window.print()" class="btn btn-sm btn-danger fw-semibold px-3">
            <i class="bi bi-printer-fill me-1"></i> Cetak Label
        </button>
    </div>
</div>

<div class="label-grid" id="labelGrid"></div>

<script>
    const masterItems = <?= json_encode(array_map(function ($item) {
        return [
            'kode_barang'   => $item['kode_barang'],
            'nama_barang'   => $item['nama_barang'],
            'nama_kategori' => $item['nama_kategori'] ?: '-',
            'satuan'        => $item['satuan'] ?? '',
            'lokasi_rak'    => $item['lokasi_rak'] ?: '-'
        ];
    }, $items)); ?>;

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function renderLabels() {
        const grid = document.getElementById('labelGrid');
        const copiesInput = document.getElementById('jumlahSalinan');
        let copies = parseInt(copiesInput.value, 10);
        if (isNaN(copies) || copies < 1) copies = 1;
        if (copies > 50) copies = 50;
        copiesInput.value = copies;

        grid.innerHTML = '';
        let idx = 0;

        masterItems.forEach((item) => {
            for (let c = 0; c < copies; c++) {
                idx++;
                const qrId = 'qr-code-' + idx;

                const card = document.createElement('div');
                card.className = 'sku-label';
                card.innerHTML = `
                    <div class="sku-label-header">
                        <span class="sku-brand">LOGITRACK WMS</span>
                        <span class="sku-kat">${escapeHtml(item.nama_kategori)}</span>
                    </div>
                    <div class="sku-label-body">
                        <div class="sku-qr-box" id="${qrId}"></div>
                        <div class="sku-info">
                            <div class="sku-code">${escapeHtml(item.kode_barang)}</div>
                            <div class="sku-name">${escapeHtml(item.nama_barang)}</div>
                            <div class="sku-meta">Satuan: ${escapeHtml(item.satuan || '-')}</div>
                            <div class="sku-rak"><i class="bi bi-geo-alt-fill"></i> RAK: ${escapeHtml(item.lokasi_rak)}</div>
                        </div>
                    </div>
                `;
                grid.appendChild(card);

                new QRCode(document.getElementById(qrId), {
                    text: item.kode_barang,
                    width: 76,
                    height: 76,
                    correctLevel: QRCode.CorrectLevel.M
                });
            }
        });
    }

    document.addEventListener('DOMContentLoaded', renderLabels);
</script>

</body>
</html>