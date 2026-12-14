<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="jc-page-header">
    <div>
        <h1 class="jc-page-title">Kelola Kategori Lowongan</h1>
        <p class="jc-page-subtitle">Daftar bidang pekerjaan untuk lowongan dan minat pelamar.</p>
    </div>
    <a href="<?= site_url('admin/kategori/tambah') ?>" class="btn btn-primary btn-pill px-4">+ Tambah Kategori</a>
</div>

<div class="jc-card p-3 mb-4">
    <form action="<?= site_url('admin/kategori') ?>" method="get" class="row g-2 align-items-end">
        <div class="col-md-9">
            <label for="q" class="form-label small fw-semibold">Cari Kategori</label>
            <input type="text" id="q" name="q" value="<?= esc($keyword) ?>" class="form-control" placeholder="Ketik nama kategori...">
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
                    <th>Nama Kategori</th>
                    <th>Slug</th>
                    <th>Jumlah Lowongan</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($categories)): ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Belum ada kategori lowongan.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($categories as $cat): ?>
                        <tr>
                            <td class="text-muted">#<?= esc($cat['id']) ?></td>
                            <td class="fw-semibold"><?= esc($cat['name']) ?></td>
                            <td><code><?= esc($cat['slug']) ?></code></td>
                            <td>
                                <span class="badge bg-secondary"><?= esc($cat['jobs_count']) ?> lowongan</span>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-2">
                                    <a href="<?= site_url('admin/kategori/' . $cat['id'] . '/ubah') ?>" class="btn btn-outline-secondary btn-sm">Ubah</a>
                                    <form action="<?= site_url('admin/kategori/' . $cat['id'] . '/hapus') ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus kategori <?= esc($cat['name'], 'js') ?>?');">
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
