<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<?php
$isComplete     = (int) ($profile['is_complete'] ?? 0) === 1;
$hasSkills      = ! empty($selectedSkills);
$hasInterests   = ! empty($selectedInterests);
$completedSteps = ($biodataReady ? 1 : 0) + ($hasSkills || $hasInterests ? 1 : 0) + ($kuesionerReady ? 1 : 0) + ($isComplete ? 1 : 0);
$progressPct    = (int) round(($completedSteps / 4) * 100);

$profileSteps = [
    [
        'title'  => 'Biodata & Latar Belakang',
        'desc'   => 'Judul profil, domisili, pendidikan, pengalaman, dan ringkasan diri',
        'done'   => $biodataReady,
        'active' => ! $biodataReady,
    ],
    [
        'title'  => 'Keterampilan & Kategori Minat',
        'desc'   => 'Membantu menghitung 40% skor kualifikasi dan menyaring deck',
        'done'   => $hasSkills || $hasInterests,
        'active' => $biodataReady && ! ($hasSkills || $hasInterests),
    ],
    [
        'title'  => 'Kuesioner Kebiasaan Kerja (7 Dimensi)',
        'desc'   => 'Menentukan 60% skor kecocokan lingkungan & ritme kerja Anda',
        'done'   => $kuesionerReady,
        'active' => $biodataReady && ! $kuesionerReady,
    ],
    [
        'title'  => 'Deck Lowongan Terbuka',
        'desc'   => 'Profil lengkap dan siap menjelajahi lowongan yang cocok',
        'done'   => $isComplete,
        'active' => false,
    ],
];
?>

<div class="jc-page-header">
    <div>
        <h1 class="jc-page-title">Profil &amp; Kebiasaan Kerja Pelamar</h1>
        <p class="jc-page-subtitle">Lengkapi biodata dan 7 dimensi kebiasaan kerja sekali saja — dapat Anda ubah kapan pun.</p>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
        <?php if ($isComplete): ?>
            <span class="badge bg-success px-3 py-2">Profil Lengkap</span>
            <a href="<?= site_url('pelamar/deck') ?>" class="btn btn-primary btn-pill px-4">Buka Deck Lowongan</a>
        <?php else: ?>
            <span class="badge bg-warning px-3 py-2">Belum Lengkap</span>
        <?php endif; ?>
    </div>
</div>

<!-- Progress Bar & Vertical Stepper Kelengkapan Profil -->
<div class="jc-card p-4 mb-4">
    <div class="row g-4 align-items-start">
        <div class="col-lg-5">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="fw-bold" style="color: var(--jc-text);">Kesiapan Profil Anda</span>
                <span class="badge <?= $isComplete ? 'bg-success' : 'bg-primary' ?>"><?= esc($progressPct) ?>%</span>
            </div>
            <div class="progress mb-3" style="height: 10px;" aria-label="Persentase kelengkapan profil">
                <div
                    class="progress-bar <?= $isComplete ? 'bg-success' : 'bg-primary' ?>"
                    role="progressbar"
                    style="width: <?= esc($progressPct) ?>%;"
                    aria-valuenow="<?= esc($progressPct) ?>"
                    aria-valuemin="0"
                    aria-valuemax="100"
                ></div>
            </div>
            <p class="text-muted small mb-3">
                <?php if ($isComplete): ?>
                    Seluruh syarat kelengkapan profil sudah terpenuhi. Anda dapat langsung membuka Deck Lowongan atau memperbarui preferensi kapan saja.
                <?php else: ?>
                    Selesaikan bagian Biodata dan Kuesioner 7 Dimensi agar mesin skor dapat merekomendasikan lowongan terbaik untuk Anda.
                <?php endif; ?>
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a href="#bagian-biodata" class="btn btn-outline-primary btn-sm btn-pill">Ke Biodata</a>
                <a href="#kuesioner-kebiasaan" class="btn btn-outline-primary btn-sm btn-pill">Ke Kuesioner</a>
            </div>
        </div>

        <div class="col-lg-7">
            <ol class="jc-stepper">
                <?php foreach ($profileSteps as $idx => $step): ?>
                    <?php $state = $step['done'] ? 'is-done' : ($step['active'] ? 'is-active' : 'is-pending'); ?>
                    <li class="jc-stepper-item <?= esc($state) ?>">
                        <span class="jc-stepper-node" aria-hidden="true">
                            <?php if ($step['done']): ?>
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                            <?php else: ?>
                                <?= esc($idx + 1) ?>
                            <?php endif; ?>
                        </span>
                        <div class="jc-stepper-content">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                                <span class="jc-stepper-title"><?= esc($step['title']) ?></span>
                                <span class="badge <?= $step['done'] ? 'bg-success' : 'bg-secondary' ?>">
                                    <?= $step['done'] ? 'Lengkap' : 'Belum' ?>
                                </span>
                            </div>
                            <div class="jc-stepper-desc"><?= esc($step['desc']) ?></div>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ol>
        </div>
    </div>
