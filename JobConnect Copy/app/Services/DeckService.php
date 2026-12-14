<?php

namespace App\Services;

use App\Models\CandidateInterestModel;
use App\Models\CandidateProfileModel;
use App\Models\CandidateSkillModel;
use App\Models\JobModel;
use App\Models\JobSkillModel;
use App\Models\SwipeModel;

/**
 * Penyusun deck kartu dua arah dengan lima gerbang keras dan pengurutan deterministik.
 * Memenuhi plan.md bagian 5.5, FR-022, FR-033, FR-034, FR-035, FR-040, dan KT-08.
 */
class DeckService
{
    public const DEFAULT_LIMIT = 20;

    private MatchScoreService $scoreService;
    private KomuteEstimator $komuteEstimator;

    public function __construct(
        ?MatchScoreService $scoreService = null,
        ?KomuteEstimator $komuteEstimator = null
    ) {
        $this->komuteEstimator = $komuteEstimator ?? new KomuteEstimator();
        $this->scoreService    = $scoreService ?? new MatchScoreService($this->komuteEstimator);
    }

    /**
     * Menghasilkan deck kartu lowongan untuk pelamar, terurut skor menurun (seri: published_at terbaru).
     *
     * @param list<int> $excludeJobIds ID lowongan yang masih berada di antrean memori peramban
     *
     * @return list<array<string, mixed>>
     */
    public function getCandidateDeck(
        int $candidateProfileId,
        int $limit = self::DEFAULT_LIMIT,
        array $excludeJobIds = []
    ): array {
        helper('jobconnect');

        $candidate = (new CandidateProfileModel())->find($candidateProfileId);
        if ($candidate === null || (int) $candidate['is_complete'] !== 1) {
            return [];
        }

        $candSkillIds = array_map(
            'intval',
            (new CandidateSkillModel())->where('candidate_id', $candidateProfileId)->findColumn('skill_id') ?? []
        );

        $candInterestIds = array_map(
            'intval',
            (new CandidateInterestModel())->where('candidate_id', $candidateProfileId)->findColumn('category_id') ?? []
        );

        // Gerbang keras 3: lowongan yang sudah pernah disapu pelamar tidak boleh muncul lagi (FR-040)
        $swipedJobIds = array_map(
            'intval',
            (new SwipeModel())
                ->where('actor_role', 'candidate')
                ->where('candidate_id', $candidateProfileId)
                ->findColumn('job_id') ?? []
        );

        $excludedIds = array_values(array_unique(array_merge(
            $swipedJobIds,
            array_filter(array_map('intval', $excludeJobIds), static fn (int $v) => $v > 0)
        )));

        // Gerbang keras 1 (jobs.status = published) & Gerbang keras 2 (companies.verified_at IS NOT NULL)
        $builder = (new JobModel())
            ->select(
                'jobs.*, companies.name AS company_name, companies.logo_path AS company_logo, ' .
                'companies.industry AS company_industry, companies.size AS company_size, ' .
                'job_categories.name AS category_name'
            )
            ->join('companies', 'companies.id = jobs.company_id')
            ->join('job_categories', 'job_categories.id = jobs.category_id')
            ->where('jobs.status', 'published')
            ->where('companies.verified_at IS NOT NULL', null, false);

        if (! empty($excludedIds)) {
            $builder->whereNotIn('jobs.id', $excludedIds);
        }

        // Gerbang keras 5: bila pelamar menetapkan minat kategori, saring hanya kategori tersebut
        if (! empty($candInterestIds)) {
            $builder->whereIn('jobs.category_id', $candInterestIds);
        }

        $jobs = $builder->findAll();
        if (empty($jobs)) {
            return [];
        }

        $jobIds        = array_map(static fn (array $j): int => (int) $j['id'], $jobs);
        $jobSkillMap   = $this->fetchJobSkillsBatch($jobIds);
        $maxCommute    = (int) ($candidate['max_commute_minutes'] ?? 0);
        $cards         = [];

        foreach ($jobs as $job) {
            // Gerbang keras 4: WFO dengan estimasi komute > 1.5 * max_commute_minutes
            if ($job['work_mode'] === 'wfo') {
                $estimated = $this->komuteEstimator->estimateMinutes(
                    (string) ($candidate['city'] ?? ''),
                    (string) ($candidate['district'] ?? ''),
                    (string) ($job['city'] ?? ''),
                    (string) ($job['district'] ?? '')
                );
                if ($maxCommute <= 0 || $estimated > ($maxCommute * 1.5)) {
                    continue;
                }
            }

            $jId        = (int) $job['id'];
            $jSkillIds  = $jobSkillMap[$jId]['ids'] ?? [];
            $jSkillNames = $jobSkillMap[$jId]['names'] ?? [];

            $scoreResult = $this->scoreService->calculate($candidate, $job, $candSkillIds, $jSkillIds);

            $cards[] = [
                'target_id'            => $jId,
                'candidate_id'         => $candidateProfileId,
                'job_id'               => $jId,
                'title'                => $job['title'],
                'subtitle'             => $job['company_name'],
                'category_name'        => $job['category_name'],
                'company_industry'     => $job['company_industry'],
                'company_size'         => jc_label('company_size', $job['company_size']),
                'avatar_url'           => ! empty($job['company_logo']) ? site_url('media/logos/' . $job['company_logo']) : null,
                'location'             => $job['district'] . ', ' . $job['city'],
                'salary_label'         => jc_format_rupiah(
                    $job['salary_min'] !== null ? (int) $job['salary_min'] : null,
                    $job['salary_max'] !== null ? (int) $job['salary_max'] : null
                ),
                'education_label'      => jc_label('education', $job['min_education']),
                'experience_label'     => (int) $job['min_experience_years'] === 0
                    ? 'Terbuka untuk lulusan baru'
                    : 'Minimal ' . (int) $job['min_experience_years'] . ' tahun pengalaman',
                'work_mode_label'      => jc_label('work_mode', $job['work_mode']),
                'work_hours_label'     => jc_label('work_hours', $job['work_hours']),
                'env_pace_label'       => jc_label('env_pace', $job['env_pace']),
                'overtime_label'       => jc_label('overtime', $job['overtime_expectation']),
                'work_style_label'     => jc_label('work_style', $job['work_style']),
                'comm_style_label'     => jc_label('comm_style', $job['comm_style']),
                'description'          => $job['description'],
                'skills'               => $jSkillNames,
                'published_at'         => $job['published_at'] ?? $job['created_at'] ?? '',
                'skor'                 => $scoreResult['skor'],
                'rincian'              => $scoreResult['rincian'],
                'alasan_utama'         => $this->pickTopReasons($scoreResult['rincian'], 3),
            ];
        }

        // Urutkan skor menurun; jika seri, urutkan tanggal terbit terbaru (KT-08)
        usort($cards, static function (array $a, array $b): int {
            if ($a['skor'] !== $b['skor']) {
                return $b['skor'] <=> $a['skor'];
            }
            $cmpDate = strcmp((string) $b['published_at'], (string) $a['published_at']);
            if ($cmpDate !== 0) {
                return $cmpDate;
            }

            return $b['target_id'] <=> $a['target_id'];
        });

        return array_slice($cards, 0, max(1, min($limit, self::DEFAULT_LIMIT)));
    }

