<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center py-5">
    <div class="col-md-7 col-lg-6">
        <div class="jc-card p-4 p-md-5 text-center">
            <span class="badge bg-danger px-3 py-2 mb-3">403 — Akses Ditolak</span>
            <h1 class="h4 fw-bold mb-2">Anda Tidak Memiliki Izin</h1>
            <p class="text-muted small mb-4">
                <?= esc($message ?? 'Data yang Anda coba akses bukan milik akun atau perusahaan Anda.') ?>
            </p>
            <a href="<?= esc($backUrl ?? site_url('/')) ?>" class="btn btn-primary btn-pill px-4">Kembali ke Halaman Saya</a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
