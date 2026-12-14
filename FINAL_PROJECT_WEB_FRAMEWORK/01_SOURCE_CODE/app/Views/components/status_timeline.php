<?php
/**
 * Komponen lini masa vertikal riwayat perubahan status lamaran (FR-049, FR-051).
 *
 * @var list<array<string, mixed>> $logs
 */
?>
<?php if (empty($logs)): ?>
    <p class="text-muted small mb-0">Belum ada catatan riwayat perubahan status.</p>
<?php else: ?>
    <ul class="jc-timeline">
        <?php foreach ($logs as $log): ?>
            <?php
            $toStatus   = (string) $log['to_status'];
            $fromStatus = $log['from_status'] ?? null;
            $dotColor   = match ($toStatus) {
                'diterima'    => '#047857',
                'ditolak'     => '#be123c',
                'dibatalkan'  => '#64748b',
                'penawaran'   => '#5b21b6',
                'wawancara'   => '#b45309',
                'penyaringan' => '#0369a1',
                default       => '#4f46e5',
            };
            $actorRoleLabel = match ($log['actor_role'] ?? '') {
                'recruiter' => 'Rekruter',
                'candidate' => 'Pelamar',
                'admin'     => 'Admin',
                default     => 'Sistem',
            };
            $isClosedNegative = in_array($toStatus, ['ditolak', 'dibatalkan'], true);
            ?>
            <li class="jc-timeline-item">
                <span class="jc-timeline-dot" style="background-color: <?= esc($dotColor) ?>;" aria-hidden="true">
                    <?php if ($isClosedNegative): ?>
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                    <?php else: ?>
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    <?php endif; ?>
                </span>
                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                    <?php if (! empty($fromStatus)): ?>
                        <span class="badge <?= esc(jc_status_badge_class((string) $fromStatus)) ?>">
                            <?= esc(jc_label('application_status', (string) $fromStatus)) ?>
                        </span>
                        <span class="text-muted small" aria-hidden="true">&rarr;</span>
                    <?php endif; ?>
                    <span class="badge <?= esc(jc_status_badge_class($toStatus)) ?>">
                        <?= esc(jc_label('application_status', $toStatus)) ?>
                    </span>
                    <span class="text-muted small ms-auto"><?= esc($log['created_at']) ?></span>
                </div>
                <div class="text-muted small mb-1">
                    Diperbarui oleh: <strong style="color: var(--jc-text);"><?= esc($log['actor_name'] ?? 'Sistem') ?></strong> (<?= esc($actorRoleLabel) ?>)
                </div>
                <?php if (! empty($log['note'])): ?>
                    <div class="jc-timeline-note mt-2">
                        <?= nl2br(esc($log['note'])) ?>
                    </div>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
