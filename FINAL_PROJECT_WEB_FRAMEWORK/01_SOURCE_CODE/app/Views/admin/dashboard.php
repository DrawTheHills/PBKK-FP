<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="jc-page-header">
    <div>
        <h1 class="jc-page-title">Dashboard Admin</h1>
        <p class="jc-page-subtitle">Ringkasan kesehatan platform, pengguna per peran, verifikasi perusahaan, dan sebaran lowongan.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="<?= site_url('uji-skor') ?>" class="btn btn-outline-secondary">Uji Mesin Skor</a>
        <a href="<?= site_url('admin/perusahaan') ?>" class="btn btn-primary btn-pill px-4">Verifikasi Perusahaan</a>
    </div>
</div>

<!-- Bento Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-xl-2">
        <div class="jc-stat-card">
            <div class="jc-stat-head">
                <span class="jc-stat-label">Total Pengguna</span>
                <span class="jc-stat-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="3.5"/><path d="M2 20c0-3.3 3.1-6 7-6s7 2.7 7 6"/></svg>
                </span>
            </div>
            <div class="jc-stat-value"><?= esc($stats['total_users']) ?></div>
            <div class="jc-stat-meta">Nonaktif: <?= esc($stats['inactive_count']) ?></div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="jc-stat-card">
            <div class="jc-stat-head">
                <span class="jc-stat-label">Pelamar</span>
                <span class="jc-stat-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
                </span>
            </div>
            <div class="jc-stat-value"><?= esc($stats['candidate_count']) ?></div>
            <div class="jc-stat-meta">Akun pencari kerja</div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="jc-stat-card">
            <div class="jc-stat-head">
                <span class="jc-stat-label">Rekruter</span>
                <span class="jc-stat-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg>
                </span>
            </div>
            <div class="jc-stat-value"><?= esc($stats['recruiter_count']) ?></div>
            <div class="jc-stat-meta">Akun HRD perusahaan</div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="jc-stat-card">
            <div class="jc-stat-head">
                <span class="jc-stat-label">Admin</span>
                <span class="jc-stat-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                </span>
            </div>
            <div class="jc-stat-value"><?= esc($stats['admin_count']) ?></div>
            <div class="jc-stat-meta">Pengelola platform</div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="jc-stat-card">
            <div class="jc-stat-head">
                <span class="jc-stat-label">Perusahaan</span>
                <span class="jc-stat-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"/><path d="M5 21V7l7-4 7 4v14"/></svg>
                </span>
            </div>
            <div class="jc-stat-value"><?= esc($stats['verified_companies']) ?></div>
            <div class="jc-stat-meta">Terverifikasi &middot; Belum: <?= esc($stats['unverified_companies']) ?></div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="jc-stat-card">
            <div class="jc-stat-head">
                <span class="jc-stat-label">Total Match</span>
                <span class="jc-stat-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9L12 3z"/></svg>
                </span>
            </div>
            <div class="jc-stat-value"><?= esc($stats['total_matches']) ?></div>
            <div class="jc-stat-meta">Diterima: <?= esc($stats['accepted_applications']) ?></div>
        </div>
    </div>
</div>

<!-- Bento Container: Nested Item Cards -->
<div class="jc-card">
    <div class="jc-card-header">
        <div>
            <h2 class="h6 fw-bold mb-0">Jumlah Lowongan per Kategori</h2>
            <p class="text-muted small mb-0">Sebaran seluruh lowongan dan lowongan aktif berdasarkan kategori.</p>
        </div>
        <a href="<?= site_url('admin/kategori') ?>" class="btn btn-outline-secondary btn-sm">Kelola Kategori</a>
    </div>
    <div class="jc-card-body">
        <?php if (empty($jobsPerCategory)): ?>
            <div class="text-center text-muted small py-4">Belum ada kategori lowongan terdaftar.</div>
        <?php else: ?>
            <div class="jc-nested-list">
                <?php foreach ($jobsPerCategory as $row): ?>
                    <div class="jc-nested-item">
                        <div class="d-flex align-items-center gap-2 min-w-0">
                            <span class="jc-stat-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7z"/></svg>
                            </span>
                            <span class="fw-semibold text-break" style="color: var(--jc-text);"><?= esc($row['name']) ?></span>
                        </div>
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <span class="badge bg-secondary">Total: <?= esc($row['total_jobs']) ?></span>
                            <span class="badge bg-success">Tayang: <?= esc((int) ($row['published_jobs'] ?? 0)) ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
