<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title . ' — LogiTrack' : 'LogiTrack WMS'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --lt-red: #dc2626;
            --lt-red-dark: #b91c1c;
            --lt-red-soft: #fef2f2;
            --lt-bg: #f8fafc;
            --lt-border: #e2e8f0;
            --sidebar-width: 245px;
        }
        body {
            background-color: var(--lt-bg);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            color: #1e293b;
            overflow-x: hidden;
        }
        /* Top Navbar */
        .lt-topbar {
            height: 60px;
            background: #ffffff;
            border-bottom: 1px solid var(--lt-border);
            position: fixed;
            top: 0;
            right: 0;
            left: 0;
            z-index: 1030;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 1.25rem;
        }
        /* Sidebar Desktop */
        .lt-sidebar {
            width: var(--sidebar-width);
            background: #ffffff;
            border-right: 1px solid var(--lt-border);
            position: fixed;
            top: 60px;
            bottom: 0;
            left: 0;
            z-index: 1020;
            overflow-y: auto;
            padding: 1rem 0.75rem;
        }
        .lt-nav-label {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #94a3b8;
            padding: 0.75rem 0.75rem 0.35rem;
        }
        .lt-nav-link {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            padding: 0.55rem 0.75rem;
            border-radius: 6px;
            color: #475569;
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 500;
            margin-bottom: 2px;
            transition: all 0.15s ease;
        }
        .lt-nav-link:hover {
            background-color: var(--lt-red-soft);
            color: var(--lt-red);
        }
        .lt-nav-link.active {
            background-color: var(--lt-red);
            color: #ffffff;
            font-weight: 600;
        }
        /* Main Content Area */
        .lt-main {
            margin-top: 60px;
            margin-left: var(--sidebar-width);
            padding: 1.5rem;
            min-height: calc(100vh - 60px);
        }
        .lt-card {
            background: #ffffff;
            border: 1px solid var(--lt-border);
            border-radius: 8px;
        }
        .btn-red {
            background-color: var(--lt-red);
            color: #ffffff;
            border: none;
            font-weight: 500;
        }
        .btn-red:hover {
            background-color: var(--lt-red-dark);
            color: #ffffff;
        }
        @media (max-width: 991.98px) {
            .lt-sidebar { display: none; }
            .lt-main { margin-left: 0; padding: 1rem; }
        }
    </style>
</head>
<body>

<header class="lt-topbar">
    <div class="d-flex align-items-center gap-2">
        <button class="btn btn-sm btn-outline-danger d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
            <i class="bi bi-list fs-5"></i>
        </button>
        <a href="<?= base_url('dashboard'); ?>" class="d-flex align-items-center gap-2 text-decoration-none">
            <span class="bg-danger text-white rounded d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                <i class="bi bi-box-seam-fill"></i>
            </span>
            <span class="fw-bold text-dark fs-5">Logi<span class="text-danger">Track</span></span>
        </a>
    </div>

    <div class="d-flex align-items-center gap-3">
        <span class="d-none d-md-inline-block small text-secondary bg-light border px-2 py-1 rounded" id="liveClock">
            <i class="bi bi-clock text-danger me-1"></i> Memuat waktu...
        </span>

        <div class="dropdown">
            <button class="btn btn-sm btn-light border dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown">
                <i class="bi bi-person-circle text-danger"></i>
                <span class="fw-semibold small"><?= $this->session->userdata('nama_lengkap'); ?></span>
                <span class="badge bg-danger text-uppercase" style="font-size: 0.65rem;"><?= $this->session->userdata('role'); ?></span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                <li class="px-3 py-1 small text-muted">Username: <strong><?= $this->session->userdata('username'); ?></strong></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item text-danger small fw-semibold" href="<?= base_url('auth/logout'); ?>" onclick="return confirm('Keluar dari sistem?')">
                        <i class="bi bi-box-arrow-right me-1"></i> Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>
</header>