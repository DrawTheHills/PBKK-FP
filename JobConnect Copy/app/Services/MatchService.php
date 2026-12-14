<?php

namespace App\Services;

use App\Models\CandidateProfileModel;
use App\Models\JobModel;
use CodeIgniter\Database\Exceptions\DatabaseException;

/**
 * Pencatatan swipe dan pembentukan mutual match anti kondisi balapan.
 * Mengikuti pola transaksi 6 langkah pada plan.md bagian 6.4 (FR-038, FR-039, FR-043, FR-044, FR-045, Pasal VIII.4).
 */
class MatchService
{
    private MatchScoreService $scoreService;

    public function __construct(?MatchScoreService $scoreService = null)
    {
        $this->scoreService = $scoreService ?? new MatchScoreService();
    }

    /**
     * Mencatat keputusan swipe dan otomatis membentuk tepat satu match & satu lamaran bila kedua pihak suka.
     *
     * @return array{
     *     ok: bool,
     *     status_code: int,
     *     duplicate: bool,
     *     matched: bool,
     *     match_id: int|null,
     *     application_id: int|null,
     *     match_score: int|null,
     *     message: string
     * }
     */
    public function recordSwipe(
        string $actorRole,
        int $candidateId,
        int $jobId,
        string $direction,
        ?int $actorUserId = null,
        ?string $timestamp = null
    ): array {
        if (! in_array($actorRole, ['candidate', 'recruiter'], true) || ! in_array($direction, ['right', 'left'], true)) {
            return $this->errorResult(422, 'Parameter aksi swipe tidak valid.');
        }

        $candidate = (new CandidateProfileModel())->find($candidateId);
        $job       = (new JobModel())
            ->select('jobs.*, companies.verified_at AS company_verified_at')
            ->join('companies', 'companies.id = jobs.company_id')
            ->where('jobs.id', $jobId)
            ->first();

        if ($candidate === null || $job === null) {
            return $this->errorResult(404, 'Data pelamar atau lowongan tidak ditemukan.');
        }

        if ($job['status'] !== 'published' || empty($job['company_verified_at'])) {
            return $this->errorResult(422, 'Lowongan ini tidak sedang tayang atau perusahaan belum terverifikasi.');
        }

        $scoreData = $this->scoreService->calculateForIds($candidateId, $jobId);
        if ($scoreData === null) {
            return $this->errorResult(404, 'Gagal menghitung skor kecocokan pasangan.');
        }

        $scoreValue    = $scoreData['skor'];
        $breakdownJson = json_encode($scoreData['rincian'], JSON_UNESCAPED_UNICODE);
        $now           = $timestamp ?? date('Y-m-d H:i:s');
        $oppositeRole  = $actorRole === 'candidate' ? 'recruiter' : 'candidate';

        $db = db_connect();
        $db->transBegin();

        try {
            // Langkah 1: INSERT ke swipes — indeks unik (actor_role, candidate_id, job_id) menolak swipe ganda
            $inserted = $db->query(
                'INSERT INTO `swipes` (`actor_role`, `candidate_id`, `job_id`, `direction`, `score_snapshot`, `created_at`) VALUES (?, ?, ?, ?, ?, ?)',
                [$actorRole, $candidateId, $jobId, $direction, $scoreValue, $now]
            );

            if ($inserted === false) {
                $err = $db->error();
                $db->transRollback();
                if ((int) ($err['code'] ?? 0) === 1062 || str_contains(strtolower((string) ($err['message'] ?? '')), 'duplicate')) {
                    return [
                        'ok'             => false,
                        'status_code'    => 409,
                        'duplicate'      => true,
                        'matched'        => false,
                        'match_id'       => null,
                        'application_id' => null,
                        'match_score'    => null,
                        'message'        => 'Keputusan swipe untuk kartu ini sudah pernah tercatat sebelumnya.',
                    ];
                }

                return $this->errorResult(500, 'Gagal menyimpan keputusan swipe ke basis data.');
            }
        } catch (\Throwable $e) {
            $db->transRollback();
            $code = (int) $e->getCode();
            if ($code === 1062 || str_contains(strtolower($e->getMessage()), 'duplicate')) {
                return [
                    'ok'             => false,
                    'status_code'    => 409,
                    'duplicate'      => true,
                    'matched'        => false,
                    'match_id'       => null,
                    'application_id' => null,
                    'match_score'    => null,
                    'message'        => 'Keputusan swipe untuk kartu ini sudah pernah tercatat sebelumnya.',
                ];
            }

            return $this->errorResult(500, 'Gagal menyimpan keputusan swipe ke basis data.');
        }

        // Langkah 2: bila bukan 'right', commit dan selesai
        if ($direction !== 'right') {
            if ($db->transStatus() === false) {
                $db->transRollback();

                return $this->errorResult(500, 'Transaksi gagal saat mencatat keputusan lewati.');
            }
            $db->transCommit();

            return [
                'ok'             => true,
                'status_code'    => 200,
                'duplicate'      => false,
                'matched'        => false,
                'match_id'       => null,
                'application_id' => null,
                'match_score'    => $scoreValue,
                'message'        => 'Kartu dilewati.',
            ];
        }

        // Langkah 3: cek keberadaan swipe 'right' dari peran lawan
        $oppositeSwipe = $db->query(
            'SELECT `id` FROM `swipes` WHERE `actor_role` = ? AND `candidate_id` = ? AND `job_id` = ? AND `direction` = ? LIMIT 1',
            [$oppositeRole, $candidateId, $jobId, 'right']
        )->getRowArray();

        if ($oppositeSwipe === null) {
            if ($db->transStatus() === false) {
                $db->transRollback();

                return $this->errorResult(500, 'Transaksi gagal saat mencatat minat Anda.');
            }
            $db->transCommit();

            return [
                'ok'             => true,
                'status_code'    => 200,
                'duplicate'      => false,
                'matched'        => false,
                'match_id'       => null,
                'application_id' => null,
                'match_score'    => $scoreValue,
                'message'        => 'Minat Anda tercatat. Menunggu tanggapan pihak lawan.',
            ];
        }

        // Langkah 4: INSERT IGNORE ke matches — indeks unik (candidate_id, job_id) menjamin hanya satu lolos
        $db->query(
            'INSERT IGNORE INTO `matches` (`candidate_id`, `job_id`, `match_score`, `score_breakdown`, `matched_at`) VALUES (?, ?, ?, ?, ?)',
            [$candidateId, $jobId, $scoreValue, $breakdownJson, $now]
        );

        // Langkah 5: bila affectedRows() !== 1, pihak lawan sudah membentuk match secara bersamaan
        if ($db->affectedRows() !== 1) {
            $existingMatch = $db->query(
                'SELECT m.`id` AS match_id, m.`match_score`, a.`id` AS application_id ' .
                'FROM `matches` m LEFT JOIN `applications` a ON a.`match_id` = m.`id` ' .
                'WHERE m.`candidate_id` = ? AND m.`job_id` = ? LIMIT 1',
                [$candidateId, $jobId]
            )->getRowArray();

            if ($db->transStatus() === false) {
                $db->transRollback();

                return $this->errorResult(500, 'Transaksi gagal saat memverifikasi match.');
            }
            $db->transCommit();

            return [
                'ok'             => true,
                'status_code'    => 200,
                'duplicate'      => false,
                'matched'        => true,
                'match_id'       => $existingMatch ? (int) $existingMatch['match_id'] : null,
                'application_id' => ($existingMatch && $existingMatch['application_id'] !== null) ? (int) $existingMatch['application_id'] : null,
                'match_score'    => $existingMatch ? (int) $existingMatch['match_score'] : $scoreValue,
                'message'        => 'Match sudah terbentuk! Anda dapat melihatnya pada halaman daftar Match.',
            ];
        }

        $matchId = (int) $db->insertID();

        // Langkah 6: INSERT ke applications dengan status 'baru' + riwayat status awal
        $db->query(
            'INSERT INTO `applications` (`match_id`, `candidate_id`, `job_id`, `status`, `created_at`, `updated_at`) VALUES (?, ?, ?, ?, ?, ?)',
            [$matchId, $candidateId, $jobId, 'baru', $now, $now]
        );
        $applicationId = (int) $db->insertID();

        $db->query(
            'INSERT INTO `application_status_logs` (`application_id`, `from_status`, `to_status`, `changed_by`, `note`, `created_at`) VALUES (?, NULL, ?, ?, ?, ?)',
            [$applicationId, 'baru', $actorUserId, 'Lamaran otomatis terbentuk dari mutual match.', $now]
        );

        if ($db->transStatus() === false) {
            $db->transRollback();

            return $this->errorResult(500, 'Transaksi pembentukan match dan lamaran gagal.');
        }

        $db->transCommit();

        return [
            'ok'             => true,
            'status_code'    => 200,
            'duplicate'      => false,
            'matched'        => true,
            'match_id'       => $matchId,
            'application_id' => $applicationId,
            'match_score'    => $scoreValue,
            'message'        => 'Selamat! Terjadi Match dua arah dan lamaran otomatis tercatat.',
        ];
    }

    /**
     * @return array{ok: bool, status_code: int, duplicate: bool, matched: bool, match_id: null, application_id: null, match_score: null, message: string}
     */
    private function errorResult(int $code, string $message): array
    {
        return [
            'ok'             => false,
            'status_code'    => $code,
            'duplicate'      => false,
            'matched'        => false,
            'match_id'       => null,
            'application_id' => null,
            'match_score'    => null,
            'message'        => $message,
        ];
    }
}
