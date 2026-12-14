<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= esc(csrf_hash()) ?>">
    <meta name="csrf-header" content="<?= esc(csrf_header()) ?>">
    <title><?= esc($title ?? 'JobConnect') ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/bootstrap/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>
<body>
<?php
$userId   = session()->get('user_id');
$userName = (string) (session()->get('user_name') ?? '');
$userRole = session()->get('user_role');
$uriPath  = trim(service('uri')->getPath(), '/');

$navItems = match ($userRole) {
    'candidate' => [
        ['label' => 'Dashboard', 'url' => 'pelamar/dashboard', 'match' => 'pelamar/dashboard', 'icon' => 'grid'],
        ['label' => 'Deck',      'url' => 'pelamar/deck',      'match' => 'pelamar/deck',      'icon' => 'layers'],
        ['label' => 'Match',     'url' => 'pelamar/match',     'match' => 'pelamar/match',     'icon' => 'sparkles'],
        ['label' => 'Lamaran',   'url' => 'pelamar/lamaran',   'match' => 'pelamar/lamaran',   'icon' => 'briefcase'],
        ['label' => 'Profil',    'url' => 'pelamar/profil',    'match' => 'pelamar/profil',    'icon' => 'user'],
    ],
    'recruiter' => [
        ['label' => 'Dashboard',     'url' => 'rekruter/dashboard',  'match' => 'rekruter/dashboard',  'icon' => 'grid'],
        ['label' => 'Perusahaan',    'url' => 'rekruter/perusahaan', 'match' => 'rekruter/perusahaan', 'icon' => 'building'],
        ['label' => 'Lowongan',      'url' => 'rekruter/lowongan',   'match' => 'rekruter/lowongan',   'icon' => 'briefcase'],
        ['label' => 'Deck Kandidat', 'url' => 'rekruter/deck',       'match' => 'rekruter/deck',       'icon' => 'layers'],
        ['label' => 'Match',         'url' => 'rekruter/match',      'match' => 'rekruter/match',      'icon' => 'sparkles'],
        ['label' => 'Lamaran',       'url' => 'rekruter/lamaran',    'match' => 'rekruter/lamaran',    'icon' => 'clipboard'],
        ['label' => 'Laporan',       'url' => 'rekruter/laporan',    'match' => 'rekruter/laporan',    'icon' => 'chart'],
    ],
    'admin' => [
        ['label' => 'Dashboard',    'url' => 'admin/dashboard',    'match' => 'admin/dashboard',    'icon' => 'grid'],
        ['label' => 'Pengguna',     'url' => 'admin/pengguna',     'match' => 'admin/pengguna',     'icon' => 'users'],
        ['label' => 'Perusahaan',   'url' => 'admin/perusahaan',   'match' => 'admin/perusahaan',   'icon' => 'building'],
        ['label' => 'Kategori',     'url' => 'admin/kategori',     'match' => 'admin/kategori',     'icon' => 'folder'],
        ['label' => 'Keterampilan', 'url' => 'admin/keterampilan', 'match' => 'admin/keterampilan', 'icon' => 'tag'],
    ],
    default => [],
};

$roleBadge = match ($userRole) {
    'candidate' => 'Pelamar',
    'recruiter' => 'Rekruter',
    'admin'     => 'Admin',
    default     => '',
};

$initials = 'JC';
if ($userName !== '') {
    $parts = preg_split('/\s+/', trim($userName));
    $initials = strtoupper(substr($parts[0] ?? 'J', 0, 1) . substr($parts[1] ?? '', 0, 1));
}

$renderNavIcon = static function (string $name): string {
    return match ($name) {
        'grid' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>',
        'layers' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 12 12 17 22 12"/><polyline points="2 17 12 22 22 17"/></svg>',
        'sparkles' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9L12 3z"/></svg>',
        'briefcase' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg>',
        'user' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>',
        'building' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 21h18"/><path d="M5 21V7l7-4 7 4v14"/><path d="M9 9h1"/><path d="M14 9h1"/><path d="M9 13h1"/><path d="M14 13h1"/></svg>',
        'clipboard' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="4" width="16" height="18" rx="2"/><path d="M9 4V2h6v2"/><path d="M9 11h6"/><path d="M9 15h4"/></svg>',
        'chart' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3v18h18"/><rect x="7" y="12" width="3" height="6" rx="1"/><rect x="12" y="8" width="3" height="10" rx="1"/><rect x="17" y="5" width="3" height="13" rx="1"/></svg>',
        'users' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8" r="3.5"/><path d="M2 20c0-3.3 3.1-6 7-6s7 2.7 7 6"/><circle cx="17" cy="9" r="2.5"/></svg>',
        'folder' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7z"/></svg>',
        'tag' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><circle cx="7" cy="7" r="1.5"/></svg>',
        default => '',
    };
};
?>
<a href="#main-content" class="visually-hidden-focusable jc-skip-link">Lewati ke konten utama</a>