    /**
     * Menghasilkan deck kartu kandidat untuk satu lowongan milik perusahaan rekruter (T063, FR-035).
     *
     * @param list<int> $excludeCandidateIds ID profil kandidat yang masih berada di antrean memori peramban
     *
     * @return list<array<string, mixed>>
     */
    public function getRecruiterDeck(
        int $jobId,
        int $companyId,
        int $limit = self::DEFAULT_LIMIT,
        array $excludeCandidateIds = []
    ): array {
        helper('jobconnect');

        $job = (new JobModel())
            ->select('jobs.*, companies.verified_at AS company_verified_at')
            ->join('companies', 'companies.id = jobs.company_id')
            ->where('jobs.id', $jobId)
            ->where('jobs.company_id', $companyId)
            ->first();

        // Gerbang keras 1 & 2
        if ($job === null || $job['status'] !== 'published' || empty($job['company_verified_at'])) {
            return [];
        }

        $jobSkillIds = array_map(
            'intval',
            (new JobSkillModel())->where('job_id', $jobId)->findColumn('skill_id') ?? []
        );

        // Gerbang keras 3: kandidat yang sudah disapu rekruter pada lowongan ini tidak muncul lagi
        $swipedCandIds = array_map(
            'intval',
            (new SwipeModel())
                ->where('actor_role', 'recruiter')
                ->where('job_id', $jobId)
                ->findColumn('candidate_id') ?? []
        );

        $excludedIds = array_values(array_unique(array_merge(
            $swipedCandIds,
            array_filter(array_map('intval', $excludeCandidateIds), static fn (int $v) => $v > 0)
        )));

        $builder = (new CandidateProfileModel())
            ->select('candidate_profiles.*, users.name AS user_name, users.email AS user_email')
            ->join('users', 'users.id = candidate_profiles.user_id')
            ->where('users.is_active', 1)
            ->where('users.role', 'candidate')
            ->where('candidate_profiles.is_complete', 1);

        if (! empty($excludedIds)) {
            $builder->whereNotIn('candidate_profiles.id', $excludedIds);
        }

        $candidates = $builder->findAll();
        if (empty($candidates)) {
            return [];
        }

        $candIds         = array_map(static fn (array $c): int => (int) $c['id'], $candidates);
        $candSkillMap    = $this->fetchCandidateSkillsBatch($candIds);
        $candInterestMap = $this->fetchCandidateInterestsBatch($candIds);
        $jobCategoryId   = (int) $job['category_id'];
        $cards           = [];

        foreach ($candidates as $cand) {
            $cId = (int) $cand['id'];

            // Gerbang keras 5: bila pelamar memilih minat kategori, pastikan lowongan berada di minatnya
            $interests = $candInterestMap[$cId] ?? [];
            if (! empty($interests) && ! in_array($jobCategoryId, $interests, true)) {
                continue;
            }

            // Gerbang keras 4: WFO dengan estimasi komute > 1.5 * max_commute_minutes
            if ($job['work_mode'] === 'wfo') {
                $maxCommute = (int) ($cand['max_commute_minutes'] ?? 0);
                $estimated  = $this->komuteEstimator->estimateMinutes(
                    (string) ($cand['city'] ?? ''),
                    (string) ($cand['district'] ?? ''),
                    (string) ($job['city'] ?? ''),
                    (string) ($job['district'] ?? '')
                );
                if ($maxCommute <= 0 || $estimated > ($maxCommute * 1.5)) {
                    continue;
                }
            }

            $cSkillIds   = $candSkillMap[$cId]['ids'] ?? [];
            $cSkillNames = $candSkillMap[$cId]['names'] ?? [];

            $scoreResult = $this->scoreService->calculate($cand, $job, $cSkillIds, $jobSkillIds);

            $cards[] = [
                'target_id'        => $cId,
                'candidate_id'     => $cId,
                'job_id'           => $jobId,
                'title'            => $cand['user_name'],
                'subtitle'         => $cand['headline'] ?: 'Pelamar JobConnect',
                'category_name'    => jc_label('education', $cand['education_level']),
                'avatar_url'       => ! empty($cand['photo_path']) ? site_url('media/photos/' . $cand['photo_path']) : null,
                'location'         => $cand['district'] . ', ' . $cand['city'],
                'salary_label'     => 'Batas komute ' . (int) $cand['max_commute_minutes'] . ' menit',
                'education_label'  => jc_label('education', $cand['education_level']),
                'experience_label' => (int) $cand['experience_years'] === 0
                    ? 'Lulusan baru (0 tahun)'
                    : (int) $cand['experience_years'] . ' tahun pengalaman',
                'work_mode_label'  => jc_label('work_mode', $cand['work_mode']),
                'work_hours_label' => jc_label('work_hours', $cand['productive_hours']),
                'env_pace_label'   => jc_label('env_pace', $cand['env_pace']),
                'overtime_label'   => jc_label('overtime', $cand['overtime_tolerance']),
                'work_style_label' => jc_label('work_style', $cand['work_style']),
                'comm_style_label' => jc_label('comm_style', $cand['comm_style']),
                'description'      => $cand['bio'],
                'skills'           => $cSkillNames,
                'updated_at'       => $cand['updated_at'] ?? $cand['created_at'] ?? '',
                'skor'             => $scoreResult['skor'],
                'rincian'          => $scoreResult['rincian'],
                'alasan_utama'     => $this->pickTopReasons($scoreResult['rincian'], 3),
            ];
        }

        usort($cards, static function (array $a, array $b): int {
            if ($a['skor'] !== $b['skor']) {
                return $b['skor'] <=> $a['skor'];
            }
            $cmpDate = strcmp((string) $b['updated_at'], (string) $a['updated_at']);
            if ($cmpDate !== 0) {
                return $cmpDate;
            }

            return $b['target_id'] <=> $a['target_id'];
        });

        return array_slice($cards, 0, max(1, min($limit, self::DEFAULT_LIMIT)));
    }

