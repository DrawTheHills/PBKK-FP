<?php
/**
 * Komponen reusable deck kartu swipe dua arah (T064, T066, T067, T071).
 * Dilengkapi efek tumpukan kartu (card stack), header pastel + avatar bulat,
 * stempel overlay SUKA/LEWATI miring, tombol aksi besar >= 48px, serta
 * Bootstrap Modal perayaan Mutual Match.
 *
 * @var string $actorRole     'candidate' | 'recruiter'
 * @var string $cardsEndpoint URL GET JSON daftar kartu
 * @var string $swipeEndpoint URL POST keputusan swipe
 * @var string $matchListUrl  URL halaman daftar match
 */
$applicationListUrl = $actorRole === 'candidate' ? site_url('pelamar/lamaran') : site_url('rekruter/lamaran');
?>
<div
    id="jc-deck-app"
    class="jc-deck-shell"
    data-role="<?= esc($actorRole) ?>"
    data-cards-url="<?= esc($cardsEndpoint) ?>"
    data-swipe-url="<?= esc($swipeEndpoint) ?>"
    data-match-url="<?= esc($matchListUrl) ?>"
    data-application-base-url="<?= esc($applicationListUrl) ?>"
>
    <div id="deck-feedback" class="alert alert-danger d-none mb-3" role="alert"></div>

    <div id="deck-match-banner" class="alert alert-success d-none mb-3" role="status">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <strong class="d-block">Selamat, Anda Match!</strong>
                <span id="deck-match-text" class="small"></span>
            </div>
            <a href="<?= esc($matchListUrl) ?>" class="btn btn-success btn-sm btn-pill">Lihat Daftar Match</a>
        </div>
    </div>

    <div id="deck-loading" class="jc-card p-5 text-center">
        <div class="spinner-border mb-3" style="color: var(--jc-primary);" role="status" aria-hidden="true"></div>
        <div class="fw-bold">Menyiapkan kartu terbaik untuk Anda...</div>
        <div class="text-muted small mt-1">Menghitung skor kualifikasi dan 7 dimensi kebiasaan kerja.</div>
    </div>

    <div id="deck-stage-wrap" class="d-none">
        <div class="d-flex justify-content-between align-items-center mb-2 px-1">
            <span class="badge bg-primary" id="deck-counter">Memuat...</span>
            <span class="text-muted small d-none d-sm-inline">Keyboard: &larr; Lewati &middot; Suka &rarr;</span>
        </div>

        <div class="jc-swipe-stage" id="deck-stage">
            <!-- Efek Tumpukan Kartu (Card Stack) di belakang kartu aktif -->
            <div class="jc-stack-layer jc-stack-layer-back" id="stack-layer-back" aria-hidden="true"></div>
            <div class="jc-stack-layer jc-stack-layer-mid" id="stack-layer-mid" aria-hidden="true"></div>

            <article class="jc-swipe-card" id="swipe-card" tabindex="0" aria-label="Kartu deck aktif">
                <!-- Stempel Overlay SUKA & LEWATI -->
                <div class="jc-swipe-stamp jc-stamp-like" id="stamp-like">SUKA</div>
                <div class="jc-swipe-stamp jc-stamp-pass" id="stamp-pass">LEWATI</div>

                <!-- Header Pastel Kartu -->
                <div class="jc-swipe-card-header">
                    <div class="d-flex align-items-start justify-content-between gap-2 mb-3">
                        <div class="d-flex flex-wrap align-items-center gap-1">
                            <span id="card-category" class="badge bg-light"></span>
                            <span id="card-mode" class="badge bg-primary"></span>
                        </div>
                        <div id="card-score-badge" class="jc-score-badge jc-score-high flex-shrink-0" aria-label="Skor kecocokan">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2l2.9 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l7.1-1.01L12 2z"/></svg>
                            <span id="card-score-val" class="fs-5 fw-bold">0</span>
                            <span style="font-size: 0.72rem; font-weight: 700;">/100</span>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-3">
                        <img id="card-avatar" src="" alt="" class="jc-card-avatar-img d-none">
                        <span id="card-avatar-fallback" class="jc-card-avatar-ring" aria-hidden="true">JC</span>
                        <div class="min-w-0">
                            <h2 id="card-title" class="h5 fw-bold mb-1 text-break"></h2>
                            <div id="card-subtitle" class="text-muted small fw-medium text-break"></div>
                        </div>
                    </div>
                </div>

                <!-- Isi Kartu -->
                <div class="p-3 p-sm-4">
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <span class="jc-swipe-meta-chip">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            <span id="card-location"></span>
                        </span>
                        <span class="jc-swipe-meta-chip">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v10"/><path d="M15 9.5a2.5 2.5 0 0 0-2.5-2h-1a2 2 0 0 0 0 4h2a2 2 0 0 1 0 4h-2a2.5 2.5 0 0 1-2.5-2"/></svg>
                            <span id="card-salary"></span>
                        </span>
                    </div>

                    <p id="card-description" class="small text-muted mb-3" style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;"></p>

                    <div id="card-skills-wrap" class="d-flex flex-wrap gap-1 mb-3"></div>

                    <div class="mb-3 pt-3 border-top" style="border-color: var(--jc-border-soft) !important;">
                        <div class="small fw-bold text-uppercase text-muted mb-2" style="letter-spacing: 0.05em; font-size: 0.72rem;">Kenapa Cocok untuk Anda</div>
                        <div id="card-reasons" class="d-grid gap-2"></div>
                    </div>

                    <div class="d-grid">
                        <button type="button" class="btn btn-outline-primary btn-sm btn-pill" id="btn-show-breakdown" data-bs-toggle="modal" data-bs-target="#scoreBreakdownModal">
                            Lihat Rincian Lengkap 10 Dimensi
                        </button>
                    </div>
                </div>
            </article>
        </div>

        <!-- Tombol Aksi Bawah Besar & Nyaman (>= 56px) -->
        <div class="jc-swipe-actions d-flex justify-content-center gap-3 mt-3">
            <button type="button" id="btn-pass" class="btn jc-btn-pass" aria-label="Lewati kartu ini">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                <span>Lewati</span>
            </button>
            <button type="button" id="btn-like" class="btn jc-btn-like" aria-label="Suka kartu ini">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                <span>Suka</span>
            </button>
        </div>
    </div>

    <div id="deck-empty-state" class="jc-card p-4 p-md-5 text-center d-none">
        <div class="jc-feature-icon mx-auto mb-3" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 12 12 17 22 12"/><polyline points="2 17 12 22 22 17"/></svg>
        </div>
        <h2 class="h5 fw-bold mb-2">Deck Saat Ini Sudah Habis</h2>
        <?php if ($actorRole === 'candidate'): ?>
            <p class="text-muted small mb-4">
                Semua lowongan yang lolos penyaringan profil Anda telah Anda tinjau. Anda dapat melonggarkan batas waktu komute atau memperluas kategori minat untuk menemukan lebih banyak kecocokan.
            </p>
            <div class="d-flex flex-wrap justify-content-center gap-2">
                <a href="<?= site_url('pelamar/profil') ?>" class="btn btn-primary btn-pill px-4">Perbarui Profil &amp; Kebiasaan</a>
                <a href="<?= site_url('pelamar/match') ?>" class="btn btn-outline-secondary btn-pill px-4">Lihat Daftar Match</a>
            </div>
        <?php else: ?>
            <p class="text-muted small mb-4">
                Seluruh kandidat yang cocok dan memenuhi syarat untuk lowongan ini sudah Anda tinjau. Coba pilih lowongan tayang lain atau tindak lanjuti daftar Match yang sudah terbentuk.
            </p>
            <div class="d-flex flex-wrap justify-content-center gap-2">
                <a href="<?= site_url('rekruter/lowongan') ?>" class="btn btn-primary btn-pill px-4">Kelola Lowongan</a>
                <a href="<?= site_url('rekruter/match') ?>" class="btn btn-outline-secondary btn-pill px-4">Lihat Daftar Match</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Perayaan Mutual Match (100% SVG Lokal + Bootstrap Modal) -->
