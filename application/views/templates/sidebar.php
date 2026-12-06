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

<main class="lt-main">