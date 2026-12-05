<?php
$role   = $this->session->userdata('role');
$active = isset($active_menu) ? $active_menu : '';
?>

<!-- Sidebar Desktop -->
<aside class="lt-sidebar">
    <div class="lt-nav-label">Ringkasan</div>
    <a href="<?= base_url('dashboard'); ?>" class="lt-nav-link <?= $active == 'dashboard' ? 'active' : ''; ?>">
        <i class="bi bi-grid-1x2-fill"></i> Dashboard Gudang
    </a>

    <div class="lt-nav-label">Master Data</div>
    <a href="<?= base_url('barang'); ?>" class="lt-nav-link <?= $active == 'barang' ? 'active' : ''; ?>">
        <i class="bi bi-box-seam"></i> Data Barang
    </a>
    <?php if (in_array($role, ['admin', 'manager'])): ?>
        <a href="<?= base_url('kategori'); ?>" class="lt-nav-link <?= $active == 'kategori' ? 'active' : ''; ?>">
            <i class="bi bi-tags"></i> Kategori Barang
        </a>
        <a href="<?= base_url('supplier'); ?>" class="lt-nav-link <?= $active == 'supplier' ? 'active' : ''; ?>">
            <i class="bi bi-truck"></i> Data Supplier
        </a>
    <?php endif; ?>

    <div class="lt-nav-label">Transaksi Logistik</div>
    <a href="<?= base_url('barang_masuk'); ?>" class="lt-nav-link <?= $active == 'barang_masuk' ? 'active' : ''; ?>">
        <i class="bi bi-box-arrow-in-down"></i> Barang Masuk
    </a>
    <a href="<?= base_url('barang_keluar'); ?>" class="lt-nav-link <?= $active == 'barang_keluar' ? 'active' : ''; ?>">
        <i class="bi bi-box-arrow-up"></i> Barang Keluar
    </a>

    <?php if (in_array($role, ['admin', 'manager'])): ?>
        <div class="lt-nav-label">Laporan & Sistem</div>
        <a href="<?= base_url('laporan'); ?>" class="lt-nav-link <?= $active == 'laporan' ? 'active' : ''; ?>">
            <i class="bi bi-file-earmark-bar-graph"></i> Laporan Stok
        </a>
    <?php endif; ?>

    <?php if ($role == 'admin'): ?>
        <a href="<?= base_url('users'); ?>" class="lt-nav-link <?= $active == 'users' ? 'active' : ''; ?>">
            <i class="bi bi-people"></i> Kelola Pengguna
        </a>
    <?php endif; ?>
</aside>

<!-- Sidebar Mobile (Offcanvas) -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="mobileSidebar" style="width: 250px;">
    <div class="offcanvas-header bg-danger text-white">
        <h6 class="offcanvas-title fw-bold"><i class="bi bi-box-seam-fill me-2"></i>LogiTrack Menu</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body p-2">
        <a href="<?= base_url('dashboard'); ?>" class="lt-nav-link <?= $active == 'dashboard' ? 'active' : ''; ?>">
            <i class="bi bi-grid-1x2-fill"></i> Dashboard Gudang
        </a>
        <a href="<?= base_url('barang'); ?>" class="lt-nav-link <?= $active == 'barang' ? 'active' : ''; ?>">
            <i class="bi bi-box-seam"></i> Data Barang
        </a>
        <?php if (in_array($role, ['admin', 'manager'])): ?>
            <a href="<?= base_url('kategori'); ?>" class="lt-nav-link <?= $active == 'kategori' ? 'active' : ''; ?>">
                <i class="bi bi-tags"></i> Kategori Barang
            </a>
            <a href="<?= base_url('supplier'); ?>" class="lt-nav-link <?= $active == 'supplier' ? 'active' : ''; ?>">
                <i class="bi bi-truck"></i> Data Supplier
            </a>
        <?php endif; ?>
        <a href="<?= base_url('barang_masuk'); ?>" class="lt-nav-link <?= $active == 'barang_masuk' ? 'active' : ''; ?>">
            <i class="bi bi-box-arrow-in-down"></i> Barang Masuk
        </a>
        <a href="<?= base_url('barang_keluar'); ?>" class="lt-nav-link <?= $active == 'barang_keluar' ? 'active' : ''; ?>">
            <i class="bi bi-box-arrow-up"></i> Barang Keluar
        </a>
        <?php if (in_array($role, ['admin', 'manager'])): ?>
            <a href="<?= base_url('laporan'); ?>" class="lt-nav-link <?= $active == 'laporan' ? 'active' : ''; ?>">
                <i class="bi bi-file-earmark-bar-graph"></i> Laporan Stok
            </a>
        <?php endif; ?>
        <?php if ($role == 'admin'): ?>
            <a href="<?= base_url('users'); ?>" class="lt-nav-link <?= $active == 'users' ? 'active' : ''; ?>">
                <i class="bi bi-people"></i> Kelola Pengguna
            </a>
        <?php endif; ?>
    </div>
</div>

<main class="lt-main">