<div class="modal fade" id="matchCelebrationModal" tabindex="-1" aria-labelledby="matchCelebrationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="jc-match-modal-hero">
                <div class="d-flex justify-content-end mb-1">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="mb-3" aria-hidden="true">
                    <svg width="96" height="96" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="50" cy="50" r="42" fill="#FFFFFF" stroke="#A7F3D0" stroke-width="3"/>
                        <circle cx="20" cy="24" r="4.5" fill="#F59E0B"/>
                        <circle cx="82" cy="26" r="4" fill="#4F46E5"/>
                        <circle cx="16" cy="72" r="3.5" fill="#F43F5E"/>
                        <circle cx="84" cy="70" r="5" fill="#10B981"/>
                        <path d="M50 72C50 72 28 57.5 28 42.5C28 35.5 33.4 30 40.2 30C44.5 30 48.2 32.3 50 35.7C51.8 32.3 55.5 30 59.8 30C66.6 30 72 35.5 72 42.5C72 57.5 50 72 50 72Z" fill="#ECFDF5" stroke="#047857" stroke-width="3" stroke-linejoin="round"/>
                        <path d="M42.5 49.5L47.8 54.8L58.5 43.2" stroke="#047857" stroke-width="3.6" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <span class="badge bg-success px-3 py-2 mb-2">Mutual Match Terbentuk</span>
                <h3 class="h4 fw-bold mb-1" id="matchCelebrationModalLabel">Selamat, Anda Match!</h3>
                <p class="text-muted small mb-0" id="match-modal-message">Kedua pihak sama-sama tertarik dan lamaran otomatis tercatat.</p>
            </div>
            <div class="modal-body text-center p-4">
                <div class="p-3 rounded-4 mb-3" style="background-color: var(--jc-surface-subtle); border: 1px solid var(--jc-border);">
                    <div class="fw-bold fs-5 mb-1" id="match-modal-title" style="color: var(--jc-text);">-</div>
                    <div class="text-muted small mb-3" id="match-modal-subtitle">-</div>
                    <div class="jc-match-score-pill">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2l2.9 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l7.1-1.01L12 2z"/></svg>
                        <span>Skor Kecocokan: <span id="match-modal-score">0</span>/100</span>
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <a href="<?= esc($applicationListUrl) ?>" id="match-modal-application-link" class="btn btn-primary btn-pill">
                        Lihat Detail Lamaran
                    </a>
                    <a href="<?= esc($matchListUrl) ?>" id="match-modal-list-link" class="btn btn-outline-primary btn-pill">
                        Buka Daftar Match
                    </a>
                    <button type="button" class="btn btn-outline-secondary btn-pill" data-bs-dismiss="modal">
                        Lanjut Jelajahi Deck
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Rincian Lengkap 10 Dimensi (Pasal III.2) -->
<div class="modal fade" id="scoreBreakdownModal" tabindex="-1" aria-labelledby="scoreBreakdownModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h3 class="modal-title h5 fw-bold" id="scoreBreakdownModalLabel">Rincian Skor Kecocokan</h3>
                    <div id="modal-card-subtitle" class="text-muted small"></div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="d-flex flex-wrap justify-content-between align-items-center p-3 rounded-4 mb-3" style="background-color: var(--jc-surface-subtle); border: 1px solid var(--jc-border-soft);">
                    <div>
                        <div class="text-muted small">Skor Total</div>
                        <div class="fs-3 fw-bold" style="color: var(--jc-text);"><span id="modal-score-val">0</span> <span class="fs-6 text-muted fw-normal">/ 100</span></div>
                    </div>
                    <span class="badge bg-primary">40% Kualifikasi &middot; 60% Kebiasaan Kerja</span>
                </div>

                <div class="mb-3">
                    <div class="small fw-semibold text-muted mb-1">Deskripsi Lengkap</div>
                    <p id="modal-description" class="small mb-0"></p>
                </div>

                <div class="table-responsive">
                    <table class="table table-sm table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Dimensi</th>
                                <th class="text-center">Poin</th>
                                <th>Alasan</th>
                            </tr>
                        </thead>
                        <tbody id="modal-breakdown-body"></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary btn-sm btn-pill" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
