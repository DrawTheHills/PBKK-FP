<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<?php
$isComplete = ! empty($profile) && (int) $profile['is_complete'] === 1;
$userName   = (string) (session()->get('user_name') ?? 'Pelamar');
$firstName  = trim(explode(' ', $userName)[0] ?: $userName);
$hour       = (int) date('H');
$greeting   = $hour < 11 ? 'Selamat Pagi' : ($hour < 15 ? 'Selamat Siang' : ($hour < 18 ? 'Selamat Sore' : 'Selamat Malam'));
?>

<!-- Welcome Greeting Hero + Badge Status Kesiapan Profil -->
<section class="jc-welcome-banner mb-4" aria-label="Ringkasan sambutan pelamar">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div class="min-w-0" style="max-width: 650px;">
            <div class="d-flex flex-wrap align-items-center gap-2">
                <?php if ($isComplete): ?>
                    <span class="badge bg-success px-3 py-2">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                        <span>Profil Siap &middot; Deck Terbuka</span>
                    </span>
                <?php else: ?>
                    <span class="badge bg-warning px-3 py-2">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        <span>Profil Belum Lengkap</span>
                    </span>
                <?php endif; ?>
                <span class="badge bg-light">Dashboard Pelamar</span>
            </div>

            <h1 class="jc-welcome-greeting"><?= esc($greeting) ?>, <?= esc($firstName) ?>!</h1>
            <p class="text-muted mb-0" style="font-size: 0.94rem;">
                <?php if ($isComplete): ?>
                    Siap menemukan tempat kerja yang selaras dengan ritme dan kebiasaan kerja Anda hari ini?
                <?php else: ?>
                    Lengkapi biodata dan 7 dimensi kebiasaan kerja terlebih dahulu agar kami bisa mencocokkan lowongan terbaik untuk Anda.
                <?php endif; ?>
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="<?= site_url('pelamar/profil') ?>" class="btn btn-outline-secondary btn-pill px-4">
                <?= $isComplete ? 'Profil &amp; Kebiasaan' : 'Lengkapi Profil' ?>
            </a>
            <a href="<?= site_url('pelamar/deck') ?>" class="btn btn-primary btn-pill px-4">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 12 12 17 22 12"/></svg>
                <span>Mulai Swipe Lowongan</span>
            </a>
        </div>
    </div>
</section>

<!-- Stat Cards dengan Ikon SVG dalam Lingkaran Pastel Lembut -->
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="jc-stat-card">
            <div class="jc-stat-head">
                <span class="jc-stat-label">Total Swipe</span>
                <span class="jc-stat-icon jc-stat-icon-indigo" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 12 12 17 22 12"/><polyline points="2 17 12 22 22 17"/></svg>
                </span>
            </div>
            <div class="jc-stat-value"><?= esc($stats['swipe_count']) ?></div>
            <div class="jc-stat-meta">Suka: <?= esc($stats['swipe_right_count']) ?> &middot; Lewati: <?= esc($stats['swipe_left_count']) ?></div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="jc-stat-card">
            <div class="jc-stat-head">
                <span class="jc-stat-label">Jumlah Match</span>
                <span class="jc-stat-icon jc-stat-icon-emerald" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                </span>
            </div>
            <div class="jc-stat-value"><?= esc($stats['match_count']) ?></div>
            <div class="jc-stat-meta"><a href="<?= site_url('pelamar/match') ?>">Lihat daftar match &rarr;</a></div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="jc-stat-card">
            <div class="jc-stat-head">
                <span class="jc-stat-label">Lamaran Berjalan</span>
                <span class="jc-stat-icon jc-stat-icon-sky" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg>
                </span>
            </div>
            <div class="jc-stat-value"><?= esc($stats['active_applications_count']) ?></div>
            <div class="jc-stat-meta"><a href="<?= site_url('pelamar/lamaran') ?>">Pantau progres seleksi &rarr;</a></div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="jc-stat-card">
            <div class="jc-stat-head">
                <span class="jc-stat-label">Rata-rata Skor Match</span>
                <span class="jc-stat-icon jc-stat-icon-amber" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l2.9 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l7.1-1.01L12 2z"/></svg>
                </span>
            </div>
            <div class="jc-stat-value">
                <?= $stats['avg_match_score'] !== null ? esc($stats['avg_match_score']) : '-' ?>
                <?php if ($stats['avg_match_score'] !== null): ?>
                    <span class="fs-6 fw-normal text-muted">/100</span>
                <?php endif; ?>
            </div>
            <div class="jc-stat-meta">Rata-rata skor mutual match</div>
        </div>
    </div>
</div>

<!-- Daftar Lamaran Terbaru -->
<div class="jc-card">
    <div class="jc-card-header">
        <div>
            <h2 class="h6 fw-bold mb-0">Lamaran Terbaru Anda</h2>
            <p class="text-muted small mb-0">Pantau perkembangan lamaran yang lahir dari mutual match Anda.</p>
        </div>
        <a href="<?= site_url('pelamar/lamaran') ?>" class="btn btn-outline-primary btn-sm btn-pill">Lihat Semua</a>
    </div>
    <div class="jc-card-body">
        <?php if (empty($recentApplications)): ?>
            <div class="text-center py-4">
                <div class="jc-feature-icon mx-auto mb-3" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9L12 3z"/></svg>
                </div>
                <p class="text-muted small mb-3">Belum ada lamaran berjalan. Yuk mulai swipe di Deck Lowongan untuk menemukan kecocokan pertama Anda!</p>
                <a href="<?= site_url('pelamar/deck') ?>" class="btn btn-primary btn-sm btn-pill px-4">Mulai Jelajahi Deck</a>
            </div>
        <?php else: ?>
            <div class="jc-nested-list">
                <?php foreach ($recentApplications as $app): ?>
                    <?php
                    $score = (int) $app['match_score'];
                    $scoreBadge = $score >= 75 ? 'bg-warning' : ($score >= 50 ? 'bg-primary' : 'bg-secondary');
                    ?>
                    <div class="jc-nested-item">
                        <div class="min-w-0">
                            <div class="fw-bold text-break" style="color: var(--jc-text);"><?= esc($app['job_title']) ?></div>
                            <div class="d-flex flex-wrap align-items-center gap-3 mt-1">
                                <span class="jc-meta-inline">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 21h18"/><path d="M5 21V7l7-4 7 4v14"/></svg>
                                    <span><?= esc($app['company_name']) ?></span>
                                </span>
                                <?php if (! empty($app['updated_at'])): ?>
                                    <span class="jc-meta-inline">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 14"/></svg>
                                        <span><?= esc($app['updated_at']) ?></span>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <span class="badge <?= esc($scoreBadge) ?>">Skor <?= esc($score) ?>/100</span>
                            <span class="badge <?= esc(jc_status_badge_class((string) $app['status'])) ?>">
                                <?= esc(jc_label('application_status', (string) $app['status'])) ?>
                            </span>
                            <a href="<?= site_url('pelamar/lamaran/' . $app['id']) ?>" class="btn btn-outline-primary btn-sm btn-pill">Detail</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
