<?php

namespace App\Database\Seeds;

use App\Models\CandidateProfileModel;
use App\Models\JobModel;
use App\Models\UserModel;
use App\Services\MatchService;
use CodeIgniter\Database\Seeder;

/**
 * Membentuk sedikitnya 8 mutual match melalui MatchService (bukan sisipan langsung)
 * agar skor beku, rincian JSON 10 dimensi, lamaran baru, dan log awal terbentuk identik dengan alur aplikasi.
 */
class MatchSeeder extends Seeder
{
    public function run()
    {
        $matchService = new MatchService();
        $userModel    = new UserModel();
        $profileModel = new CandidateProfileModel();
        $jobModel     = new JobModel();

        $candMap = [];
        $recMap  = [];
        foreach ($userModel->findAll() as $u) {
            if ($u['role'] === 'candidate') {
                $p = $profileModel->findByUserId((int) $u['id']);
                if ($p !== null) {
                    $candMap[$u['email']] = (int) $p['id'];
                }
            } elseif ($u['role'] === 'recruiter') {
                $recMap[$u['email']] = (int) $u['id'];
            }
        }

        $jobMap = [];
        foreach ($jobModel->findAll() as $j) {
            $jobMap[$j['slug']] = (int) $j['id'];
        }

        // Rekruter membalas swipe kanan -> MatchService otomatis membentuk Match + Application (status 'baru')
        $recruiterLikes = [
            ['rekruter1@jobconnect.example', 'pelamar1@jobconnect.example', 'backend-developer-codeigniter-4', '2026-12-03 15:00:00'],
            ['rekruter2@jobconnect.example', 'pelamar2@jobconnect.example', 'data-analyst-bisnis-sql',         '2026-12-04 15:00:00'],
            ['rekruter3@jobconnect.example', 'pelamar3@jobconnect.example', 'senior-fullstack-engineer-wfh',   '2026-12-05 15:00:00'],
            ['rekruter1@jobconnect.example', 'pelamar4@jobconnect.example', 'product-designer-ui-ux',          '2026-12-06 15:00:00'],
            ['rekruter3@jobconnect.example', 'pelamar5@jobconnect.example', 'cloud-devops-engineer-wfh',       '2026-12-07 15:00:00'],
            ['rekruter1@jobconnect.example', 'pelamar6@jobconnect.example', 'qa-engineer-otomatisasi-web',     '2026-12-08 15:00:00'],
            ['rekruter1@jobconnect.example', 'pelamar7@jobconnect.example', 'frontend-web-developer-wfo',      '2026-12-09 15:00:00'],
            ['rekruter1@jobconnect.example', 'pelamar9@jobconnect.example', 'backend-developer-codeigniter-4', '2026-12-11 16:00:00'],
        ];

        foreach ($recruiterLikes as [$recEmail, $candEmail, $jobSlug, $ts]) {
            if (! isset($recMap[$recEmail], $candMap[$candEmail], $jobMap[$jobSlug])) {
                continue;
            }
            $matchService->recordSwipe(
                'recruiter',
                $candMap[$candEmail],
                $jobMap[$jobSlug],
                'right',
                $recMap[$recEmail],
                $ts
            );
        }
    }
}
