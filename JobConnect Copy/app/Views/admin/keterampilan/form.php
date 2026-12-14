<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-7 col-lg-6">
        <div class="jc-card p-4 p-sm-5">
            <h1 class="h4 fw-bold mb-1"><?= $skill ? 'Ubah Keterampilan' : 'Tambah Keterampilan' ?></h1>
            <p class="text-muted small mb-4">Keterampilan ini akan muncul pada pilihan pelamar dan syarat lowongan.</p>

            <form action="<?= esc($action) ?>" method="post" novalidate>
                <?= csrf_field() ?>

                <div class="mb-4">
                    <label for="name" class="form-label fw-semibold">Nama Keterampilan</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="form-control"
                        value="<?= esc(old('name', $skill['name'] ?? '')) ?>"
                        placeholder="Contoh: CodeIgniter 4, MySQL, Desain UI"
                        required
                    >
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-primary btn-pill px-4">Simpan</button>
                    <a href="<?= site_url('admin/keterampilan') ?>" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
