<?php
/**
 * Komponen Progress Bar & Vertical Stepper untuk tahapan seleksi lamaran.
 *
 * @var string $currentStatus
 */
$stages = [
    ['key' => 'baru',        'label' => 'Lamaran Terbentuk', 'desc' => 'Mutual match dua arah tercatat otomatis'],
    ['key' => 'penyaringan', 'label' => 'Penyaringan',       'desc' => 'Rekruter meninjau profil dan kecocokan'],
    ['key' => 'wawancara',   'label' => 'Wawancara',         'desc' => 'Sesi evaluasi langsung dengan tim'],
    ['key' => 'penawaran',   'label' => 'Penawaran',         'desc' => 'Penawaran kerja resmi disampaikan'],
    ['key' => 'diterima',    'label' => 'Diterima',          'desc' => 'Kandidat resmi diterima bergabung'],
];

$stageKeys = array_column($stages, 'key');
$isNegativeEnd = in_array($currentStatus, ['ditolak', 'dibatalkan'], true);
$activeIndex = array_search($currentStatus, $stageKeys, true);
if ($activeIndex === false) {
    $activeIndex = -1;
}

$progressPct = match ($currentStatus) {
    'baru'        => 20,
    'penyaringan' => 40,
    'wawancara'   => 60,
    'penawaran'   => 80,
    'diterima'    => 100,
    default       => 100,
};
?>
<div class="mb-3">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <span class="small fw-semibold" style="color: var(--jc-text);">Progres Tahapan Seleksi</span>
        <span class="badge <?= esc(jc_status_badge_class($currentStatus)) ?>">
            <?= esc(jc_label('application_status', $currentStatus)) ?>
        </span>
    </div>
    <div class="progress" style="height: 8px;" aria-label="Progres tahapan seleksi">
        <div
            class="progress-bar <?= $isNegativeEnd ? 'bg-secondary' : ($currentStatus === 'diterima' ? 'bg-success' : 'bg-primary') ?>"
            role="progressbar"
            style="width: <?= esc($progressPct) ?>%;"
            aria-valuenow="<?= esc($progressPct) ?>"
            aria-valuemin="0"
            aria-valuemax="100"
        ></div>
    </div>
</div>

<ol class="jc-stepper">
    <?php foreach ($stages as $idx => $stage): ?>
        <?php
        if ($isNegativeEnd) {
            $state = 'is-pending';
        } elseif ($currentStatus === 'diterima' || $idx < $activeIndex) {
            $state = 'is-done';
        } elseif ($idx === $activeIndex) {
            $state = 'is-active';
        } else {
            $state = 'is-pending';
        }
        ?>
        <li class="jc-stepper-item <?= esc($state) ?>">
            <span class="jc-stepper-node" aria-hidden="true">
                <?php if ($state === 'is-done'): ?>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                <?php else: ?>
                    <?= esc($idx + 1) ?>
                <?php endif; ?>
            </span>
            <div class="jc-stepper-content">
                <div class="d-flex align-items-center justify-content-between gap-2">
                    <span class="jc-stepper-title"><?= esc($stage['label']) ?></span>
                    <?php if ($state === 'is-active'): ?>
                        <span class="badge bg-primary">Tahap Saat Ini</span>
                    <?php elseif ($state === 'is-done' && $idx === count($stages) - 1): ?>
                        <span class="badge bg-success">Selesai</span>
                    <?php endif; ?>
                </div>
                <div class="jc-stepper-desc"><?= esc($stage['desc']) ?></div>
            </div>
        </li>
    <?php endforeach; ?>

    <?php if ($isNegativeEnd): ?>
        <li class="jc-stepper-item is-danger">
            <span class="jc-stepper-node" aria-hidden="true">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </span>
            <div class="jc-stepper-content">
                <div class="d-flex align-items-center justify-content-between gap-2">
                    <span class="jc-stepper-title"><?= esc(jc_label('application_status', $currentStatus)) ?></span>
                    <span class="badge <?= esc(jc_status_badge_class($currentStatus)) ?>">Status Akhir</span>
                </div>
                <div class="jc-stepper-desc">
                    <?= $currentStatus === 'ditolak'
                        ? 'Proses seleksi dihentikan oleh rekruter. Lihat catatan pada riwayat di bawah.'
                        : 'Lamaran dibatalkan oleh pelamar sebelum mencapai keputusan akhir.' ?>
                </div>
            </div>
        </li>
    <?php endif; ?>
</ol>