</div>

<!-- Bagian 1: Biodata -->
<div class="jc-card p-4 mb-4" id="bagian-biodata">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-4">
        <div>
            <h2 class="h5 fw-bold mb-1">Bagian 1: Biodata, Keterampilan &amp; Kategori Minat</h2>
            <p class="text-muted small mb-0">Informasi dasar ini digunakan untuk 40% komponen kualifikasi serta penyaringan minat kategori pada deck.</p>
        </div>
        <span class="badge <?= $biodataReady ? 'bg-success' : 'bg-secondary' ?>">
            <?= $biodataReady ? 'Biodata Lengkap' : 'Perlu Dilengkapi' ?>
        </span>
    </div>

    <form action="<?= site_url('pelamar/profil/biodata') ?>" method="post" enctype="multipart/form-data" novalidate>
        <?= csrf_field() ?>

        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
                <input type="text" id="name" name="name" class="form-control" value="<?= esc(old('name', $user['name'] ?? '')) ?>" required>
            </div>
            <div class="col-md-6">
                <label for="headline" class="form-label fw-semibold">Judul Profil (Headline)</label>
                <input type="text" id="headline" name="headline" class="form-control" value="<?= esc(old('headline', $profile['headline'] ?? '')) ?>" placeholder="Contoh: Fresh Graduate Informatika · Backend PHP" required>
            </div>
            <div class="col-md-6">
                <label for="city" class="form-label fw-semibold">Kota Domisili</label>
                <input type="text" id="city" name="city" class="form-control" value="<?= esc(old('city', $profile['city'] ?? '')) ?>" placeholder="Contoh: Surabaya" required>
            </div>
            <div class="col-md-6">
                <label for="district" class="form-label fw-semibold">Kecamatan Domisili</label>
                <input type="text" id="district" name="district" class="form-control" value="<?= esc(old('district', $profile['district'] ?? '')) ?>" placeholder="Contoh: Sukolilo" required>
            </div>
            <div class="col-md-6">
                <label for="education_level" class="form-label fw-semibold">Jenjang Pendidikan Terakhir</label>
                <select id="education_level" name="education_level" class="form-select" required>
                    <option value="">-- Pilih Jenjang Pendidikan --</option>
                    <?php $curEdu = old('education_level', $profile['education_level'] ?? ''); ?>
                    <?php foreach ($options['education'] as $val => $label): ?>
                        <option value="<?= esc($val) ?>" <?= $curEdu === $val ? 'selected' : '' ?>><?= esc($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label for="experience_years" class="form-label fw-semibold">Lama Pengalaman Kerja (Tahun)</label>
                <input type="number" id="experience_years" name="experience_years" class="form-control" min="0" max="50" value="<?= esc(old('experience_years', $profile['experience_years'] ?? '0')) ?>" required>
            </div>
            <div class="col-12">
                <label for="photo" class="form-label fw-semibold">Foto Profil (JPG, PNG, WebP — Maks. 2 MB)</label>
                <?php if (! empty($profile['photo_path'])): ?>
                    <div class="mb-2 d-flex align-items-center gap-3">
                        <img src="<?= site_url('media/photos/' . $profile['photo_path']) ?>" alt="Foto Profil" class="jc-avatar">
                        <span class="text-muted small">Foto profil saat ini. Pilih berkas baru jika ingin menggantinya.</span>
                    </div>
                <?php endif; ?>
                <input type="file" id="photo" name="photo" class="form-control" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
            </div>
            <div class="col-12">
                <label for="bio" class="form-label fw-semibold">Ringkasan Diri</label>
                <textarea id="bio" name="bio" rows="4" class="form-control" placeholder="Ceritakan secara singkat latar belakang, proyek unggulan, dan tujuan karier Anda..." required><?= esc(old('bio', $profile['bio'] ?? '')) ?></textarea>
            </div>
        </div>

        <hr class="my-4">
        <div class="mb-4">
            <label class="form-label fw-semibold d-block mb-1">Keterampilan yang Dimiliki</label>
            <p class="text-muted small mb-2">Pilih keterampilan yang Anda kuasai dari daftar platform.</p>
            <?php
            $oldSkills     = old('skill_ids');
            $checkedSkills = is_array($oldSkills) ? array_map('intval', $oldSkills) : $selectedSkills;
            ?>
            <div class="d-flex flex-wrap gap-2">
                <?php if (empty($skills)): ?>
                    <span class="text-muted small">Daftar keterampilan belum tersedia.</span>
                <?php else: ?>
                    <?php foreach ($skills as $skill): ?>
                        <div class="jc-check-chip">
                            <input
                                type="checkbox"
                                id="cand_skill_<?= esc($skill['id']) ?>"
                                name="skill_ids[]"
                                value="<?= esc($skill['id']) ?>"
                                <?= in_array((int) $skill['id'], $checkedSkills, true) ? 'checked' : '' ?>
                            >
                            <label for="cand_skill_<?= esc($skill['id']) ?>"><?= esc($skill['name']) ?></label>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold d-block mb-1">Kategori Pekerjaan yang Diminati</label>
            <p class="text-muted small mb-2">Bila dipilih, deck hanya akan menampilkan lowongan pada kategori minat Anda. Kosongkan untuk melihat semua kategori.</p>
            <?php
            $oldCats     = old('category_ids');
            $checkedCats = is_array($oldCats) ? array_map('intval', $oldCats) : $selectedInterests;
            ?>
            <div class="d-flex flex-wrap gap-2">
                <?php if (empty($categories)): ?>
                    <span class="text-muted small">Daftar kategori belum tersedia.</span>
                <?php else: ?>
                    <?php foreach ($categories as $cat): ?>
                        <div class="jc-check-chip">
                            <input
                                type="checkbox"
                                id="cand_cat_<?= esc($cat['id']) ?>"
                                name="category_ids[]"
                                value="<?= esc($cat['id']) ?>"
                                <?= in_array((int) $cat['id'], $checkedCats, true) ? 'checked' : '' ?>
                            >
                            <label for="cand_cat_<?= esc($cat['id']) ?>"><?= esc($cat['name']) ?></label>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-pill px-4">Simpan Biodata, Keterampilan &amp; Minat</button>
    </form>
</div>

<!-- Bagian 2: Kuesioner 7 Dimensi -->
<div class="jc-card p-4" id="kuesioner-kebiasaan">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-4">
        <div>
            <h2 class="h5 fw-bold mb-1">Bagian 2: Kuesioner Kebiasaan Kerja (7 Dimensi)</h2>
            <p class="text-muted small mb-0">Jawaban Anda dapat diubah kapan saja dan akan langsung memengaruhi skor kecocokan pada deck berikutnya.</p>
        </div>
        <span class="badge <?= $kuesionerReady ? 'bg-success' : 'bg-secondary' ?>">
            <?= $kuesionerReady ? 'Kuesioner Lengkap' : 'Perlu Dilengkapi' ?>
        </span>
    </div>

    <form action="<?= site_url('pelamar/profil/kuesioner') ?>" method="post" novalidate>
        <?= csrf_field() ?>

        <div class="row g-3">
            <div class="col-md-6">
                <label for="productive_hours" class="form-label fw-semibold">1. Jam Produktif Utama</label>
                <select id="productive_hours" name="productive_hours" class="form-select" required>
                    <option value="">-- Pilih Jam Produktif --</option>
                    <?php $curProd = old('productive_hours', $profile['productive_hours'] ?? ''); ?>
                    <?php foreach ($options['work_hours'] as $val => $label): ?>
                        <option value="<?= esc($val) ?>" <?= $curProd === $val ? 'selected' : '' ?>><?= esc($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label for="work_mode" class="form-label fw-semibold">2. Mode Kerja Pilihan</label>
                <select id="work_mode" name="work_mode" class="form-select" required>
                    <option value="">-- Pilih Mode Kerja --</option>
                    <?php $curMode = old('work_mode', $profile['work_mode'] ?? ''); ?>
                    <?php foreach ($options['work_mode'] as $val => $label): ?>
                        <option value="<?= esc($val) ?>" <?= $curMode === $val ? 'selected' : '' ?>><?= esc($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label for="work_style" class="form-label fw-semibold">3. Gaya Kerja</label>
                <select id="work_style" name="work_style" class="form-select" required>
                    <option value="">-- Pilih Gaya Kerja --</option>
                    <?php $curStyle = old('work_style', $profile['work_style'] ?? ''); ?>
                    <?php foreach ($options['work_style'] as $val => $label): ?>
                        <option value="<?= esc($val) ?>" <?= $curStyle === $val ? 'selected' : '' ?>><?= esc($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label for="env_pace" class="form-label fw-semibold">4. Tempo Lingkungan Kerja</label>
                <select id="env_pace" name="env_pace" class="form-select" required>
                    <option value="">-- Pilih Tempo Lingkungan --</option>
                    <?php $curPace = old('env_pace', $profile['env_pace'] ?? ''); ?>
                    <?php foreach ($options['env_pace'] as $val => $label): ?>
                        <option value="<?= esc($val) ?>" <?= $curPace === $val ? 'selected' : '' ?>><?= esc($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label for="overtime_tolerance" class="form-label fw-semibold">5. Toleransi Lembur</label>
                <select id="overtime_tolerance" name="overtime_tolerance" class="form-select" required>
                    <option value="">-- Pilih Toleransi Lembur --</option>
                    <?php $curOt = old('overtime_tolerance', $profile['overtime_tolerance'] ?? ''); ?>
                    <?php foreach ($options['overtime'] as $val => $label): ?>
                        <option value="<?= esc($val) ?>" <?= $curOt === $val ? 'selected' : '' ?>><?= esc($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label for="comm_style" class="form-label fw-semibold">6. Gaya Komunikasi</label>
                <select id="comm_style" name="comm_style" class="form-select" required>
                    <option value="">-- Pilih Gaya Komunikasi --</option>
                    <?php $curComm = old('comm_style', $profile['comm_style'] ?? ''); ?>
                    <?php foreach ($options['comm_style'] as $val => $label): ?>
                        <option value="<?= esc($val) ?>" <?= $curComm === $val ? 'selected' : '' ?>><?= esc($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label for="max_commute_minutes" class="form-label fw-semibold">7. Batas Maksimal Waktu Tempuh / Komute (Menit)</label>
                <input
                    type="number"
                    id="max_commute_minutes"
                    name="max_commute_minutes"
                    class="form-control"
                    min="5"
                    max="300"
                    value="<?= esc(old('max_commute_minutes', $profile['max_commute_minutes'] ?? '45')) ?>"
                    required
                >
                <div class="form-text">Digunakan untuk menilai kecocokan jarak kantor (tidak membatasi lowongan WFH).</div>
            </div>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-primary btn-pill px-4">Simpan Kuesioner Kebiasaan Kerja</button>
        </div>
    </form>
</div>

<div class="jc-card p-4 mt-4" style="border-color: var(--jc-red-border);">
    <h2 class="h6 fw-bold text-danger mb-1">Nonaktifkan Akun Pelamar</h2>
    <p class="text-muted small mb-3">
        Jika Anda menonaktifkan akun, seluruh lamaran Anda yang masih berjalan akan otomatis ditutup dengan status <strong>Dibatalkan</strong>.
    </p>
    <form action="<?= site_url('pelamar/profil/nonaktifkan-akun') ?>" method="post" onsubmit="return confirm('Yakin ingin menonaktifkan akun Anda? Seluruh lamaran aktif akan otomatis dibatalkan.');">
        <?= csrf_field() ?>
        <button type="submit" class="btn btn-outline-danger btn-sm btn-pill">Nonaktifkan Akun Saya</button>
    </form>
</div>
<?= $this->endSection() ?>
