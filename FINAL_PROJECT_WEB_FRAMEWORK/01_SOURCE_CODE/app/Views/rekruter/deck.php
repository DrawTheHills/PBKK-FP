<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="jc-page-header">
    <div>
        <h1 class="jc-page-title">Deck Kandidat — <?= esc($company['name']) ?></h1>
        <p class="jc-page-subtitle">Saring kandidat terurut dari skor kecocokan tertinggi untuk lowongan tayang Anda.</p>
    </div>

    <?php if (! empty($publishedJobs)): ?>
        <div class="d-flex flex-wrap align-items-center gap-2 w-100 w-lg-auto" style="max-width: 360px;">
            <label for="job-switcher" class="small fw-semibold mb-0">Pilih Lowongan:</label>
            <select id="job-switcher" class="form-select flex-grow-1" onchange="if (this.value) window.location.href = this.value;">
                <?php foreach ($publishedJobs as $job): ?>
                    <option value="<?= site_url('rekruter/deck/' . $job['id']) ?>" <?= ($activeJob && (int) $activeJob['id'] === (int) $job['id']) ? 'selected' : '' ?>>
                        <?= esc($job['title']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    <?php endif; ?>
</div>

<?php if (empty($company['verified_at'])): ?>
    <div class="jc-card p-5 text-center">
        <span class="badge bg-warning mb-3 px-3 py-2">Menunggu Verifikasi</span>
        <h2 class="h5 fw-bold mb-2">Perusahaan Menunggu Verifikasi Admin</h2>
        <p class="text-muted small mb-4">Deck kandidat baru dapat digunakan setelah perusahaan diverifikasi admin dan memiliki lowongan berstatus Tayang.</p>
        <a href="<?= site_url('rekruter/perusahaan') ?>" class="btn btn-primary btn-pill px-4">Lihat Profil Perusahaan</a>
    </div>
<?php elseif ($activeJob === null): ?>
    <div class="jc-card p-5 text-center">
        <div class="jc-feature-icon mx-auto" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg>
        </div>
        <h2 class="h5 fw-bold mb-2">Belum Ada Lowongan Tayang</h2>
        <p class="text-muted small mb-4">Terbitkan minimal satu lowongan terlebih dahulu untuk mulai menyaring kandidat melalui deck.</p>
        <a href="<?= site_url('rekruter/lowongan/tambah') ?>" class="btn btn-primary btn-pill px-4">+ Buat Lowongan Baru</a>
    </div>
<?php else: ?>
    <div class="text-center mb-3">
        <span class="badge bg-info px-3 py-2 text-wrap">
            Menyaring kandidat untuk: <strong><?= esc($activeJob['title']) ?></strong>
        </span>
    </div>

    <?= view('components/swipe_deck', [
        'actorRole'     => $actorRole,
        'cardsEndpoint' => $cardsEndpoint,
        'swipeEndpoint' => $swipeEndpoint,
        'matchListUrl'  => $matchListUrl,
    ]) ?>
<?php endif; ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<?php if (! empty($company['verified_at']) && $activeJob !== null): ?>
    <script src="<?= base_url('assets/js/swipe.js') ?>"></script>
<?php endif; ?>
<?= $this->endSection() ?>
