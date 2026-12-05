<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — LogiTrack Warehouse</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8fafc;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            border-top: 4px solid #dc2626;
        }
        .login-card {
            width: 100%;
            max-width: 400px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            box-shadow: 0 4px 14px rgba(220, 38, 38, 0.08);
        }
        .brand-bar {
            background-color: #dc2626;
            color: #ffffff;
            padding: 1.25rem 1.5rem;
            border-radius: 7px 7px 0 0;
        }
        .brand-subtitle {
            color: rgba(255, 255, 255, 0.85);
            font-size: 0.78rem;
        }
        .form-control:focus {
            border-color: #dc2626;
            box-shadow: 0 0 0 0.2rem rgba(220, 38, 38, 0.15);
        }
        .btn-red {
            background-color: #dc2626;
            color: #ffffff;
            font-weight: 600;
            border: none;
        }
        .btn-red:hover, .btn-red:focus {
            background-color: #b91c1c;
            color: #ffffff;
        }
    </style>
</head>
<body>

<div class="login-card mx-3">
    <div class="brand-bar d-flex align-items-center gap-3">
        <div class="bg-white text-danger rounded d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
            <i class="bi bi-box-seam-fill fs-5"></i>
        </div>
        <div>
            <h5 class="mb-0 fw-bold">LogiTrack</h5>
            <div class="brand-subtitle">Warehouse Management System</div>
        </div>
    </div>

    <div class="p-4 bg-white rounded-bottom">
        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger py-2 px-3 small d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <span><?= $this->session->flashdata('error'); ?></span>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('auth/proses_login'); ?>" method="POST">
            <div class="mb-3">
                <label for="username" class="form-label small fw-semibold text-dark">Username</label>
                <div class="input-group">
                    <span class="input-group-text bg-white text-danger"><i class="bi bi-person"></i></span>
                    <input type="text" class="form-control" id="username" name="username" placeholder="Masukkan username" required autofocus>
                </div>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label small fw-semibold text-dark">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-white text-danger"><i class="bi bi-lock"></i></span>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password" required>
                </div>
            </div>

            <button type="submit" class="btn btn-red w-100 py-2">
                Masuk ke Sistem <i class="bi bi-arrow-right ms-1"></i>
            </button>
        </form>
    </div>
</div>

</body>
</html>