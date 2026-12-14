<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="jc-page-header">
    <div>
        <h1 class="jc-page-title">Verifikasi Perusahaan</h1>
        <p class="jc-page-subtitle">Hanya lowongan dari perusahaan terverifikasi yang dapat masuk ke deck pelamar.</p>
    </div>
</div>

<div class="jc-card p-3 mb-4">
    <form action="<?= site_url('admin/perusahaan') ?>" method="get" class="row g-2 align-items-end">
        <div class="col-md-6">
            <label for="q" class="form-label small fw-semibold">Cari Perusahaan / Industri / Kota</label>
            <input type="text" id="q" name="q" value="<?= esc($keyword) ?>" class="form-control" placeholder="Ketik kata kunci...">
        </div>
        <div class="col-md-4">
            <label for="status" class="form-label small fw-semibold">Status Verifikasi</label>
            <select id="status" name="status" class="form-select">
                <option value="">Semua Status</option>
                <option value="verified" <?= $statusFilter === 'verified' ? 'selected' : '' ?>>Terverifikasi</option>
                <option value="unverified" <?= $statusFilter === 'unverified' ? 'selected' : '' ?>>Belum Terverifikasi</option>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">Saring</button>
        </div>
    </form>
</div>

<div class="jc-card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Perusahaan</th>
                    <th>Industri &amp; Ukuran</th>
                    <th>Lokasi</th>
                    <th>Lowongan</th>
                    <th>Status Verifikasi</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($companies)): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada perusahaan terdaftar.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($companies as $company): ?>
                        <?php $isVerified = ! empty($company['verified_at']); ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <?php if (! empty($company['logo_path'])): ?>
                                        <img src="<?= site_url('media/logos/' . $company['logo_path']) ?>" alt="Logo <?= esc($company['name']) ?>" class="jc-logo-sm flex-shrink-0">
                                    <?php endif; ?>
                                    <div>
                                        <div class="fw-semibold"><?= esc($company['name']) ?></div>
                                        <div class="text-muted small"><?= esc($company['recruiters_count']) ?> rekruter</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div><?= esc($company['industry']) ?></div>
                                <div class="text-muted small"><?= esc(jc_label('company_size', $company['size'])) ?></div>
                            </td>
                            <td class="text-muted"><?= esc($company['district']) ?>, <?= esc($company['city']) ?></td>
                            <td><span class="badge bg-secondary"><?= esc($company['jobs_count']) ?> lowongan</span></td>
                            <td>
                                <?php if ($isVerified): ?>
                                    <span class="badge bg-success">Terverifikasi</span>
                                    <div class="text-muted small mt-1"><?= esc($company['verified_at']) ?></div>
                                <?php else: ?>
                                    <span class="badge bg-warning">Belum Terverifikasi</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <?php if ($isVerified): ?>
                                    <form action="<?= site_url('admin/perusahaan/' . $company['id'] . '/cabut-verifikasi') ?>" method="post" class="d-inline">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Cabut Verifikasi</button>
                                    </form>
                                <?php else: ?>
                                    <form action="<?= site_url('admin/perusahaan/' . $company['id'] . '/verifikasi') ?>" method="post" class="d-inline">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-primary btn-sm">Verifikasi</button>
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