    /**
     * Memilih minimal 3 alasan utama (diurutkan dari poin tertinggi yang diperoleh) untuk ditampilkan di muka kartu.
     *
     * @param list<array{dimensi: string, diperoleh: float|int, maksimum: int, alasan: string}> $rincian
     * @return list<array{dimensi: string, diperoleh: float|int, maksimum: int, alasan: string}>
     */
    private function pickTopReasons(array $rincian, int $count = 3): array
    {
        $sorted = $rincian;
        usort($sorted, static function (array $a, array $b): int {
            $cmpVal = ((float) $b['diperoleh']) <=> ((float) $a['diperoleh']);
            if ($cmpVal !== 0) {
                return $cmpVal;
            }

            return $b['maksimum'] <=> $a['maksimum'];
        });

        return array_slice($sorted, 0, $count);
    }

    /**
     * @param list<int> $jobIds
     * @return array<int, array{ids: list<int>, names: list<string>}>
     */
    private function fetchJobSkillsBatch(array $jobIds): array
    {
        if (empty($jobIds)) {
            return [];
        }

        $rows = (new JobSkillModel())
            ->select('job_skills.job_id, skills.id AS skill_id, skills.name AS skill_name')
            ->join('skills', 'skills.id = job_skills.skill_id')
            ->whereIn('job_skills.job_id', $jobIds)
            ->orderBy('skills.name', 'ASC')
            ->findAll();

        $map = [];
        foreach ($rows as $row) {
            $jId = (int) $row['job_id'];
            $map[$jId]['ids'][]   = (int) $row['skill_id'];
            $map[$jId]['names'][] = $row['skill_name'];
        }

        return $map;
    }

