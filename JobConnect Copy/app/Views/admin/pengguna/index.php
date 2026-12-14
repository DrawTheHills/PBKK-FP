<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="jc-page-header">
    <div>
        <h1 class="jc-page-title">Kelola Pengguna</h1>
        <p class="jc-page-subtitle">Aktifkan atau nonaktifkan akun pengguna platform JobConnect.</p>
    </div>
    <a href="<?= site_url('admin/dashboard') ?>" class="btn btn-outline-secondary btn-sm">Kembali ke Dashboard</a>
</div>

<div class="jc-card p-3 mb-4">
    <form action="<?= site_url('admin/pengguna') ?>" method="get" class="row g-2 align-items-end">
        <div class="col-md-4">
            <label for="q" class="form-label small fw-semibold">Cari Nama atau Surel</label>
            <input type="text" id="q" name="q" value="<?= esc($keyword) ?>" class="form-control" placeholder="Ketik nama atau surel...">
        </div>
        <div class="col-md-3">
            <label for="role" class="form-label small fw-semibold">Peran</label>
            <select id="role" name="role" class="form-select">
                <option value="">Semua Peran</option>
                <option value="candidate" <?= $roleFilter === 'candidate' ? 'selected' : '' ?>>Pelamar</option>
                <option value="recruiter" <?= $roleFilter === 'recruiter' ? 'selected' : '' ?>>Rekruter</option>
                <option value="admin" <?= $roleFilter === 'admin' ? 'selected' : '' ?>>Admin</option>
            </select>
        </div>
        <div class="col-md-3">
            <label for="status" class="form-label small fw-semibold">Status Akun</label>
            <select id="status" name="status" class="form-select">
                <option value="">Semua Status</option>
                <option value="active" <?= $statusFilter === 'active' ? 'selected' : '' ?>>Aktif</option>
                <option value="inactive" <?= $statusFilter === 'inactive' ? 'selected' : '' ?>>Nonaktif</option>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-primary w-100">Saring</button>
        </div>
    </form>
</div>

<div class="jc-card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Surel</th>
                    <th>Peran</th>
                    <th>Perusahaan</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($users)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada data pengguna yang sesuai filter.</td>
                    </tr>
                <?php else: ?>
                    <?php $currentAdminId = (int) session()->get('user_id'); ?>
                    <?php foreach ($users as $user): ?>
                        <?php
                        $isActive = (int) $user['is_active'] === 1;
                        $roleLabel = match ($user['role']) {
                            'admin'     => 'Admin',
                            'recruiter' => 'Rekruter',
                            default     => 'Pelamar',
                        };
                        $roleBadgeClass = match ($user['role']) {
                            'admin'     => 'jc-badge-offer',
                            'recruiter' => 'bg-primary',
                            default     => 'bg-secondary',
                        };
                        ?>
                        <tr>
                            <td class="text-muted">#<?= esc($user['id']) ?></td>
                            <td class="fw-semibold"><?= esc($user['name']) ?></td>
                            <td class="text-muted"><?= esc($user['email']) ?></td>
                            <td>
                                <span class="badge <?= esc($roleBadgeClass) ?>"><?= esc($roleLabel) ?></span>
                            </td>
                            <td><?= esc($user['company_name'] ?? '-') ?></td>
                            <td>
                                <?php if ($isActive): ?>
                                    <span class="badge bg-success">Aktif</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Nonaktif</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <?php if ((int) $user['id'] === $currentAdminId): ?>
                                    <span class="text-muted small">Akun Anda</span>
                                <?php else: ?>
                                    <form action="<?= site_url('admin/pengguna/' . $user['id'] . '/toggle-status') ?>" method="post" class="d-inline">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm <?= $isActive ? 'btn-outline-danger' : 'btn-outline-success' ?>">
                                            <?= $isActive ? 'Nonaktifkan' : 'Aktifkan' ?>
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
