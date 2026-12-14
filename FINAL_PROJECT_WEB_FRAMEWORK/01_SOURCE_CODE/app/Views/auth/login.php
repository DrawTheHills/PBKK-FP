<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center py-3">
    <div class="col-md-7 col-lg-5">
        <div class="jc-card p-4 p-sm-5">
            <div class="mb-4">
                <span class="badge bg-secondary mb-2">Masuk Akun</span>
                <h1 class="h4 fw-bold mb-1">Masuk ke JobConnect</h1>
                <p class="text-muted small mb-0">Gunakan alamat surel dan kata sandi akun Anda.</p>
            </div>

            <form action="<?= site_url('masuk') ?>" method="post" novalidate>
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Alamat Surel</label>
                    <input
                        type="email"
                        class="form-control"
                        id="email"
                        name="email"
                        value="<?= esc(old('email')) ?>"
                        placeholder="nama@contoh.com"
                        required
                        autocomplete="email"
                    >
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label fw-semibold">Kata Sandi</label>
                    <input
                        type="password"
                        class="form-control"
                        id="password"
                        name="password"
                        required
                        autocomplete="current-password"
                    >
                </div>

                <button type="submit" class="btn btn-primary btn-pill w-100">Masuk</button>
            </form>

            <hr class="my-4">
            <p class="text-center text-muted small mb-0">
                Belum memiliki akun? <a href="<?= site_url('daftar') ?>" class="fw-semibold">Daftar sekarang</a>
            </p>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