    /**
     * @param list<int> $candIds
     * @return array<int, array{ids: list<int>, names: list<string>}>
     */
    private function fetchCandidateSkillsBatch(array $candIds): array
    {
        if (empty($candIds)) {
            return [];
        }

        $rows = (new CandidateSkillModel())
            ->select('candidate_skills.candidate_id, skills.id AS skill_id, skills.name AS skill_name')
            ->join('skills', 'skills.id = candidate_skills.skill_id')
            ->whereIn('candidate_skills.candidate_id', $candIds)
            ->orderBy('skills.name', 'ASC')
            ->findAll();

        $map = [];
        foreach ($rows as $row) {
            $cId = (int) $row['candidate_id'];
            $map[$cId]['ids'][]   = (int) $row['skill_id'];
            $map[$cId]['names'][] = $row['skill_name'];
        }

        return $map;
    }

    /**
     * @param list<int> $candIds
     * @return array<int, list<int>>
     */
    private function fetchCandidateInterestsBatch(array $candIds): array
    {
        if (empty($candIds)) {
            return [];
        }

        $rows = (new CandidateInterestModel())
            ->whereIn('candidate_id', $candIds)
            ->findAll();

        $map = [];
        foreach ($rows as $row) {
            $map[(int) $row['candidate_id']][] = (int) $row['category_id'];
        }

        return $map;
    }
}
