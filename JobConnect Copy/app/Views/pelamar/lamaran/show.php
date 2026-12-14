<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="jc-page-header">
    <div>
        <h1 class="jc-page-title">Detail Lamaran #<?= esc($app['id']) ?></h1>
        <p class="jc-page-subtitle"><?= esc($app['job_title']) ?> &middot; <?= esc($app['company_name']) ?></p>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
        <span class="badge <?= esc(jc_status_badge_class((string) $app['status'])) ?> px-3 py-2">
            Status: <?= esc(jc_label('application_status', (string) $app['status'])) ?>
        </span>
        <a href="<?= site_url('pelamar/lamaran') ?>" class="btn btn-outline-secondary btn-sm btn-pill">Kembali</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="jc-card p-4 mb-4">
            <div class="d-flex align-items-center gap-3 mb-3">
                <?php if (! empty($app['company_logo'])): ?>
                    <img src="<?= site_url('media/logos/' . $app['company_logo']) ?>" alt="Logo <?= esc($app['company_name']) ?>" class="jc-avatar flex-shrink-0">
                <?php endif; ?>
                <div class="min-w-0">
                    <h2 class="h5 fw-bold mb-1"><?= esc($app['job_title']) ?></h2>
                    <div class="text-muted small"><?= esc($app['company_name']) ?> &middot; <?= esc($app['company_industry']) ?></div>
                    <div class="jc-meta-inline mt-1">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        <span><?= esc($app['job_district']) ?>, <?= esc($app['job_city']) ?></span>
                    </div>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2 mb-3">
                <span class="badge bg-primary"><?= esc(jc_label('work_mode', $app['job_work_mode'])) ?></span>
                <span class="badge bg-light">
                    <?= esc(jc_format_rupiah($app['job_salary_min'] !== null ? (int) $app['job_salary_min'] : null, $app['job_salary_max'] !== null ? (int) $app['job_salary_max'] : null)) ?>
                </span>
                <span class="badge bg-light">Match: <?= esc($app['matched_at']) ?></span>
                <?php if ($app['job_status'] === 'archived'): ?>
                    <span class="badge bg-secondary">Lowongan Diarsipkan</span>
                <?php endif; ?>
            </div>

            <div class="small text-muted mb-1 fw-semibold">Deskripsi Pekerjaan</div>
            <p class="small mb-0"><?= nl2br(esc($app['job_description'])) ?></p>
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
            <h2 class="h6 fw-bold mb-3">Riwayat Perubahan Status</h2>
            <?= view('components/status_timeline', ['logs' => $logs]) ?>
        </div>

        <?php if ($canCancel): ?>
            <div class="jc-card p-4" style="border-color: var(--jc-red-border);">
                <h2 class="h6 fw-bold text-danger mb-2">Batalkan Lamaran</h2>
                <p class="text-muted small mb-3">
                    Anda dapat membatalkan lamaran ini selama belum mencapai keputusan akhir. Tindakan ini tidak dapat dikembalikan.
                </p>
                <form action="<?= site_url('pelamar/lamaran/' . $app['id'] . '/batal') ?>" method="post" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan lamaran ini?');">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="cancel_note" class="form-label small fw-semibold">Alasan Pembatalan (Opsional)</label>
                        <input type="text" id="cancel_note" name="note" class="form-control" maxlength="1000" placeholder="Contoh: Sudah menerima penawaran di tempat lain">
                    </div>
                    <button type="submit" class="btn btn-outline-danger btn-pill w-100">Batalkan Lamaran</button>
                </form>
            </div>
        <?php else: ?>
            <div class="jc-card p-4">
                <div class="small text-muted">
                    Lamaran ini telah berstatus akhir (<strong style="color: var(--jc-text);"><?= esc(jc_label('application_status', (string) $app['status'])) ?></strong>), sehingga aksi pembatalan tidak lagi tersedia.
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
