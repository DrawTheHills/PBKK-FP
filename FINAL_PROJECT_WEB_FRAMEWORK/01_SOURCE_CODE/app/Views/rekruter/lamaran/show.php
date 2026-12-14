<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="jc-page-header">
    <div>
        <h1 class="jc-page-title">Detail Lamaran #<?= esc($app['id']) ?></h1>
        <p class="jc-page-subtitle">Lowongan: <strong style="color: var(--jc-text);"><?= esc($app['job_title']) ?></strong> &middot; Match pada <?= esc($app['matched_at']) ?></p>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
        <span class="badge <?= esc(jc_status_badge_class((string) $app['status'])) ?> px-3 py-2">
            Status: <?= esc(jc_label('application_status', (string) $app['status'])) ?>
        </span>
        <a href="<?= site_url('rekruter/lamaran') ?>" class="btn btn-outline-secondary btn-sm">Kembali</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="jc-card p-4 mb-4">
            <div class="d-flex align-items-center gap-3 mb-3">
                <?php if (! empty($app['candidate_photo'])): ?>
                    <img src="<?= site_url('media/photos/' . $app['candidate_photo']) ?>" alt="Foto <?= esc($app['candidate_name']) ?>" class="jc-avatar flex-shrink-0">
                <?php endif; ?>
                <div class="min-w-0">
                    <h2 class="h5 fw-bold mb-1"><?= esc($app['candidate_name']) ?></h2>
                    <div class="text-muted small"><?= esc($app['candidate_headline'] ?: 'Pelamar JobConnect') ?></div>
                    <div class="d-flex flex-wrap align-items-center gap-3 mt-1">
                        <span class="jc-meta-inline">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                            <span><?= esc($app['candidate_email']) ?></span>
                        </span>
                        <span class="jc-meta-inline">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            <span><?= esc($app['candidate_district']) ?>, <?= esc($app['candidate_city']) ?></span>
                        </span>
                    </div>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2 mb-3">
                <span class="badge bg-light">Pendidikan: <?= esc(jc_label('education', $app['candidate_education'])) ?></span>
                <span class="badge bg-light">Pengalaman: <?= esc($app['candidate_experience']) ?> tahun</span>
                <span class="badge bg-light">Mode Lowongan: <?= esc(jc_label('work_mode', $app['job_work_mode'])) ?></span>
            </div>

            <?php if (! empty($app['candidate_bio'])): ?>
                <div class="mb-3">
                    <div class="small fw-semibold text-muted mb-1">Ringkasan Diri</div>
                    <p class="small mb-0"><?= nl2br(esc($app['candidate_bio'])) ?></p>
                </div>
            <?php endif; ?>

            <div>
                <div class="small fw-semibold text-muted mb-2">Keterampilan Kandidat</div>
                <div class="d-flex flex-wrap gap-1">
                    <?php if (empty($candidateSkills)): ?>
                        <span class="text-muted small">Belum ada keterampilan tercatat.</span>
                    <?php else: ?>
                        <?php foreach ($candidateSkills as $sk): ?>
                            <span class="jc-skill-pill"><?= esc($sk) ?></span>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="jc-card p-4">
            <h2 class="h6 fw-bold mb-3">Skor &amp; Rincian Kecocokan (Beku Saat Match)</h2>
            <?= view('components/score_breakdown', [
                'skor'    => (int) $app['match_score'],
                'rincian' => $breakdown,
            ]) ?>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="jc-card p-4 mb-4">
            <?= view('components/application_stepper', ['currentStatus' => (string) $app['status']]) ?>
        </div>

        <div class="jc-card p-4 mb-4">
            <h2 class="h6 fw-bold mb-2">Perbarui Tahap Seleksi</h2>

            <?php if ($isTerminal || empty($allowedNext)): ?>
                <div class="alert alert-secondary mb-0">
                    Lamaran ini sudah berada pada status akhir (<strong><?= esc(jc_label('application_status', (string) $app['status'])) ?></strong>) sehingga tidak dapat diubah lagi.
                </div>
            <?php else: ?>
                <p class="text-muted small mb-3">
                    Perpindahan tahap mengikuti alur berurutan: <em>Baru &rarr; Penyaringan &rarr; Wawancara &rarr; Penawaran &rarr; Diterima</em> (atau <em>Ditolak</em>).
                </p>
                <form action="<?= site_url('rekruter/lamaran/' . $app['id'] . '/status') ?>" method="post" novalidate>
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="to_status" class="form-label fw-semibold">Pindahkan ke Tahap</label>
                        <select id="to_status" name="to_status" class="form-select" required>
                            <?php $oldTarget = old('to_status', $allowedNext[0]); ?>
                            <?php foreach ($allowedNext as $nextStatus): ?>
                                <option value="<?= esc($nextStatus) ?>" <?= $oldTarget === $nextStatus ? 'selected' : '' ?>>
                                    <?= esc(jc_label('application_status', $nextStatus)) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="note" class="form-label fw-semibold">Catatan Rekruter (Opsional)</label>
                        <textarea
                            id="note"
                            name="note"
                            rows="3"
                            class="form-control"
                            placeholder="Contoh: Jadwal wawancara daring hari Kamis pukul 10.00 WIB, atau ringkasan hasil evaluasi..."
                        ><?= esc(old('note')) ?></textarea>
                        <div class="form-text">Catatan ini akan tersimpan pada riwayat status dan terlihat oleh pelamar.</div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-pill w-100">Simpan Perubahan Status</button>
                </form>
            <?php endif; ?>
        </div>

        <div class="jc-card p-4">
            <h2 class="h6 fw-bold mb-3">Riwayat Status Lamaran</h2>
            <?= view('components/status_timeline', ['logs' => $logs]) ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
