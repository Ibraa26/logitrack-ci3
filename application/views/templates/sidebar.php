<!-- Sidebar Desktop -->
<aside class="lt-sidebar" id="ltSidebar">
    <div class="lt-nav-label">Ringkasan</div>
    <a href="<?= base_url('dashboard'); ?>" class="lt-nav-link <?= ($active_menu ?? '') === 'dashboard' ? 'active' : ''; ?>">
        <i class="bi bi-speedometer2"></i> Dashboard Gudang
    </a>

    <div class="lt-nav-label">Master Data</div>
    <a href="<?= base_url('barang'); ?>" class="lt-nav-link <?= ($active_menu ?? '') === 'barang' ? 'active' : ''; ?>">
        <i class="bi bi-box-seam"></i> Data Barang
    </a>
    <?php if (in_array($this->session->userdata('role'), ['admin', 'manager'])): ?>
        <a href="<?= base_url('kategori'); ?>" class="lt-nav-link <?= ($active_menu ?? '') === 'kategori' ? 'active' : ''; ?>">
            <i class="bi bi-tags"></i> Kategori Barang
        </a>
        <a href="<?= base_url('supplier'); ?>" class="lt-nav-link <?= ($active_menu ?? '') === 'supplier' ? 'active' : ''; ?>">
            <i class="bi bi-truck"></i> Data Supplier
        </a>
    <?php endif; ?>

    <div class="lt-nav-label">Transaksi Logistik</div>
    <a href="<?= base_url('barang_masuk'); ?>" class="lt-nav-link <?= ($active_menu ?? '') === 'barang_masuk' ? 'active' : ''; ?>">
        <i class="bi bi-box-arrow-in-down"></i> Barang Masuk
    </a>
    <a href="<?= base_url('barang_keluar'); ?>" class="lt-nav-link <?= ($active_menu ?? '') === 'barang_keluar' ? 'active' : ''; ?>">
        <i class="bi bi-box-arrow-up"></i> Barang Keluar
    </a>
    <?php if (in_array($this->session->userdata('role'), ['admin', 'manager'])): ?>
        <a href="<?= base_url('stok_opname'); ?>" class="lt-nav-link <?= ($active_menu ?? '') === 'stok_opname' ? 'active' : ''; ?>">
            <i class="bi bi-clipboard-check"></i> Stok Opname
        </a>
    <?php endif; ?>

    <?php if (in_array($this->session->userdata('role'), ['admin', 'manager'])): ?>
        <div class="lt-nav-label">Laporan & Sistem</div>
        <a href="<?= base_url('laporan'); ?>" class="lt-nav-link <?= ($active_menu ?? '') === 'laporan' ? 'active' : ''; ?>">
            <i class="bi bi-file-earmark-bar-graph"></i> Laporan Stok
        </a>
        <?php if ($this->session->userdata('role') === 'admin'): ?>
            <a href="<?= base_url('users'); ?>" class="lt-nav-link <?= ($active_menu ?? '') === 'users' ? 'active' : ''; ?>">
                <i class="bi bi-people"></i> Kelola Pengguna
            </a>
        <?php endif; ?>
    <?php endif; ?>
</aside>

<!-- Sidebar Mobile (Android / Tablet Offcanvas) -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="mobileSidebar" style="width: 265px;">
    <div class="offcanvas-header border-bottom py-2">
        <div class="d-flex align-items-center gap-2">
            <span class="bg-danger text-white rounded d-flex align-items-center justify-content-center" style="width: 30px; height: 30px;">
                <i class="bi bi-box-seam-fill"></i>
            </span>
            <span class="fw-bold text-dark fs-5">Logi<span class="text-danger">Track</span></span>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body p-2">
        <div class="lt-nav-label">Ringkasan</div>
        <a href="<?= base_url('dashboard'); ?>" class="lt-nav-link <?= ($active_menu ?? '') === 'dashboard' ? 'active' : ''; ?>">
            <i class="bi bi-speedometer2"></i> Dashboard Gudang
        </a>

        <div class="lt-nav-label">Master Data</div>
        <a href="<?= base_url('barang'); ?>" class="lt-nav-link <?= ($active_menu ?? '') === 'barang' ? 'active' : ''; ?>">
            <i class="bi bi-box-seam"></i> Data Barang
        </a>
        <?php if (in_array($this->session->userdata('role'), ['admin', 'manager'])): ?>
            <a href="<?= base_url('kategori'); ?>" class="lt-nav-link <?= ($active_menu ?? '') === 'kategori' ? 'active' : ''; ?>">
                <i class="bi bi-tags"></i> Kategori Barang
            </a>
            <a href="<?= base_url('supplier'); ?>" class="lt-nav-link <?= ($active_menu ?? '') === 'supplier' ? 'active' : ''; ?>">
                <i class="bi bi-truck"></i> Data Supplier
            </a>
        <?php endif; ?>

        <div class="lt-nav-label">Transaksi Logistik</div>
        <a href="<?= base_url('barang_masuk'); ?>" class="lt-nav-link <?= ($active_menu ?? '') === 'barang_masuk' ? 'active' : ''; ?>">
            <i class="bi bi-box-arrow-in-down"></i> Barang Masuk
        </a>
        <a href="<?= base_url('barang_keluar'); ?>" class="lt-nav-link <?= ($active_menu ?? '') === 'barang_keluar' ? 'active' : ''; ?>">
            <i class="bi bi-box-arrow-up"></i> Barang Keluar
        </a>
        <?php if (in_array($this->session->userdata('role'), ['admin', 'manager'])): ?>
            <a href="<?= base_url('stok_opname'); ?>" class="lt-nav-link <?= ($active_menu ?? '') === 'stok_opname' ? 'active' : ''; ?>">
                <i class="bi bi-clipboard-check"></i> Stok Opname
            </a>
        <?php endif; ?>

        <?php if (in_array($this->session->userdata('role'), ['admin', 'manager'])): ?>
            <div class="lt-nav-label">Laporan & Sistem</div>
            <a href="<?= base_url('laporan'); ?>" class="lt-nav-link <?= ($active_menu ?? '') === 'laporan' ? 'active' : ''; ?>">
                <i class="bi bi-file-earmark-bar-graph"></i> Laporan Stok
            </a>
            <?php if ($this->session->userdata('role') === 'admin'): ?>
                <a href="<?= base_url('users'); ?>" class="lt-nav-link <?= ($active_menu ?? '') === 'users' ? 'active' : ''; ?>">
                    <i class="bi bi-people"></i> Kelola Pengguna
                </a>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<main class="lt-main">