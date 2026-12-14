<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="jc-page-header">
            <div>
                <h1 class="jc-page-title"><?= $job ? 'Ubah Lowongan' : 'Buat Lowongan Baru' ?></h1>
                <p class="jc-page-subtitle">Deklarasikan kualifikasi dan 6 dimensi budaya kerja untuk pencocokan skor yang akurat.</p>
            </div>
            <a href="<?= site_url('rekruter/lowongan') ?>" class="btn btn-outline-secondary btn-sm">Kembali ke Daftar</a>
        </div>

        <?php if (empty($company['verified_at'])): ?>
            <div class="alert alert-warning mb-4">
                <strong>Catatan Verifikasi:</strong> Karena perusahaan Anda belum diverifikasi admin, lowongan yang diterbitkan akan otomatis disimpan sebagai <strong>Draf</strong> terlebih dahulu.
            </div>
        <?php endif; ?>

        <div class="jc-card p-4">
            <form action="<?= esc($action) ?>" method="post" novalidate>
                <?= csrf_field() ?>

                <h2 class="h6 fw-bold mb-3">1. Informasi &amp; Kualifikasi Lowongan</h2>
                <div class="row g-3 mb-4">
                    <div class="col-md-8">
                        <label for="title" class="form-label fw-semibold">Judul Lowongan</label>
                        <input type="text" id="title" name="title" class="form-control" value="<?= esc(old('title', $job['title'] ?? '')) ?>" placeholder="Contoh: Backend Developer PHP (CodeIgniter)" required>
                    </div>
                    <div class="col-md-4">
                        <label for="category_id" class="form-label fw-semibold">Kategori</label>
                        <select id="category_id" name="category_id" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php $curCat = (string) old('category_id', $job['category_id'] ?? ''); ?>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= esc($cat['id']) ?>" <?= $curCat === (string) $cat['id'] ? 'selected' : '' ?>><?= esc($cat['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="city" class="form-label fw-semibold">Kota Penempatan</label>
                        <input type="text" id="city" name="city" class="form-control" value="<?= esc(old('city', $job['city'] ?? $company['city'] ?? '')) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label for="district" class="form-label fw-semibold">Kecamatan Penempatan</label>
                        <input type="text" id="district" name="district" class="form-control" value="<?= esc(old('district', $job['district'] ?? $company['district'] ?? '')) ?>" required>
                    </div>
                    <div class="col-md-3">
                        <label for="salary_min" class="form-label fw-semibold">Imbalan Min. (Rp)</label>
                        <input type="number" id="salary_min" name="salary_min" class="form-control" min="0" step="100000" value="<?= esc(old('salary_min', $job['salary_min'] ?? '')) ?>" placeholder="Opsional">
                    </div>
                    <div class="col-md-3">
                        <label for="salary_max" class="form-label fw-semibold">Imbalan Maks. (Rp)</label>
                        <input type="number" id="salary_max" name="salary_max" class="form-control" min="0" step="100000" value="<?= esc(old('salary_max', $job['salary_max'] ?? '')) ?>" placeholder="Opsional">
                    </div>
                    <div class="col-md-3">
                        <label for="min_education" class="form-label fw-semibold">Pendidikan Minimum</label>
                        <select id="min_education" name="min_education" class="form-select" required>
                            <?php $curEdu = old('min_education', $job['min_education'] ?? 's1'); ?>
                            <?php foreach ($options['education'] as $val => $label): ?>
                                <option value="<?= esc($val) ?>" <?= $curEdu === $val ? 'selected' : '' ?>><?= esc($label) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="min_experience_years" class="form-label fw-semibold">Pengalaman Min. (Tahun)</label>
                        <input type="number" id="min_experience_years" name="min_experience_years" class="form-control" min="0" max="50" value="<?= esc(old('min_experience_years', $job['min_experience_years'] ?? '0')) ?>" required>
                    </div>
                    <div class="col-12">
                        <label for="description" class="form-label fw-semibold">Deskripsi &amp; Tanggung Jawab</label>
                        <textarea id="description" name="description" rows="4" class="form-control" required><?= esc(old('description', $job['description'] ?? '')) ?></textarea>
                    </div>
                </div>

                <hr class="my-4">
                <h2 class="h6 fw-bold mb-3">2. Deklarasi Budaya Kerja (6 Dimensi)</h2>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label for="work_hours" class="form-label fw-semibold">Jam Kerja Utama</label>
                        <select id="work_hours" name="work_hours" class="form-select" required>
                            <?php $curHours = old('work_hours', $job['work_hours'] ?? 'siang'); ?>
                            <?php foreach ($options['work_hours'] as $val => $label): ?>
                                <option value="<?= esc($val) ?>" <?= $curHours === $val ? 'selected' : '' ?>><?= esc($label) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="work_mode" class="form-label fw-semibold">Mode Kerja</label>
                        <select id="work_mode" name="work_mode" class="form-select" required>
                            <?php $curMode = old('work_mode', $job['work_mode'] ?? 'hybrid'); ?>
                            <?php foreach ($options['work_mode'] as $val => $label): ?>
                                <option value="<?= esc($val) ?>" <?= $curMode === $val ? 'selected' : '' ?>><?= esc($label) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="work_style" class="form-label fw-semibold">Gaya Kerja Tim</label>
                        <select id="work_style" name="work_style" class="form-select" required>
                            <?php $curStyle = old('work_style', $job['work_style'] ?? 'campuran'); ?>
                            <?php foreach ($options['work_style'] as $val => $label): ?>
                                <option value="<?= esc($val) ?>" <?= $curStyle === $val ? 'selected' : '' ?>><?= esc($label) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="env_pace" class="form-label fw-semibold">Tempo Lingkungan Kerja</label>
                        <select id="env_pace" name="env_pace" class="form-select" required>
                            <?php $curPace = old('env_pace', $job['env_pace'] ?? 'seimbang'); ?>
                            <?php foreach ($options['env_pace'] as $val => $label): ?>
                                <option value="<?= esc($val) ?>" <?= $curPace === $val ? 'selected' : '' ?>><?= esc($label) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="overtime_expectation" class="form-label fw-semibold">Harapan Lembur</label>
                        <select id="overtime_expectation" name="overtime_expectation" class="form-select" required>
                            <?php $curOt = old('overtime_expectation', $job['overtime_expectation'] ?? 'jarang'); ?>
                            <?php foreach ($options['overtime'] as $val => $label): ?>
                                <option value="<?= esc($val) ?>" <?= $curOt === $val ? 'selected' : '' ?>><?= esc($label) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="comm_style" class="form-label fw-semibold">Gaya Komunikasi</label>
                        <select id="comm_style" name="comm_style" class="form-select" required>
                            <?php $curComm = old('comm_style', $job['comm_style'] ?? 'campuran'); ?>
                            <?php foreach ($options['comm_style'] as $val => $label): ?>
                                <option value="<?= esc($val) ?>" <?= $curComm === $val ? 'selected' : '' ?>><?= esc($label) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <hr class="my-4">
                <h2 class="h6 fw-bold mb-2">3. Keterampilan yang Disyaratkan</h2>
                <p class="text-muted small mb-3">Pilih keterampilan yang dibutuhkan (opsional — jika kosong, komponen keterampilan pelamar dianggap cocok penuh).</p>
                <?php
                $oldSkills = old('skill_ids');
                $checkedSkills = is_array($oldSkills)
                    ? array_map('intval', $oldSkills)
                    : $selectedSkills;
                ?>
                <div class="d-flex flex-wrap gap-2 mb-4">
                    <?php if (empty($skills)): ?>
                        <span class="text-muted small">Belum ada daftar keterampilan dari admin.</span>
                    <?php else: ?>
                        <?php foreach ($skills as $skill): ?>
                            <div class="jc-check-chip">
                                <input
                                    type="checkbox"
                                    id="skill_<?= esc($skill['id']) ?>"
                                    name="skill_ids[]"
                                    value="<?= esc($skill['id']) ?>"
                                    <?= in_array((int) $skill['id'], $checkedSkills, true) ? 'checked' : '' ?>
                                >
                                <label for="skill_<?= esc($skill['id']) ?>"><?= esc($skill['name']) ?></label>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <hr class="my-4">
                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label for="status" class="form-label fw-semibold">Status Tayang</label>
                        <select id="status" name="status" class="form-select" required>
                            <?php $curStatus = old('status', $job['status'] ?? 'published'); ?>
                            <option value="draft" <?= $curStatus === 'draft' ? 'selected' : '' ?>>Simpan sebagai Draf</option>
                            <option value="published" <?= $curStatus === 'published' ? 'selected' : '' ?>>Terbitkan (Tayang)</option>
                            <?php if ($job): ?>
                                <option value="archived" <?= $curStatus === 'archived' ? 'selected' : '' ?>>Diarsipkan</option>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="col-md-8 d-flex flex-wrap gap-2 justify-content-md-end">
                        <a href="<?= site_url('rekruter/lowongan') ?>" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary btn-pill px-4">Simpan Lowongan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
