<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="jc-page-header">
    <div>
        <h1 class="jc-page-title">Dashboard Rekruter</h1>
        <p class="jc-page-subtitle">
            Selamat datang, <?= esc(session()->get('user_name')) ?>.
            <?php if ($company): ?>
                Perusahaan: <strong style="color: var(--jc-text);"><?= esc($company['name']) ?></strong>
                <?php if (! empty($company['verified_at'])): ?>
                    <span class="badge bg-success ms-1">Terverifikasi</span>
                <?php else: ?>
                    <span class="badge bg-warning ms-1">Menunggu Verifikasi Admin</span>
                <?php endif; ?>
            <?php endif; ?>
        </p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="<?= site_url('rekruter/laporan') ?>" class="btn btn-outline-secondary">Laporan Corong</a>
        <a href="<?= site_url('rekruter/deck') ?>" class="btn btn-primary btn-pill px-4">Deck Kandidat</a>
    </div>
</div>

<?php if ($company === null): ?>
    <div class="alert alert-warning mb-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div>
            <strong>Profil Perusahaan Belum Diisi:</strong> Lengkapi identitas perusahaan Anda terlebih dahulu untuk membuka lowongan dan menyaring kandidat.
        </div>
        <a href="<?= site_url('rekruter/perusahaan') ?>" class="btn btn-primary btn-sm btn-pill">Lengkapi Profil Perusahaan</a>
    </div>
<?php endif; ?>

<!-- Bento Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="jc-stat-card">
            <div class="jc-stat-head">
                <span class="jc-stat-label">Lowongan Tayang</span>
                <span class="jc-stat-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg>
                </span>
            </div>
            <div class="jc-stat-value"><?= esc($stats['published_jobs_count']) ?></div>
            <div class="jc-stat-meta">Draf: <?= esc($stats['draft_jobs_count']) ?> &middot; Arsip: <?= esc($stats['archived_jobs_count']) ?></div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="jc-stat-card">
            <div class="jc-stat-head">
                <span class="jc-stat-label">Kandidat Tersaring</span>
                <span class="jc-stat-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 12 12 17 22 12"/></svg>
                </span>
            </div>
            <div class="jc-stat-value"><?= esc($stats['screened_candidates_count']) ?></div>
            <div class="jc-stat-meta">Total keputusan swipe rekruter</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="jc-stat-card">
            <div class="jc-stat-head">
                <span class="jc-stat-label">Jumlah Match</span>
                <span class="jc-stat-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9L12 3z"/></svg>
                </span>
            </div>
            <div class="jc-stat-value"><?= esc($stats['match_count']) ?></div>
            <div class="jc-stat-meta"><a href="<?= site_url('rekruter/match') ?>">Lihat daftar match &rarr;</a></div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="jc-stat-card">
            <div class="jc-stat-head">
                <span class="jc-stat-label">Total Lamaran</span>
                <span class="jc-stat-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="4" width="16" height="18" rx="2"/><path d="M9 4V2h6v2"/><path d="M9 11h6"/><path d="M9 15h4"/></svg>
                </span>
            </div>
            <div class="jc-stat-value"><?= esc($stats['total_applications_count']) ?></div>
            <div class="jc-stat-meta"><a href="<?= site_url('rekruter/lamaran') ?>">Kelola seleksi &rarr;</a></div>
        </div>
    </div>
</div>

<!-- Bento Container: Sebaran Tahap Seleksi -->
<div class="jc-card">
    <div class="jc-card-header">
        <div>
            <h2 class="h6 fw-bold mb-0">Sebaran Lamaran per Tahap Seleksi</h2>
            <p class="text-muted small mb-0">Distribusi kandidat di setiap tahapan rekrutmen.</p>
        </div>
        <a href="<?= site_url('rekruter/lamaran') ?>" class="btn btn-outline-secondary btn-sm">Kelola Lamaran</a>
    </div>
    <div class="jc-card-body">
        <div class="row g-2 g-md-3">
            <?php foreach ($applicationsByStage as $stage => $count): ?>
                <div class="col-6 col-sm-4 col-lg">
                    <div class="jc-stage-tile">
                        <span class="badge <?= esc(jc_status_badge_class($stage)) ?>">
                            <?= esc(jc_label('application_status', $stage)) ?>
                        </span>
                        <div class="jc-stage-count"><?= esc($count) ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
