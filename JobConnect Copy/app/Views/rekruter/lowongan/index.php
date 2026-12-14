<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="jc-page-header">
    <div>
        <h1 class="jc-page-title">Kelola Lowongan — <?= esc($company['name']) ?></h1>
        <p class="jc-page-subtitle">Buat, ubah, atau arsipkan lowongan beserta deklarasi budaya kerja perusahaan Anda.</p>
    </div>
    <a href="<?= site_url('rekruter/lowongan/tambah') ?>" class="btn btn-primary btn-pill px-4">+ Buat Lowongan</a>
</div>

<?php if (empty($company['verified_at'])): ?>
    <div class="alert alert-warning mb-4">
        <strong>Perusahaan Belum Terverifikasi:</strong> Anda tetap dapat menyusun lowongan, namun seluruh lowongan akan disimpan sebagai <strong>Draf</strong> dan belum masuk deck pelamar sampai diverifikasi admin.
    </div>
<?php endif; ?>

<div class="jc-card p-3 mb-4">
    <form action="<?= site_url('rekruter/lowongan') ?>" method="get" class="row g-2 align-items-end">
        <div class="col-md-4">
            <label for="status" class="form-label small fw-semibold">Saring Status Lowongan</label>
            <select id="status" name="status" class="form-select">
                <option value="">Semua Status</option>
                <option value="published" <?= $statusFilter === 'published' ? 'selected' : '' ?>>Tayang</option>
                <option value="draft" <?= $statusFilter === 'draft' ? 'selected' : '' ?>>Draf</option>
                <option value="archived" <?= $statusFilter === 'archived' ? 'selected' : '' ?>>Diarsipkan</option>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">Terapkan</button>
        </div>
    </form>
</div>

<div class="jc-card p-3 p-sm-4">
    <?php if (empty($jobs)): ?>
        <div class="text-center py-4">
            <p class="text-muted small mb-3">Belum ada lowongan. Klik tombol "Buat Lowongan" untuk mulai menambahkan.</p>
            <a href="<?= site_url('rekruter/lowongan/tambah') ?>" class="btn btn-primary btn-sm btn-pill">+ Buat Lowongan</a>
        </div>
    <?php else: ?>
        <div class="jc-nested-list">
            <?php foreach ($jobs as $job): ?>
                <?php
                $badgeClass = match ($job['status']) {
                    'published' => 'bg-success',
                    'archived'  => 'bg-secondary',
                    default     => 'bg-warning',
                };
                ?>
                <div class="jc-nested-item align-items-start">
                    <div class="min-w-0 flex-grow-1">
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                            <span class="fw-semibold text-break" style="color: var(--jc-text);"><?= esc($job['title']) ?></span>
                            <span class="badge <?= esc($badgeClass) ?>"><?= esc(jc_label('job_status', $job['status'])) ?></span>
                        </div>
                        <div class="d-flex flex-wrap align-items-center gap-3 mt-1">
                            <span class="jc-meta-inline">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                <span><?= esc($job['district']) ?>, <?= esc($job['city']) ?></span>
                            </span>
                            <span class="jc-meta-inline">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg>
                                <span><?= esc(jc_label('work_mode', $job['work_mode'])) ?></span>
                            </span>
                            <span class="jc-meta-inline">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7z"/></svg>
                                <span><?= esc($job['category_name'] ?? '-') ?> &middot; <?= esc($job['skills_count']) ?> keterampilan</span>
                            </span>
                        </div>
                        <div class="text-muted small mt-1">
                            <?= esc(jc_format_rupiah($job['salary_min'] !== null ? (int) $job['salary_min'] : null, $job['salary_max'] !== null ? (int) $job['salary_max'] : null)) ?>
                            &middot; Jam: <?= esc(jc_label('work_hours', $job['work_hours'])) ?>
                            &middot; Tempo: <?= esc(jc_label('env_pace', $job['env_pace'])) ?>
                            &middot; Lembur: <?= esc(jc_label('overtime', $job['overtime_expectation'])) ?>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <?php if ($job['status'] === 'published' && ! empty($company['verified_at'])): ?>
                            <a href="<?= site_url('rekruter/deck/' . $job['id']) ?>" class="btn btn-primary btn-sm">Deck Kandidat</a>
                        <?php endif; ?>
                        <a href="<?= site_url('rekruter/lowongan/' . $job['id'] . '/ubah') ?>" class="btn btn-outline-secondary btn-sm">Ubah</a>
                        <?php if ($job['status'] !== 'archived'): ?>
                            <form action="<?= site_url('rekruter/lowongan/' . $job['id'] . '/arsipkan') ?>" method="post" class="d-inline" onsubmit="return confirm('Arsipkan lowongan <?= esc($job['title'], 'js') ?>? Lowongan tidak akan dihapus permanen agar riwayat lamaran tetap utuh.');">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-outline-danger btn-sm">Arsipkan</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
