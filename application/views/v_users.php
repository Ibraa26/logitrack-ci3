<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-0">Kelola Pengguna Sistem</h4>
        <small class="text-secondary">Manajemen akun petugas gudang, supervisor, dan hak akses role</small>
    </div>
    <button type="button" class="btn btn-sm btn-red px-3" data-bs-toggle="modal" data-bs-target="#modalTambahUser">
        <i class="bi bi-person-plus-fill me-1"></i> Tambah Pengguna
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

<div class="lt-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th style="width: 55px;">No</th>
                    <th>Nama Lengkap</th>
                    <th>Username</th>
                    <th style="width: 130px;">Role Akses</th>
                    <th style="width: 150px;">Terdaftar Sejak</th>
                    <th class="text-end" style="width: 130px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($users)): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada data pengguna.</td>
                    </tr>
                <?php else: ?>
                    <?php
                        $no = 1;
                        $current_id = (int)$this->session->userdata('id_user');
                        foreach ($users as $u):
                            $is_self = ((int)$u['id_user'] === $current_id);
                            if ($u['role'] === 'admin') {
                                $role_badge = 'bg-danger';
                            } elseif ($u['role'] === 'manager') {
                                $role_badge = 'bg-dark';
                            } else {
                                $role_badge = 'bg-secondary';
                            }
                    ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td class="fw-semibold">
                                <?= htmlspecialchars($u['nama_lengkap']); ?>
                                <?php if ($is_self): ?>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle ms-1">Akun Anda</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-secondary"><?= htmlspecialchars($u['username']); ?></td>
                            <td>
                                <span class="badge <?= $role_badge; ?> text-uppercase"><?= htmlspecialchars($u['role']); ?></span>
                            </td>
                            <td class="text-muted"><?= date('d/m/Y', strtotime($u['created_at'])); ?></td>
                            <td class="text-end">
                                <button type="button" class="btn btn-sm btn-outline-secondary"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEditUser<?= $u['id_user']; ?>">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <?php if (!$is_self): ?>
                                    <a href="<?= base_url('users/hapus/' . $u['id_user']); ?>"
                                       class="btn btn-sm btn-outline-danger"
                                       onclick="return confirm('Hapus akun pengguna <?= htmlspecialchars($u['nama_lengkap']); ?>?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                <?php else: ?>
                                    <button type="button" class="btn btn-sm btn-outline-secondary" disabled title="Akun aktif tidak dapat dihapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Edit Pengguna (Diletakkan di luar tabel agar layout Bootstrap utuh) -->
<?php if (!empty($users)): ?>
    <?php
        $current_id = (int)$this->session->userdata('id_user');
        foreach ($users as $u):
            $is_self = ((int)$u['id_user'] === $current_id);
    ?>
        <div class="modal fade" id="modalEditUser<?= $u['id_user']; ?>" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <form action="<?= base_url('users/edit'); ?>" method="POST" class="modal-content">
                    <div class="modal-header bg-danger text-white py-2">
                        <h6 class="modal-title fw-bold"><i class="bi bi-pencil-square me-1"></i> Edit Pengguna</h6>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="id_user" value="<?= $u['id_user']; ?>">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" class="form-control" value="<?= htmlspecialchars($u['nama_lengkap']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Username</label>
                            <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($u['username']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Role Hak Akses</label>
                            <select name="role" class="form-select" <?= $is_self ? 'disabled' : ''; ?>>
                                <option value="admin" <?= $u['role'] === 'admin' ? 'selected' : ''; ?>>Admin (Kontrol Penuh)</option>
                                <option value="manager" <?= $u['role'] === 'manager' ? 'selected' : ''; ?>>Manager (Master Data & Laporan)</option>
                                <option value="staff" <?= $u['role'] === 'staff' ? 'selected' : ''; ?>>Staff (Operasional Masuk/Keluar)</option>
                            </select>
                            <?php if ($is_self): ?>
                                <input type="hidden" name="role" value="admin">
                            <?php endif; ?>
                        </div>
                        <div>
                            <label class="form-label small fw-semibold">Password Baru <span class="text-muted fw-normal">(Kosongkan jika tidak diganti)</span></label>
                            <input type="password" name="password" class="form-control" placeholder="Isi password baru untuk reset">
                        </div>
                    </div>
                    <div class="modal-footer py-2">
                        <button type="button" class="btn btn-sm btn-light border" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-sm btn-red">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<!-- Modal Tambah Pengguna -->
<div class="modal fade" id="modalTambahUser" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form action="<?= base_url('users/tambah'); ?>" method="POST" class="modal-content">
            <div class="modal-header bg-danger text-white py-2">
                <h6 class="modal-title fw-bold"><i class="bi bi-person-plus-fill me-1"></i> Tambah Pengguna Baru</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" class="form-control" placeholder="Contoh: Budi Santoso" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Contoh: budi.gudang" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Role Hak Akses</label>
                    <select name="role" class="form-select" required>
                        <option value="staff">Staff (Operasional Masuk/Keluar)</option>
                        <option value="manager">Manager (Master Data & Laporan)</option>
                        <option value="admin">Admin (Kontrol Penuh)</option>
                    </select>
                </div>
                <div>
                    <label class="form-label small fw-semibold">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                </div>
            </div>
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-sm btn-light border" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm btn-red">Simpan Pengguna</button>
            </div>
        </form>
    </div>
</div>