<!-- Top Navbar Putih Bersih dengan Menu Pill Lembut -->
<header class="sticky-top jc-top-navbar">
    <nav class="navbar navbar-expand-lg py-2" aria-label="Navigasi utama">
        <div class="container" style="max-width: 1180px;">
            <a class="jc-brand" href="<?= site_url('/') ?>">
                <span class="jc-brand-mark" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 12.5L10 16.5L18 8.5"/>
                    </svg>
                </span>
                <span>JobConnect</span>
            </a>

            <?php if ($userId): ?>
                <button
                    class="jc-navbar-toggler d-lg-none"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#mainNavbar"
                    aria-controls="mainNavbar"
                    aria-expanded="false"
                    aria-label="Buka menu navigasi"
                >
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                </button>

                <div class="collapse navbar-collapse" id="mainNavbar">
                    <ul class="navbar-nav mx-lg-auto my-2 my-lg-0 gap-1">
                        <?php foreach ($navItems as $item): ?>
                            <?php $isActive = $uriPath === $item['match'] || str_starts_with($uriPath, $item['match'] . '/'); ?>
                            <li class="nav-item">
                                <a
                                    class="nav-link jc-pill-nav-link rounded-pill <?= $isActive ? 'active' : '' ?>"
                                    href="<?= site_url($item['url']) ?>"
                                    <?= $isActive ? 'aria-current="page"' : '' ?>
                                >
                                    <?= $renderNavIcon($item['icon']) ?>
                                    <span><?= esc($item['label']) ?></span>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                    <div class="d-flex flex-wrap align-items-center gap-2 pt-2 pt-lg-0 border-top border-lg-0" style="border-color: var(--jc-border-soft) !important;">
                        <span class="jc-user-pill">
                            <span class="jc-user-initials" aria-hidden="true"><?= esc($initials) ?></span>
                            <span class="fw-semibold"><?= esc($userName) ?></span>
                            <span class="badge bg-primary"><?= esc($roleBadge) ?></span>
                        </span>
                        <form action="<?= site_url('keluar') ?>" method="post" class="m-0">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-outline-secondary btn-sm btn-pill px-3">Keluar</button>
                        </form>
                    </div>
                </div>
            <?php else: ?>
                <div class="d-flex align-items-center gap-2">
                    <a href="<?= site_url('masuk') ?>" class="btn btn-outline-secondary btn-sm btn-pill px-3">Masuk</a>
                    <a href="<?= site_url('daftar') ?>" class="btn btn-primary btn-sm btn-pill px-4">Daftar</a>
                </div>
            <?php endif; ?>
        </div>
    </nav>
</header>

<main id="main-content" class="jc-main">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <?= esc(session()->getFlashdata('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('warning')): ?>
        <div class="alert alert-warning alert-dismissible fade show mb-4" role="alert">
            <?= esc(session()->getFlashdata('warning')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <?= esc(session()->getFlashdata('error')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    <?php endif; ?>

    <?php $errors = session()->getFlashdata('errors'); ?>
    <?php if (is_array($errors) && ! empty($errors)): ?>
        <div class="alert alert-danger mb-4" role="alert">
            <strong>Periksa kembali masukan Anda:</strong>
            <ul class="mb-0 mt-1">
                <?php foreach ($errors as $err): ?>
                    <li><?= esc($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?= $this->renderSection('content') ?>
</main>

<footer class="jc-footer mt-auto">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2" style="max-width: 1180px;">
        <span><strong style="color: var(--jc-text);">JobConnect</strong> &copy; <?= date('Y') ?> — Lowongan yang cocok dengan cara Anda bekerja.</span>
        <span>Berjalan 100% lokal &middot; Bootstrap 5.3.3</span>
    </div>
</footer>

<script src="<?= base_url('assets/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
