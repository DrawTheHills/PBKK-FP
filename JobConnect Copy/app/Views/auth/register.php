<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center py-2">
    <div class="col-md-8 col-lg-6">
        <div class="jc-card p-4 p-sm-5">
            <div class="mb-4">
                <span class="badge bg-secondary mb-2">Registrasi</span>
                <h1 class="h4 fw-bold mb-1">Buat Akun JobConnect</h1>
                <p class="text-muted small mb-0">Pilih peran Anda sebagai Pelamar atau Rekruter untuk memulai.</p>
            </div>

            <form action="<?= site_url('daftar') ?>" method="post" novalidate>
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
                    <input
                        type="text"
                        class="form-control"
                        id="name"
                        name="name"
                        value="<?= esc(old('name')) ?>"
                        placeholder="Masukkan nama lengkap Anda"
                        required
                        autocomplete="name"
                    >
                </div>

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

                <div class="mb-3">
                    <label for="role" class="form-label fw-semibold">Daftar Sebagai</label>
                    <select class="form-select" id="role" name="role" required>
                        <option value="candidate" <?= old('role', 'candidate') === 'candidate' ? 'selected' : '' ?>>
                            Pelamar — Mencari lowongan sesuai kebiasaan kerja
                        </option>
                        <option value="recruiter" <?= old('role') === 'recruiter' ? 'selected' : '' ?>>
                            Rekruter / HRD — Membuka lowongan dan menyaring kandidat
                        </option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold">Kata Sandi</label>
                    <input
                        type="password"
                        class="form-control"
                        id="password"
                        name="password"
                        placeholder="Minimal 8 karakter"
                        required
                        autocomplete="new-password"
                    >
                </div>

                <div class="mb-4">
                    <label for="password_confirm" class="form-label fw-semibold">Konfirmasi Kata Sandi</label>
                    <input
                        type="password"
                        class="form-control"
                        id="password_confirm"
                        name="password_confirm"
                        placeholder="Ulangi kata sandi"
                        required
                        autocomplete="new-password"
                    >
                </div>

                <button type="submit" class="btn btn-primary btn-pill w-100">Daftar Akun</button>
            </form>

            <hr class="my-4">
            <p class="text-center text-muted small mb-0">
                Sudah punya akun? <a href="<?= site_url('masuk') ?>" class="fw-semibold">Masuk di sini</a>
            </p>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
