<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="jc-page-header">
    <div>
        <h1 class="jc-page-title">Daftar Match Saya</h1>
        <p class="jc-page-subtitle">Lowongan yang sama-sama menyatakan minat dengan Anda. Skor kecocokan dibekukan pada saat Match terbentuk.</p>
    </div>
    <a href="<?= site_url('pelamar/deck') ?>" class="btn btn-primary btn-pill px-4">Kembali ke Deck Lowongan</a>
</div>

<?php if (empty($matches)): ?>
    <div class="jc-card p-5 text-center">
        <div class="jc-feature-icon mx-auto" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
        </div>
        <h2 class="h5 fw-bold mb-2">Belum Ada Match</h2>
        <p class="text-muted small mb-4">Match terbentuk otomatis ketika Anda dan rekruter sama-sama menyapu kanan pada lowongan yang sama.</p>
        <a href="<?= site_url('pelamar/deck') ?>" class="btn btn-primary btn-pill px-4">Mulai Jelajahi Deck</a>
    </div>
<?php else: ?>
    <div class="d-grid gap-3">
        <?php foreach ($matches as $m): ?>
            <?php
            $score = (int) $m['match_score'];
            $scoreClass = $score >= 75 ? 'bg-warning' : ($score >= 50 ? 'bg-primary' : 'bg-secondary');
            $collapseId = 'breakdown-cand-' . $m['id'];
            ?>
            <div class="jc-card p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                    <div class="d-flex align-items-center gap-3 min-w-0">
                        <?php if (! empty($m['company_logo'])): ?>
                            <img src="<?= site_url('media/logos/' . $m['company_logo']) ?>" alt="Logo <?= esc($m['company_name']) ?>" class="jc-logo-sm flex-shrink-0">
                        <?php endif; ?>
                        <div class="min-w-0">
                            <h2 class="h5 fw-bold mb-1 text-break"><?= esc($m['job_title']) ?></h2>
                            <div class="d-flex flex-wrap align-items-center gap-3">
                                <span class="jc-meta-inline">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 21h18"/><path d="M5 21V7l7-4 7 4v14"/></svg>
                                    <span><?= esc($m['company_name']) ?></span>
                                </span>
                                <span class="jc-meta-inline">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                    <span><?= esc($m['job_district']) ?>, <?= esc($m['job_city']) ?></span>
                                </span>
                                <span class="jc-meta-inline">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg>
                                    <span><?= esc(jc_label('work_mode', $m['job_work_mode'])) ?></span>
                                </span>
                            </div>
                            <div class="text-muted small mt-2">
                                Match terbentuk: <?= esc($m['matched_at']) ?>
                                <?php if ($m['job_status'] === 'archived'): ?>
                                    <span class="badge bg-secondary ms-1">Lowongan Diarsipkan</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <span class="badge <?= esc($scoreClass) ?> px-3 py-2">Skor <?= esc($score) ?>/100</span>
                        <span class="badge <?= esc(jc_status_badge_class((string) ($m['application_status'] ?? 'baru'))) ?> px-3 py-2">
                            <?= esc(jc_label('application_status', $m['application_status'] ?? 'baru')) ?>
                        </span>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2 mt-3 pt-3 border-top" style="border-color: var(--jc-border-soft) !important;">
                    <button
                        class="btn btn-outline-secondary btn-sm btn-pill"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#<?= esc($collapseId) ?>"
                        aria-expanded="false"
                        aria-controls="<?= esc($collapseId) ?>"
                    >
                        Lihat Rincian Skor Saat Match
                    </button>
                    <?php if (! empty($m['application_id'])): ?>
                        <a href="<?= site_url('pelamar/lamaran/' . $m['application_id']) ?>" class="btn btn-primary btn-sm btn-pill">
                            Lihat Detail Lamaran
                        </a>
                    <?php endif; ?>
                </div>

                <div class="collapse mt-3" id="<?= esc($collapseId) ?>">
                    <?= view('components/score_breakdown', [
                        'skor'    => $score,
                        'rincian' => $m['breakdown'],
                    ]) ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>
