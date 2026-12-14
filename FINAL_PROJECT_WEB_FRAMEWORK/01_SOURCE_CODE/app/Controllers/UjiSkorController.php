<?php

namespace App\Controllers;

use App\Models\CandidateProfileModel;
use App\Models\JobModel;
use App\Services\MatchScoreService;

/**
 * Halaman uji internal mesin skor (T059, Pasal V.2).
 * Memungkinkan pengujian pasangan pelamar & lowongan mana pun secara transparan di antarmuka.
 */
class UjiSkorController extends BaseController
{
    public function index()
    {
        $scoreService = new MatchScoreService();

        $candidates = (new CandidateProfileModel())
            ->select('candidate_profiles.*, users.name AS user_name, users.email AS user_email')
            ->join('users', 'users.id = candidate_profiles.user_id')
            ->orderBy('users.name', 'ASC')
            ->findAll();

        $jobs = (new JobModel())
            ->select('jobs.*, companies.name AS company_name')
            ->join('companies', 'companies.id = jobs.company_id')
            ->orderBy('jobs.title', 'ASC')
            ->findAll();

        $selectedCandidateId = (int) $this->request->getGet('candidate_id');
        $selectedJobId       = (int) $this->request->getGet('job_id');
        $selectedPreset      = trim((string) $this->request->getGet('preset'));

        $result        = null;
        $contextLabel  = '';
        $presets       = $this->getSimulationPresets();

        if ($selectedCandidateId > 0 && $selectedJobId > 0) {
            $result = $scoreService->calculateForIds($selectedCandidateId, $selectedJobId);
            if ($result !== null) {
                $candName = 'Pelamar #' . $selectedCandidateId;
                foreach ($candidates as $c) {
                    if ((int) $c['id'] === $selectedCandidateId) {
                        $candName = $c['user_name'] . ' (' . ($c['headline'] ?: 'Pelamar') . ')';
                        break;
                    }
                }
                $jobTitle = 'Lowongan #' . $selectedJobId;
                foreach ($jobs as $j) {
                    if ((int) $j['id'] === $selectedJobId) {
                        $jobTitle = $j['title'] . ' — ' . $j['company_name'];
                        break;
                    }
                }
                $contextLabel = $candName . ' × ' . $jobTitle;
            }
        } elseif ($selectedPreset !== '' && isset($presets[$selectedPreset])) {
            $p            = $presets[$selectedPreset];
            $result       = $scoreService->calculate($p['candidate'], $p['job'], $p['cand_skills'], $p['job_skills']);
            $contextLabel = 'Preset Uji: ' . $p['label'];
        }

        return view('uji_skor/index', [
            'title'               => 'Uji Internal Mesin Skor - JobConnect',
            'candidates'          => $candidates,
            'jobs'                => $jobs,
            'selectedCandidateId' => $selectedCandidateId,
            'selectedJobId'       => $selectedJobId,
            'selectedPreset'      => $selectedPreset,
            'presets'             => $presets,
            'result'              => $result,
            'contextLabel'        => $contextLabel,
            'weights'             => MatchScoreService::BOBOT,
        ]);
    }

    /**
     * Preset pasangan untuk demonstrasi cepat mesin skor saat database masih kosong atau sidang.
     * Seluruh skor tetap dihitung langsung oleh MatchScoreService::calculate().
     *
     * @return array<string, array<string, mixed>>
     */
    private function getSimulationPresets(): array
    {
        $idealCandidate = [
            'city'                => 'Surabaya',
            'district'            => 'Sukolilo',
            'education_level'     => 's1',
            'experience_years'    => 2,
            'productive_hours'    => 'siang',
            'work_mode'           => 'hybrid',
            'work_style'          => 'kolaboratif',
            'env_pace'            => 'seimbang',
            'overtime_tolerance'  => 'sesekali',
            'comm_style'          => 'campuran',
            'max_commute_minutes' => 45,
        ];

        $idealJob = [
            'city'                 => 'Surabaya',
            'district'             => 'Sukolilo',
            'min_education'        => 's1',
            'min_experience_years' => 1,
            'work_hours'           => 'siang',
            'work_mode'            => 'hybrid',
            'work_style'           => 'kolaboratif',
            'env_pace'             => 'seimbang',
            'overtime_expectation' => 'jarang',
            'comm_style'           => 'campuran',
        ];

        return [
            'sempurna' => [
                'label'       => 'Cocok Penuh (Target Manual: 100)',
                'candidate'   => $idealCandidate,
                'job'         => $idealJob,
                'cand_skills' => [1, 2, 3],
                'job_skills'  => [1, 2],
            ],
            'kt02' => [
                'label'       => 'KT-02: Pelamar Tanpa Keterampilan (Target Manual: 75)',
                'candidate'   => $idealCandidate,
                'job'         => $idealJob,
                'cand_skills' => [],
                'job_skills'  => [1, 2, 3],
            ],
            'kt03' => [
                'label'       => 'KT-03: Lowongan Tanpa Syarat Keterampilan (Target Manual: 100)',
                'candidate'   => $idealCandidate,
                'job'         => $idealJob,
                'cand_skills' => [],
                'job_skills'  => [],
            ],
            'kt04' => [
                'label'       => 'KT-04: WFH Lintas Kota Surabaya × Jakarta (Target Manual: 100)',
                'candidate'   => array_merge($idealCandidate, ['work_mode' => 'wfh', 'max_commute_minutes' => 15]),
                'job'         => array_merge($idealJob, ['city' => 'Jakarta', 'district' => 'Setiabudi', 'work_mode' => 'wfh']),
                'cand_skills' => [1, 2],
                'job_skills'  => [1, 2],
            ],
            'pecahan' => [
                'label'       => 'Pembulatan Total Akhir (Target Manual: 51)',
                'candidate'   => [
                    'city'                => 'Surabaya',
                    'district'            => 'Sukolilo',
                    'education_level'     => 'd3',
                    'experience_years'    => 1,
                    'productive_hours'    => 'fleksibel',
                    'work_mode'           => 'hybrid',
                    'work_style'          => 'campuran',
                    'env_pace'            => 'seimbang',
                    'overtime_tolerance'  => 'jarang',
                    'comm_style'          => 'campuran',
                    'max_commute_minutes' => 40,
                ],
                'job'         => [
                    'city'                 => 'Surabaya',
                    'district'             => 'Gubeng',
                    'min_education'        => 's1',
                    'min_experience_years' => 2,
                    'work_hours'           => 'pagi',
                    'work_mode'            => 'wfo',
                    'work_style'           => 'kolaboratif',
                    'env_pace'             => 'dinamis',
                    'overtime_expectation' => 'sesekali',
                    'comm_style'           => 'lisan',
                ],
                'cand_skills' => [1],
                'job_skills'  => [1, 2, 3],
            ],
        ];
    }
}
