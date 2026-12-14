<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="jc-page-header">
    <div>
        <h1 class="jc-page-title">Uji Internal Mesin Skor</h1>
        <p class="jc-page-subtitle">Verifikasi deterministik perhitungan skor kecocokan (40% kualifikasi + 60% kebiasaan = 100) dari <code>MatchScoreService</code>.</p>
    </div>
    <span class="badge bg-primary px-3 py-2">Total Bobot: <?= esc(array_sum($weights)) ?></span>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-7">
        <div class="jc-card p-4 h-100">
            <h2 class="h6 fw-bold mb-3">1. Hitung dari Pasangan di Basis Data</h2>
            <form action="<?= site_url('uji-skor') ?>" method="get" class="row g-3">
                <div class="col-12">
                    <label for="candidate_id" class="form-label small fw-semibold">Pilih Profil Pelamar</label>
                    <select id="candidate_id" name="candidate_id" class="form-select" required>
                        <option value="">-- Pilih Pelamar --</option>
                        <?php foreach ($candidates as $cand): ?>
                            <option value="<?= esc($cand['id']) ?>" <?= $selectedCandidateId === (int) $cand['id'] ? 'selected' : '' ?>>
                                #<?= esc($cand['id']) ?> — <?= esc($cand['user_name']) ?> (<?= esc($cand['city'] ?: 'Lokasi belum diisi') ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12">
                    <label for="job_id" class="form-label small fw-semibold">Pilih Lowongan</label>
                    <select id="job_id" name="job_id" class="form-select" required>
                        <option value="">-- Pilih Lowongan --</option>
                        <?php foreach ($jobs as $job): ?>
                            <option value="<?= esc($job['id']) ?>" <?= $selectedJobId === (int) $job['id'] ? 'selected' : '' ?>>
                                #<?= esc($job['id']) ?> — <?= esc($job['title']) ?> (<?= esc($job['company_name']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary btn-pill px-4" <?= (empty($candidates) || empty($jobs)) ? 'disabled' : '' ?>>
                        Hitung Skor Pasangan
                    </button>
                    <?php if (empty($candidates) || empty($jobs)): ?>
                        <div class="form-text mt-2">Data pelamar/lowongan di basis data masih kosong. Gunakan preset pengujian di sebelah kanan untuk melihat rincian skor secara langsung.</div>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="jc-card p-4 h-100">
            <h2 class="h6 fw-bold mb-3">2. Preset Verifikasi Kasus Tepi</h2>
            <p class="text-muted small mb-3">Seluruh preset tetap dihitung langsung oleh <code>MatchScoreService::calculate()</code>.</p>
            <div class="d-grid gap-2">
                <?php foreach ($presets as $key => $preset): ?>
                    <a
                        href="<?= site_url('uji-skor?preset=' . urlencode($key)) ?>"
                        class="btn btn-sm <?= $selectedPreset === $key ? 'btn-primary' : 'btn-outline-secondary' ?> justify-content-start text-start"
                    >
                        <?= esc($preset['label']) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php if ($result !== null): ?>
    <div class="jc-card p-4">
        <div class="mb-3">
            <div class="text-muted small">Hasil Perhitungan</div>
            <h2 class="h5 fw-bold mb-0"><?= esc($contextLabel) ?></h2>
        </div>

        <?= view('components/score_breakdown', [
            'skor'    => $result['skor'],
            'rincian' => $result['rincian'],
        ]) ?>
    </div>
<?php else: ?>
    <div class="jc-card p-4 text-center text-muted small">
        Pilih pasangan pelamar dan lowongan di atas, atau klik salah satu preset kasus uji untuk menampilkan skor beserta rincian 10 dimensinya.
    </div>
<?php endif; ?>
<?= $this->endSection() ?>
