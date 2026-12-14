<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-7 col-lg-6">
        <div class="jc-card p-4 p-sm-5">
            <h1 class="h4 fw-bold mb-1"><?= $category ? 'Ubah Kategori Lowongan' : 'Tambah Kategori Lowongan' ?></h1>
            <p class="text-muted small mb-4">Slug URL akan dibuat secara otomatis dan unik.</p>

            <form action="<?= esc($action) ?>" method="post" novalidate>
                <?= csrf_field() ?>

                <div class="mb-4">
                    <label for="name" class="form-label fw-semibold">Nama Kategori</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="form-control"
                        value="<?= esc(old('name', $category['name'] ?? '')) ?>"
                        placeholder="Contoh: Pengembangan Perangkat Lunak"
                        required
                    >
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-primary btn-pill px-4">Simpan</button>
                    <a href="<?= site_url('admin/kategori') ?>" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
