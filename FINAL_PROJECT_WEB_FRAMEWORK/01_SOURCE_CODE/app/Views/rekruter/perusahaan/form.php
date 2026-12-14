<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="jc-page-header">
            <div>
                <h1 class="jc-page-title">Profil Perusahaan</h1>
                <p class="jc-page-subtitle">Lengkapi identitas perusahaan Anda agar dapat diverifikasi admin dan menayangkan lowongan.</p>
            </div>
            <?php if ($company): ?>
                <?php if (! empty($company['verified_at'])): ?>
                    <span class="badge bg-success px-3 py-2">Perusahaan Terverifikasi</span>
                <?php else: ?>
                    <span class="badge bg-warning px-3 py-2">Menunggu Verifikasi Admin</span>
                <?php endif; ?>
            <?php endif; ?>
        </div>

        <div class="jc-card p-4">
            <form action="<?= site_url('rekruter/perusahaan/simpan') ?>" method="post" enctype="multipart/form-data" novalidate>
                <?= csrf_field() ?>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label fw-semibold">Nama Perusahaan</label>
                        <input type="text" id="name" name="name" class="form-control" value="<?= esc(old('name', $company['name'] ?? '')) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label for="industry" class="form-label fw-semibold">Bidang Industri</label>
                        <input type="text" id="industry" name="industry" class="form-control" value="<?= esc(old('industry', $company['industry'] ?? '')) ?>" placeholder="Contoh: Teknologi Informasi, Keuangan" required>
                    </div>
                    <div class="col-md-4">
                        <label for="size" class="form-label fw-semibold">Ukuran Perusahaan</label>
                        <select id="size" name="size" class="form-select" required>
                            <option value="">-- Pilih Ukuran --</option>
                            <?php $curSize = old('size', $company['size'] ?? ''); ?>
                            <?php foreach ($options['company_size'] as $val => $label): ?>
                                <option value="<?= esc($val) ?>" <?= $curSize === $val ? 'selected' : '' ?>><?= esc($label) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="city" class="form-label fw-semibold">Kota</label>
                        <input type="text" id="city" name="city" class="form-control" value="<?= esc(old('city', $company['city'] ?? '')) ?>" placeholder="Contoh: Surabaya" required>
                    </div>
                    <div class="col-md-4">
                        <label for="district" class="form-label fw-semibold">Kecamatan</label>
                        <input type="text" id="district" name="district" class="form-control" value="<?= esc(old('district', $company['district'] ?? '')) ?>" placeholder="Contoh: Sukolilo" required>
                    </div>

                    <div class="col-12">
                        <label for="logo" class="form-label fw-semibold">Logo Perusahaan (JPG, PNG, WebP — Maks. 2 MB)</label>
                        <?php if (! empty($company['logo_path'])): ?>
                            <div class="mb-2 d-flex align-items-center gap-3">
                                <img src="<?= site_url('media/logos/' . $company['logo_path']) ?>" alt="Logo Perusahaan" class="jc-avatar">
                                <span class="text-muted small">Logo saat ini. Pilih berkas baru untuk menggantinya.</span>
                            </div>
                        <?php endif; ?>
                        <input type="file" id="logo" name="logo" class="form-control" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                    </div>

                    <div class="col-12">
                        <label for="description" class="form-label fw-semibold">Deskripsi Perusahaan</label>
                        <textarea id="description" name="description" rows="4" class="form-control" placeholder="Ceritakan profil singkat, produk/layanan, dan lingkungan kerja perusahaan Anda..." required><?= esc(old('description', $company['description'] ?? '')) ?></textarea>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2 mt-4">
                    <button type="submit" class="btn btn-primary btn-pill px-4">Simpan Profil Perusahaan</button>
                    <a href="<?= site_url('rekruter/lowongan') ?>" class="btn btn-outline-secondary">Kelola Lowongan</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
