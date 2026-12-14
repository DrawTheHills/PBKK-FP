<?php

namespace App\Database\Seeds;

use App\Models\CandidateProfileModel;
use App\Models\JobModel;
use App\Models\UserModel;
use App\Services\MatchService;
use CodeIgniter\Database\Seeder;

/**
 * Mencatat swipe satu arah dan swipe lewati melalui MatchService (plan.md bagian 8).
 */
class SwipeSeeder extends Seeder
{
    public function run()
    {
        $matchService = new MatchService();
        $lookup       = $this->buildLookup();

        // Swipe pelamar (kanan & kiri) — sebagian akan dipasangkan menjadi match pada MatchSeeder
        $candidateSwipes = [
            // Pasangan yang akan menjadi 8 Match pada MatchSeeder (periode 2026-12-03 s/d 2026-12-12)
            ['pelamar1@jobconnect.example',  'backend-developer-codeigniter-4',    'right', '2026-12-03 10:00:00'],
            ['pelamar2@jobconnect.example',  'data-analyst-bisnis-sql',            'right', '2026-12-04 10:00:00'],
            ['pelamar3@jobconnect.example',  'senior-fullstack-engineer-wfh',      'right', '2026-12-05 10:00:00'],
            ['pelamar4@jobconnect.example',  'product-designer-ui-ux',             'right', '2026-12-06 10:00:00'],
            ['pelamar5@jobconnect.example',  'cloud-devops-engineer-wfh',          'right', '2026-12-07 10:00:00'],
            ['pelamar6@jobconnect.example',  'qa-engineer-otomatisasi-web',        'right', '2026-12-08 10:00:00'],
            ['pelamar7@jobconnect.example',  'frontend-web-developer-wfo',         'right', '2026-12-09 10:00:00'],
            ['pelamar9@jobconnect.example',  'backend-developer-codeigniter-4',    'right', '2026-12-11 10:00:00'],

            // Swipe satu arah (belum dibalas rekruter — untuk verifikasi SP-10 dan rasio corong)
            ['pelamar1@jobconnect.example',  'qa-engineer-otomatisasi-web',        'right', '2026-12-11 14:00:00'],
            ['pelamar1@jobconnect.example',  'digital-growth-seo-specialist-wfh',  'left',  '2026-12-11 14:10:00'],
            ['pelamar8@jobconnect.example',  'senior-product-manager-wfo-jakarta', 'right', '2026-12-11 15:00:00'],
            ['pelamar10@jobconnect.example', 'digital-growth-seo-specialist-wfh',  'right', '2026-12-12 09:00:00'],
            ['pelamar11@jobconnect.example', 'security-operations-analyst-malam',  'right', '2026-12-12 10:00:00'],
            ['pelamar12@jobconnect.example', 'junior-data-scientist-wfh',          'right', '2026-12-12 11:00:00'],
            ['pelamar13@jobconnect.example', 'management-trainee-teknologi',       'right', '2026-12-12 12:00:00'],
            ['pelamar9@jobconnect.example',  'frontend-web-developer-wfo',         'left',  '2026-12-12 13:00:00'],
        ];

        foreach ($candidateSwipes as [$email, $jobSlug, $dir, $ts]) {
            if (! isset($lookup['candidates'][$email], $lookup['jobs'][$jobSlug])) {
                continue;
            }
            $cand = $lookup['candidates'][$email];
            $matchService->recordSwipe('candidate', $cand['profile_id'], $lookup['jobs'][$jobSlug], $dir, $cand['user_id'], $ts);
        }

        // Beberapa swipe kiri dari rekruter (kandidat tersaring tapi dilewati)
        $recruiterPasses = [
            ['rekruter1@jobconnect.example', 'pelamar13@jobconnect.example', 'backend-developer-codeigniter-4', 'left', '2026-12-12 14:00:00'],
            ['rekruter2@jobconnect.example', 'pelamar1@jobconnect.example',  'security-operations-analyst-malam', 'left', '2026-12-12 14:30:00'],
        ];

        foreach ($recruiterPasses as [$recEmail, $candEmail, $jobSlug, $dir, $ts]) {
            if (! isset($lookup['recruiters'][$recEmail], $lookup['candidates'][$candEmail], $lookup['jobs'][$jobSlug])) {
                continue;
            }
            $matchService->recordSwipe(
                'recruiter',
                $lookup['candidates'][$candEmail]['profile_id'],
                $lookup['jobs'][$jobSlug],
                $dir,
                $lookup['recruiters'][$recEmail],
                $ts
            );
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function buildLookup(): array
    {
        $userModel    = new UserModel();
        $profileModel = new CandidateProfileModel();
        $jobModel     = new JobModel();

        $candidates = [];
        $recruiters = [];
        foreach ($userModel->findAll() as $u) {
            if ($u['role'] === 'candidate') {
                $prof = $profileModel->findByUserId((int) $u['id']);
                if ($prof !== null) {
                    $candidates[$u['email']] = [
                        'user_id'    => (int) $u['id'],
                        'profile_id' => (int) $prof['id'],
                    ];
                }
            } elseif ($u['role'] === 'recruiter') {
                $recruiters[$u['email']] = (int) $u['id'];
            }
        }

        $jobs = [];
        foreach ($jobModel->findAll() as $j) {
            $jobs[$j['slug']] = (int) $j['id'];
        }

        return compact('candidates', 'recruiters', 'jobs');
    }
}
