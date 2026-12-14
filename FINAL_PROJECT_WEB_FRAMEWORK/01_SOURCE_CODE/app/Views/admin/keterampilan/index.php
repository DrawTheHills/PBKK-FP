<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="jc-page-header">
    <div>
        <h1 class="jc-page-title">Kelola Keterampilan</h1>
        <p class="jc-page-subtitle">Daftar keterampilan baku untuk profil pelamar dan syarat lowongan.</p>
    </div>
    <a href="<?= site_url('admin/keterampilan/tambah') ?>" class="btn btn-primary btn-pill px-4">+ Tambah Keterampilan</a>
</div>

<div class="jc-card p-3 mb-4">
    <form action="<?= site_url('admin/keterampilan') ?>" method="get" class="row g-2 align-items-end">
        <div class="col-md-9">
            <label for="q" class="form-label small fw-semibold">Cari Keterampilan</label>
            <input type="text" id="q" name="q" value="<?= esc($keyword) ?>" class="form-control" placeholder="Contoh: PHP, SQL, Figma...">
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-primary w-100">Cari</button>
        </div>
    </form>
</div>

<div class="jc-card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Keterampilan</th>
                    <th>Slug</th>
                    <th>Dipakai Pelamar</th>
                    <th>Dipakai Lowongan</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($skills)): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada data keterampilan.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($skills as $skill): ?>
                        <tr>
                            <td class="text-muted">#<?= esc($skill['id']) ?></td>
                            <td><span class="jc-skill-pill"><?= esc($skill['name']) ?></span></td>
                            <td><code><?= esc($skill['slug']) ?></code></td>
                            <td class="text-muted"><?= esc($skill['candidate_count']) ?> pelamar</td>
                            <td class="text-muted"><?= esc($skill['job_count']) ?> lowongan</td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-2">
                                    <a href="<?= site_url('admin/keterampilan/' . $skill['id'] . '/ubah') ?>" class="btn btn-outline-secondary btn-sm">Ubah</a>
                                    <form action="<?= site_url('admin/keterampilan/' . $skill['id'] . '/hapus') ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus keterampilan <?= esc($skill['name'], 'js') ?>?');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
