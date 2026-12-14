<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="jc-page-header">
    <div>
        <h1 class="jc-page-title">Kelola Lamaran &amp; Seleksi</h1>
        <p class="jc-page-subtitle">Kelola progres seleksi kandidat yang telah mencapai mutual match dengan perusahaan Anda.</p>
    </div>
    <a href="<?= site_url('rekruter/match') ?>" class="btn btn-outline-secondary">Lihat Daftar Match</a>
</div>

<div class="jc-card p-3 mb-4">
    <form action="<?= site_url('rekruter/lamaran') ?>" method="get" class="row g-2 align-items-end">
        <div class="col-md-5">
            <label for="job_id" class="form-label small fw-semibold">Lowongan</label>
            <select id="job_id" name="job_id" class="form-select">
                <option value="">Semua Lowongan</option>
                <?php foreach ($jobs as $j): ?>
                    <option value="<?= esc($j['id']) ?>" <?= $jobFilter === (int) $j['id'] ? 'selected' : '' ?>>
                        <?= esc($j['title']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-5">
            <label for="status" class="form-label small fw-semibold">Status Seleksi</label>
            <select id="status" name="status" class="form-select">
                <option value="">Semua Status</option>
                <?php foreach ($options['application_status'] as $val => $label): ?>
                    <option value="<?= esc($val) ?>" <?= $statusFilter === $val ? 'selected' : '' ?>><?= esc($label) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">Saring</button>
        </div>
    </form>
</div>

<div class="jc-card p-3 p-sm-4">
    <?php if (empty($applications)): ?>
        <div class="text-center text-muted py-4 small">Belum ada lamaran yang sesuai filter.</div>
    <?php else: ?>
        <div class="jc-nested-list">
            <?php foreach ($applications as $app): ?>
                <?php
                $score = (int) $app['match_score'];
                $scoreClass = $score >= 75 ? 'bg-success' : ($score >= 50 ? 'bg-primary' : 'bg-secondary');
                ?>
                <div class="jc-nested-item">
                    <div class="d-flex align-items-center gap-3 min-w-0">
                        <?php if (! empty($app['candidate_photo'])): ?>
                            <img src="<?= site_url('media/photos/' . $app['candidate_photo']) ?>" alt="Foto <?= esc($app['candidate_name']) ?>" class="jc-logo-sm flex-shrink-0">
                        <?php endif; ?>
                        <div class="min-w-0">
                            <div class="fw-semibold text-break" style="color: var(--jc-text);"><?= esc($app['candidate_name']) ?></div>
                            <div class="text-muted small text-break"><?= esc($app['candidate_headline'] ?: $app['candidate_email']) ?></div>
                            <div class="d-flex flex-wrap align-items-center gap-3 mt-1">
                                <span class="jc-meta-inline">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg>
                                    <span><?= esc($app['job_title']) ?></span>
                                </span>
                                <?php if ($app['job_status'] === 'archived'): ?>
                                    <span class="badge bg-secondary">Diarsipkan</span>
                                <?php endif; ?>
                                <span class="jc-meta-inline">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 14"/></svg>
                                    <span><?= esc($app['updated_at']) ?></span>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <span class="badge <?= esc($scoreClass) ?>">Skor <?= esc($score) ?>/100</span>
                        <span class="badge <?= esc(jc_status_badge_class((string) $app['status'])) ?>">
                            <?= esc(jc_label('application_status', (string) $app['status'])) ?>
                        </span>
                        <a href="<?= site_url('rekruter/lamaran/' . $app['id']) ?>" class="btn btn-outline-secondary btn-sm">Kelola</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
