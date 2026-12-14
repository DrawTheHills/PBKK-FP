<?php
/**
 * Komponen reusable rincian skor 10 dimensi (Pasal III.2).
 *
 * @var int $skor
 * @var list<array{dimensi: string, diperoleh: float|int, maksimum: int, alasan: string}> $rincian
 */
$badgeClass = $skor >= 75 ? 'bg-warning' : ($skor >= 50 ? 'bg-primary' : 'bg-secondary');

$kualifikasiDiperoleh = 0.0;
$kualifikasiMaks      = 0;
$kebiasaanDiperoleh   = 0.0;
$kebiasaanMaks        = 0;

foreach ($rincian as $idx => $item) {
    if ($idx < 3) {
        $kualifikasiDiperoleh += (float) $item['diperoleh'];
        $kualifikasiMaks      += (int) $item['maksimum'];
    } else {
        $kebiasaanDiperoleh += (float) $item['diperoleh'];
        $kebiasaanMaks      += (int) $item['maksimum'];
    }
}
?>
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 p-3 rounded-4 mb-4" style="background: linear-gradient(135deg, #eef2ff 0%, #f8fafc 55%, #fffbeb 100%); border: 1px solid var(--jc-primary-border);">
    <div>
        <div class="text-muted small fw-medium">Total Skor Kecocokan</div>
        <div class="d-flex flex-wrap align-items-baseline gap-2 mt-1">
            <span class="display-6 fw-bold" style="color: var(--jc-text);"><?= esc($skor) ?></span>
            <span class="text-muted">/ 100</span>
            <span class="badge <?= esc($badgeClass) ?> ms-1">
                <?= $skor >= 75 ? 'Sangat Cocok' : ($skor >= 50 ? 'Cukup Cocok' : 'Kurang Cocok') ?>
            </span>
        </div>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <div class="px-3 py-2 rounded-4 bg-white" style="border: 1px solid var(--jc-border);">
            <div class="text-muted" style="font-size: 0.75rem;">Kualifikasi (40%)</div>
            <div class="fw-bold" style="color: var(--jc-text);"><?= esc(round($kualifikasiDiperoleh, 2)) ?> <span class="text-muted fw-normal small">/ <?= esc($kualifikasiMaks) ?></span></div>
        </div>
        <div class="px-3 py-2 rounded-4 bg-white" style="border: 1px solid var(--jc-border);">
            <div class="text-muted" style="font-size: 0.75rem;">Kebiasaan Kerja (60%)</div>
            <div class="fw-bold" style="color: var(--jc-text);"><?= esc(round($kebiasaanDiperoleh, 2)) ?> <span class="text-muted fw-normal small">/ <?= esc($kebiasaanMaks) ?></span></div>
        </div>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead>
            <tr>
                <th>Dimensi</th>
                <th>Kelompok</th>
                <th class="text-center">Poin</th>
                <th>Alasan Pembandingan</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rincian as $idx => $item): ?>
                <?php
                $pct = $item['maksimum'] > 0 ? ($item['diperoleh'] / $item['maksimum']) * 100 : 0;
                $barClass = $pct >= 80 ? 'bg-success' : ($pct >= 50 ? 'bg-primary' : 'bg-secondary');
                ?>
                <tr>
                    <td class="fw-semibold text-nowrap"><?= esc($item['dimensi']) ?></td>
                    <td>
                        <span class="badge <?= $idx < 3 ? 'bg-info' : 'bg-primary' ?>">
                            <?= $idx < 3 ? 'Kualifikasi' : 'Kebiasaan' ?>
                        </span>
                    </td>
                    <td class="text-center" style="min-width: 120px;">
                        <div class="fw-semibold small"><?= esc($item['diperoleh']) ?> / <?= esc($item['maksimum']) ?></div>
                        <div class="progress mt-1" style="height: 7px;">
                            <div class="progress-bar <?= esc($barClass) ?>" role="progressbar" style="width: <?= esc(round($pct)) ?>%;" aria-valuenow="<?= esc(round($pct)) ?>" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </td>
                    <td class="small text-muted"><?= esc($item['alasan']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
