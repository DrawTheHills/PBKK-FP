<?php

namespace App\Services;

use App\Models\JobModel;

/**
 * Layanan agregasi laporan corong rekrutmen per lowongan (T085, T086, T087).
 * Memenuhi FR-056, FR-057, FR-058, SP-17, dan Pasal IV.4 / IV.6.
 */
class LaporanService
{
    /**
     * Menghasilkan baris laporan corong untuk seluruh lowongan milik satu perusahaan.
     * Menggunakan agregasi GROUP BY per tabel terpisah agar bebas perkalian silang JOIN.
     *
     * @return array{
     *     rows: list<array<string, mixed>>,
     *     totals: array{view_count: int, minat: int, match_count: int, lamaran: int, diterima: int},
     *     start_date: string,
     *     end_date: string
     * }
     */
    public function getCompanyFunnel(int $companyId, ?string $startDate = null, ?string $endDate = null): array
    {
        $cleanStart = $this->normalizeDate($startDate);
        $cleanEnd   = $this->normalizeDate($endDate);

        if ($cleanStart !== '' && $cleanEnd !== '' && $cleanStart > $cleanEnd) {
            [$cleanStart, $cleanEnd] = [$cleanEnd, $cleanStart];
        }

        $jobs = (new JobModel())
            ->select('jobs.id, jobs.title, jobs.status, jobs.view_count, jobs.published_at, job_categories.name AS category_name')
            ->join('job_categories', 'job_categories.id = jobs.category_id', 'left')
            ->where('jobs.company_id', $companyId)
            ->orderBy('jobs.created_at', 'DESC')
            ->findAll();

        $totals = [
            'view_count'  => 0,
            'minat'       => 0,
            'match_count' => 0,
            'lamaran'     => 0,
            'diterima'    => 0,
        ];

        if (empty($jobs)) {
            return [
                'rows'       => [],
                'totals'     => $totals,
                'start_date' => $cleanStart,
                'end_date'   => $cleanEnd,
            ];
        }

        $jobIds       = array_map(static fn (array $j): int => (int) $j['id'], $jobs);
        $minatMap     = $this->countByJob('swipes', 'created_at', $jobIds, $cleanStart, $cleanEnd, "actor_role = 'candidate' AND direction = 'right'");
        $matchMap     = $this->countByJob('matches', 'matched_at', $jobIds, $cleanStart, $cleanEnd);
        $lamaranMap   = $this->countByJob('applications', 'created_at', $jobIds, $cleanStart, $cleanEnd);
        $diterimaMap  = $this->countByJob('applications', 'created_at', $jobIds, $cleanStart, $cleanEnd, "status = 'diterima'");

        $rows = [];
        foreach ($jobs as $job) {
            $jId        = (int) $job['id'];
            $views      = (int) $job['view_count'];
            $minat      = $minatMap[$jId] ?? 0;
            $matches    = $matchMap[$jId] ?? 0;
            $lamaran    = $lamaranMap[$jId] ?? 0;
            $diterima   = $diterimaMap[$jId] ?? 0;

            $totals['view_count']  += $views;
            $totals['minat']       += $minat;
            $totals['match_count'] += $matches;
            $totals['lamaran']     += $lamaran;
            $totals['diterima']    += $diterima;

            $rows[] = [
                'job_id'        => $jId,
                'title'         => $job['title'],
                'category_name' => $job['category_name'] ?? '-',
                'status'        => $job['status'],
                'view_count'    => $views,
                'minat'         => $minat,
                'match_count'   => $matches,
                'lamaran'       => $lamaran,
                'diterima'      => $diterima,
            ];
        }

        return [
            'rows'       => $rows,
            'totals'     => $totals,
            'start_date' => $cleanStart,
            'end_date'   => $cleanEnd,
        ];
    }

    /**
     * @param list<int> $jobIds
     * @return array<int, int>
     */
    private function countByJob(
        string $table,
        string $dateColumn,
        array $jobIds,
        string $startDate,
        string $endDate,
        string $extraWhere = ''
    ): array {
        $db           = db_connect();
        $placeholders = implode(',', array_fill(0, count($jobIds), '?'));
        $params       = $jobIds;

        $where = ["`job_id` IN ({$placeholders})"];
        if ($extraWhere !== '') {
            $where[] = $extraWhere;
        }
        if ($startDate !== '') {
            $where[]  = "`{$dateColumn}` >= ?";
            $params[] = $startDate . ' 00:00:00';
        }
        if ($endDate !== '') {
            $where[]  = "`{$dateColumn}` <= ?";
            $params[] = $endDate . ' 23:59:59';
        }

        $sql = sprintf(
            'SELECT `job_id`, COUNT(*) AS total FROM `%s` WHERE %s GROUP BY `job_id`',
            $table,
            implode(' AND ', $where)
        );

        $result = $db->query($sql, $params)->getResultArray();
        $map    = [];
        foreach ($result as $row) {
            $map[(int) $row['job_id']] = (int) $row['total'];
        }

        return $map;
    }

    private function normalizeDate(?string $date): string
    {
        if ($date === null) {
            return '';
        }

        $date = trim($date);
        if (! preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $date, $m)) {
            return '';
        }

        if (! checkdate((int) $m[2], (int) $m[3], (int) $m[1])) {
            return '';
        }

        return $date;
    }
}
