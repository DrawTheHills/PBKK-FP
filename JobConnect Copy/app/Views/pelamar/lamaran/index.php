<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="jc-page-header">
    <div>
        <h1 class="jc-page-title">Lamaran Saya</h1>
        <p class="jc-page-subtitle">Pantau perkembangan setiap lamaran yang lahir dari mutual match Anda.</p>
    </div>
    <a href="<?= site_url('pelamar/match') ?>" class="btn btn-outline-primary btn-pill">Lihat Daftar Match</a>
</div>

<div class="jc-card p-3 mb-4">
    <form action="<?= site_url('pelamar/lamaran') ?>" method="get" class="row g-2 align-items-end">
        <div class="col-md-5">
            <label for="status" class="form-label small fw-semibold">Saring Status Lamaran</label>
            <select id="status" name="status" class="form-select">
                <option value="">Semua Status</option>
                <?php foreach ($options['application_status'] as $val => $label): ?>
                    <option value="<?= esc($val) ?>" <?= $statusFilter === $val ? 'selected' : '' ?>><?= esc($label) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary btn-pill w-100">Saring</button>
        </div>
    </form>
</div>

<?php if (empty($applications)): ?>
    <div class="jc-card p-5 text-center">
        <div class="jc-feature-icon mx-auto" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg>
        </div>
        <h2 class="h5 fw-bold mb-2">Belum Ada Lamaran</h2>
        <p class="text-muted small mb-4">Lamaran otomatis terbentuk ketika Anda dan perusahaan sama-sama menyatakan suka pada Deck.</p>
        <a href="<?= site_url('pelamar/deck') ?>" class="btn btn-primary btn-pill px-4">Buka Deck Lowongan</a>
    </div>
<?php else: ?>
    <div class="jc-card p-3 p-sm-4">
        <div class="jc-nested-list">
            <?php foreach ($applications as $app): ?>
                <?php
                $score = (int) $app['match_score'];
                $scoreClass = $score >= 75 ? 'bg-warning' : ($score >= 50 ? 'bg-primary' : 'bg-secondary');
                ?>
                <div class="jc-nested-item">
                    <div class="d-flex align-items-center gap-3 min-w-0">
                        <?php if (! empty($app['company_logo'])): ?>
                            <img src="<?= site_url('media/logos/' . $app['company_logo']) ?>" alt="Logo <?= esc($app['company_name']) ?>" class="jc-logo-sm flex-shrink-0">
                        <?php endif; ?>
                        <div class="min-w-0">
                            <div class="fw-bold text-break" style="color: var(--jc-text);"><?= esc($app['job_title']) ?></div>
                            <div class="d-flex flex-wrap align-items-center gap-3 mt-1">
                                <span class="jc-meta-inline">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 21h18"/><path d="M5 21V7l7-4 7 4v14"/></svg>
                                    <span><?= esc($app['company_name']) ?></span>
                                </span>
                                <span class="jc-meta-inline">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                    <span><?= esc($app['job_district']) ?>, <?= esc($app['job_city']) ?></span>
                                </span>
                                <span class="jc-meta-inline">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg>
                                    <span><?= esc(jc_label('work_mode', $app['job_work_mode'])) ?></span>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <span class="badge <?= esc($scoreClass) ?>">Skor <?= esc($score) ?>/100</span>
                        <span class="badge <?= esc(jc_status_badge_class((string) $app['status'])) ?>">
                            <?= esc(jc_label('application_status', (string) $app['status'])) ?>
                        </span>
                        <span class="text-muted small d-none d-md-inline"><?= esc($app['updated_at']) ?></span>
                        <a href="<?= site_url('pelamar/lamaran/' . $app['id']) ?>" class="btn btn-outline-primary btn-sm btn-pill">Lihat Detail</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>
