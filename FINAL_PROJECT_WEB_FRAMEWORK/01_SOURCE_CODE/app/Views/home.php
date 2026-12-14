<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center py-2 py-md-4">
    <div class="col-lg-11 col-xl-10">
        <div class="jc-hero-card p-4 p-md-5 text-center mb-4">
            <span class="badge bg-primary mb-3 px-3 py-2">Pencocokan Berbasis Kebiasaan Kerja</span>
            <h1 class="display-6 fw-bold mb-3 mx-auto" style="max-width: 780px;">
                Lowongan yang cocok dengan cara Anda bekerja, bukan hanya dengan CV Anda
            </h1>
            <p class="text-muted mb-4 mx-auto" style="max-width: 640px; font-size: 1.05rem;">
                JobConnect mempertemukan pelamar dan perusahaan melalui swipe dua arah dengan skor kecocokan transparan: 40% kualifikasi dan 60% kebiasaan kerja.
            </p>
            <div class="d-flex flex-wrap justify-content-center gap-2">
                <?php if (! empty($dashboardPath)): ?>
                    <a href="<?= esc($dashboardPath) ?>" class="btn btn-primary btn-pill px-4">Buka Dashboard Saya</a>
                <?php else: ?>
                    <a href="<?= site_url('daftar') ?>" class="btn btn-primary btn-pill px-4">Daftar Sekarang</a>
                    <a href="<?= site_url('masuk') ?>" class="btn btn-outline-secondary btn-pill px-4">Masuk ke Akun</a>
                <?php endif; ?>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-md-4">
                <div class="jc-card p-4 h-100">
                    <div class="jc-feature-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 15"/></svg>
                    </div>
                    <h2 class="h6 fw-bold mb-2">7 Dimensi Kebiasaan Kerja</h2>
                    <p class="text-muted small mb-0">
                        Jam produktif, mode kerja, gaya kerja, tempo lingkungan, toleransi lembur, gaya komunikasi, dan batas komute dibandingkan sejak awal.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="jc-card p-4 h-100">
                    <div class="jc-feature-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20V10"/><path d="M18 20V4"/><path d="M6 20v-4"/></svg>
                    </div>
                    <h2 class="h6 fw-bold mb-2">Skor Transparan 0–100</h2>
                    <p class="text-muted small mb-0">
                        Setiap kartu selalu menampilkan alasan pembandingan per dimensi sehingga pelamar maupun HRD memahami dasar kecocokannya.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="jc-card p-4 h-100">
                    <div class="jc-feature-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9L12 3z"/></svg>
                    </div>
                    <h2 class="h6 fw-bold mb-2">Mutual Match Dua Arah</h2>
                    <p class="text-muted small mb-0">
                        Lamaran hanya lahir ketika pelamar dan perusahaan sama-sama menyapu kanan, lalu dipantau pada lini masa seleksi yang jelas.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
