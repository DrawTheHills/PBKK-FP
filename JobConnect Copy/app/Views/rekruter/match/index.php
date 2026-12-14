<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="jc-page-header">
    <div>
        <h1 class="jc-page-title">Daftar Match Kandidat</h1>
        <p class="jc-page-subtitle">Kandidat yang telah mencapai mutual match dengan lowongan perusahaan Anda.</p>
    </div>
    <a href="<?= site_url('rekruter/deck') ?>" class="btn btn-primary btn-pill px-4">Buka Deck Kandidat</a>
</div>

<div class="jc-card p-3 mb-4">
    <form action="<?= site_url('rekruter/match') ?>" method="get" class="row g-2 align-items-end">
        <div class="col-md-6">
            <label for="job_id" class="form-label small fw-semibold">Saring Menurut Lowongan</label>
            <select id="job_id" name="job_id" class="form-select">
                <option value="">Semua Lowongan Perusahaan</option>
                <?php foreach ($jobs as $j): ?>
                    <option value="<?= esc($j['id']) ?>" <?= $jobFilter === (int) $j['id'] ? 'selected' : '' ?>>
                        <?= esc($j['title']) ?> (<?= esc(jc_label('job_status', $j['status'])) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">Terapkan</button>
        </div>
    </form>
</div>

<?php if (empty($matches)): ?>
    <div class="jc-card p-5 text-center">
        <div class="jc-feature-icon mx-auto" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9L12 3z"/></svg>
        </div>
        <h2 class="h5 fw-bold mb-2">Belum Ada Match Kandidat</h2>
        <p class="text-muted small mb-4">Buka Deck Kandidat dan nyatakan minat pada kandidat yang cocok dengan budaya kerja tim Anda.</p>
        <a href="<?= site_url('rekruter/deck') ?>" class="btn btn-primary btn-pill px-4">Buka Deck Kandidat</a>
    </div>
<?php else: ?>
    <div class="d-grid gap-3">
        <?php foreach ($matches as $m): ?>
            <?php
            $score = (int) $m['match_score'];
            $scoreClass = $score >= 75 ? 'bg-success' : ($score >= 50 ? 'bg-primary' : 'bg-secondary');
            $collapseId = 'breakdown-rec-' . $m['id'];
            ?>
            <div class="jc-card p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                    <div class="d-flex align-items-center gap-3 min-w-0">
                        <?php if (! empty($m['candidate_photo'])): ?>
                            <img src="<?= site_url('media/photos/' . $m['candidate_photo']) ?>" alt="Foto <?= esc($m['candidate_name']) ?>" class="jc-logo-sm flex-shrink-0">
                        <?php endif; ?>
                        <div class="min-w-0">
                            <h2 class="h5 fw-bold mb-1 text-break"><?= esc($m['candidate_name']) ?></h2>
                            <div class="d-flex flex-wrap align-items-center gap-3">
                                <span class="jc-meta-inline">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
                                    <span><?= esc($m['candidate_headline'] ?: 'Pelamar') ?></span>
                                </span>
                                <span class="jc-meta-inline">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                    <span><?= esc($m['candidate_district']) ?>, <?= esc($m['candidate_city']) ?></span>
                                </span>
                            </div>
                            <div class="text-muted small mt-2">
                                Lowongan: <strong style="color: var(--jc-text);"><?= esc($m['job_title']) ?></strong> &middot; Match: <?= esc($m['matched_at']) ?>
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
                        class="btn btn-outline-secondary btn-sm"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#<?= esc($collapseId) ?>"
                        aria-expanded="false"
                        aria-controls="<?= esc($collapseId) ?>"
                    >
                        Lihat Rincian Skor Saat Match
                    </button>
                    <?php if (! empty($m['application_id'])): ?>
                        <a href="<?= site_url('rekruter/lamaran/' . $m['application_id']) ?>" class="btn btn-primary btn-sm">
                            Kelola Lamaran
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
