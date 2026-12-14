<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<?php
$exportQuery = http_build_query(array_filter([
    'tanggal_mulai'   => $startDate,
    'tanggal_selesai' => $endDate,
], static fn (string $v): bool => $v !== ''));
$exportUrl = site_url('rekruter/laporan/ekspor-csv') . ($exportQuery !== '' ? '?' . $exportQuery : '');
?>
<div class="jc-page-header">
    <div>
        <h1 class="jc-page-title">Laporan Corong Rekrutmen — <?= esc($company['name']) ?></h1>
        <p class="jc-page-subtitle">Pantau konversi tiap lowongan dari tayangan deck, minat pelamar, mutual match, lamaran, hingga diterima.</p>
    </div>
    <a href="<?= esc($exportUrl) ?>" class="btn btn-primary btn-pill px-4">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
        <span>Ekspor CSV</span>
    </a>
</div>

<div class="jc-card p-3 mb-4">
    <form action="<?= site_url('rekruter/laporan') ?>" method="get" class="row g-2 align-items-end">
        <div class="col-md-4">
            <label for="tanggal_mulai" class="form-label small fw-semibold">Tanggal Mulai</label>
            <input type="date" id="tanggal_mulai" name="tanggal_mulai" value="<?= esc($startDate) ?>" class="form-control">
        </div>
        <div class="col-md-4">
            <label for="tanggal_selesai" class="form-label small fw-semibold">Tanggal Selesai</label>
            <input type="date" id="tanggal_selesai" name="tanggal_selesai" value="<?= esc($endDate) ?>" class="form-control">
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-fill">Terapkan Filter</button>
            <?php if ($startDate !== '' || $endDate !== ''): ?>
                <a href="<?= site_url('rekruter/laporan') ?>" class="btn btn-outline-secondary">Reset</a>
            <?php endif; ?>
        </div>
    </form>
    <?php if ($startDate !== '' || $endDate !== ''): ?>
        <div class="form-text mt-2">
            Menampilkan aktivitas minat, match, lamaran, dan diterima pada periode:
            <strong><?= esc($startDate ?: 'Awal') ?></strong> s/d <strong><?= esc($endDate ?: 'Sekarang') ?></strong>.
            (Kolom Tayangan menampilkan total kumulatif <code>view_count</code> lowongan.)
        </div>
    <?php endif; ?>
</div>

<!-- Bento Funnel Stat Strip -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md">
        <div class="jc-stat-card">
            <div class="jc-stat-label mb-1">Tayangan</div>
            <div class="jc-stat-value mb-0"><?= esc($totals['view_count']) ?></div>
        </div>
    </div>
    <div class="col-6 col-md">
        <div class="jc-stat-card">
            <div class="jc-stat-label mb-1">Minat Pelamar</div>
            <div class="jc-stat-value mb-0"><?= esc($totals['minat']) ?></div>
        </div>
    </div>
    <div class="col-6 col-md">
        <div class="jc-stat-card">
            <div class="jc-stat-label mb-1">Match</div>
            <div class="jc-stat-value mb-0"><?= esc($totals['match_count']) ?></div>
        </div>
    </div>
    <div class="col-6 col-md">
        <div class="jc-stat-card">
            <div class="jc-stat-label mb-1">Lamaran</div>
            <div class="jc-stat-value mb-0"><?= esc($totals['lamaran']) ?></div>
        </div>
    </div>
    <div class="col-12 col-md">
        <div class="jc-stat-card">
            <div class="jc-stat-label mb-1">Diterima</div>
            <div class="jc-stat-value mb-0 text-success"><?= esc($totals['diterima']) ?></div>
        </div>
    </div>
</div>

<div class="jc-card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Judul Lowongan</th>
                    <th>Status</th>
                    <th class="text-center">Tayangan</th>
                    <th class="text-center">Minat</th>
                    <th class="text-center">Match</th>
                    <th class="text-center">Lamaran</th>
                    <th class="text-center">Diterima</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($rows)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada lowongan pada perusahaan Anda.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($rows as $row): ?>
                        <?php
                        $badgeClass = match ($row['status']) {
                            'published' => 'bg-success',
                            'archived'  => 'bg-secondary',
                            default     => 'bg-warning',
                        };
                        ?>
                        <tr>
                            <td>
                                <div class="fw-semibold"><?= esc($row['title']) ?></div>
                                <div class="text-muted small"><?= esc($row['category_name']) ?></div>
                            </td>
                            <td><span class="badge <?= esc($badgeClass) ?>"><?= esc(jc_label('job_status', (string) $row['status'])) ?></span></td>
                            <td class="text-center fw-semibold"><?= esc($row['view_count']) ?></td>
                            <td class="text-center fw-semibold"><?= esc($row['minat']) ?></td>
                            <td class="text-center fw-semibold"><?= esc($row['match_count']) ?></td>
                            <td class="text-center fw-semibold"><?= esc($row['lamaran']) ?></td>
                            <td class="text-center fw-bold text-success"><?= esc($row['diterima']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
            <?php if (! empty($rows)): ?>
                <tfoot class="fw-bold" style="background-color: var(--jc-surface-subtle);">
                    <tr>
                        <td colspan="2">Total Keseluruhan</td>
                        <td class="text-center"><?= esc($totals['view_count']) ?></td>
                        <td class="text-center"><?= esc($totals['minat']) ?></td>
                        <td class="text-center"><?= esc($totals['match_count']) ?></td>
                        <td class="text-center"><?= esc($totals['lamaran']) ?></td>
                        <td class="text-center text-success"><?= esc($totals['diterima']) ?></td>
                    </tr>
                </tfoot>
            <?php endif; ?>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
