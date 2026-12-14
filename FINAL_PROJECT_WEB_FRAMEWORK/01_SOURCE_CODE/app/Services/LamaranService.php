<?php

namespace App\Services;

use App\Models\ApplicationModel;

/**
 * Mesin status lamaran dan pencatatan riwayat atomik dalam satu transaksi (T074, T075, T076).
 * Memenuhi plan.md bagian 6.5, FR-047 sampai FR-052, SP-13, SP-14, dan Pasal VIII.3.
 */
class LamaranService
{
    /**
     * Peta perpindahan status yang sah untuk rekruter.
     *
     * @var array<string, list<string>>
     */
    public const RECRUITER_TRANSITIONS = [
        'baru'        => ['penyaringan', 'ditolak'],
        'penyaringan' => ['wawancara', 'ditolak'],
        'wawancara'   => ['penawaran', 'ditolak'],
        'penawaran'   => ['diterima', 'ditolak'],
        'diterima'    => [],
        'ditolak'     => [],
        'dibatalkan'  => [],
    ];

    /**
     * Status yang masih boleh dibatalkan oleh pelamar (belum berstatus akhir).
     *
     * @var list<string>
     */
    public const CANDIDATE_CANCELLABLE = ['baru', 'penyaringan', 'wawancara', 'penawaran'];

    /**
     * Status akhir lamaran yang tidak dapat diubah lagi.
     *
     * @var list<string>
     */
    public const TERMINAL_STATUSES = ['diterima', 'ditolak', 'dibatalkan'];

    private const STATUS_LABELS = [
        'baru'        => 'Baru',
        'penyaringan' => 'Penyaringan',
        'wawancara'   => 'Wawancara',
        'penawaran'   => 'Penawaran',
        'diterima'    => 'Diterima',
        'ditolak'     => 'Ditolak',
        'dibatalkan'  => 'Dibatalkan',
    ];

    /**
     * Mengembalikan daftar status tujuan yang sah bagi peran tertentu.
     *
     * @return list<string>
     */
    public function getAllowedNextStatuses(string $currentStatus, string $actorRole): array
    {
        if ($actorRole === 'recruiter') {
            return self::RECRUITER_TRANSITIONS[$currentStatus] ?? [];
        }

        if ($actorRole === 'candidate') {
            return in_array($currentStatus, self::CANDIDATE_CANCELLABLE, true) ? ['dibatalkan'] : [];
        }

        return [];
    }

    public function isTerminal(string $status): bool
    {
        return in_array($status, self::TERMINAL_STATUSES, true);
    }

    public function labelFor(string $status): string
    {
        return self::STATUS_LABELS[$status] ?? $status;
    }

    /**
     * Memindahkan status lamaran dan menulis log riwayat di dalam satu transaksi DB (Pasal VIII.3).
     *
     * @return array{ok: bool, from_status: string|null, to_status: string|null, message: string}
     */
    public function transition(
        int $applicationId,
        string $targetStatus,
        string $actorRole,
        int $changedByUserId,
        ?string $note = null,
        ?string $timestamp = null
    ): array {
        $application = (new ApplicationModel())->find($applicationId);
        if ($application === null) {
            return [
                'ok'          => false,
                'from_status' => null,
                'to_status'   => null,
                'message'     => 'Data lamaran tidak ditemukan.',
            ];
        }

        $currentStatus = (string) $application['status'];
        $allowed       = $this->getAllowedNextStatuses($currentStatus, $actorRole);

        if (empty($allowed)) {
            return [
                'ok'          => false,
                'from_status' => $currentStatus,
                'to_status'   => $targetStatus,
                'message'     => sprintf(
                    'Lamaran sudah berada pada status akhir "%s" sehingga tidak dapat diubah lagi.',
                    $this->labelFor($currentStatus)
                ),
            ];
        }

        if (! in_array($targetStatus, $allowed, true)) {
            $allowedNames = array_map(fn (string $s): string => '"' . $this->labelFor($s) . '"', $allowed);

            return [
                'ok'          => false,
                'from_status' => $currentStatus,
                'to_status'   => $targetStatus,
                'message'     => sprintf(
                    'Perpindahan status dari "%s" ke "%s" ditolak. Tahap sah berikutnya adalah: %s.',
                    $this->labelFor($currentStatus),
                    $this->labelFor($targetStatus),
                    implode(' atau ', $allowedNames)
                ),
            ];
        }

        $cleanNote = $note !== null ? trim($note) : null;
        if ($cleanNote === '') {
            $cleanNote = null;
        }
        $now = $timestamp ?? date('Y-m-d H:i:s');

        $db = db_connect();
        $db->transBegin();

        $db->query(
            'UPDATE `applications` SET `status` = ?, `updated_at` = ? WHERE `id` = ?',
            [$targetStatus, $now, $applicationId]
        );

        $db->query(
            'INSERT INTO `application_status_logs` (`application_id`, `from_status`, `to_status`, `changed_by`, `note`, `created_at`) VALUES (?, ?, ?, ?, ?, ?)',
            [$applicationId, $currentStatus, $targetStatus, $changedByUserId, $cleanNote, $now]
        );

        if ($db->transStatus() === false) {
            $db->transRollback();

            return [
                'ok'          => false,
                'from_status' => $currentStatus,
                'to_status'   => $targetStatus,
                'message'     => 'Gagal menyimpan perubahan status lamaran. Silakan coba lagi.',
            ];
        }

        $db->transCommit();

        return [
            'ok'          => true,
            'from_status' => $currentStatus,
            'to_status'   => $targetStatus,
            'message'     => sprintf(
                'Status lamaran berhasil diperbarui dari "%s" menjadi "%s".',
                $this->labelFor($currentStatus),
                $this->labelFor($targetStatus)
            ),
        ];
    }
}
