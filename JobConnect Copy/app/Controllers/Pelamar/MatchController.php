<?php

namespace App\Controllers\Pelamar;

use App\Controllers\BaseController;
use App\Models\CandidateProfileModel;
use App\Models\MatchModel;

class MatchController extends BaseController
{
    public function index()
    {
        $profile = (new CandidateProfileModel())->findByUserId((int) session()->get('user_id'));
        $matches = [];

        if ($profile !== null) {
            $rows = (new MatchModel())
                ->select(
                    'matches.*, jobs.title AS job_title, jobs.city AS job_city, jobs.district AS job_district, ' .
                    'jobs.work_mode AS job_work_mode, jobs.status AS job_status, ' .
                    'companies.name AS company_name, companies.logo_path AS company_logo, ' .
                    'applications.id AS application_id, applications.status AS application_status'
                )
                ->join('jobs', 'jobs.id = matches.job_id')
                ->join('companies', 'companies.id = jobs.company_id')
                ->join('applications', 'applications.match_id = matches.id', 'left')
                ->where('matches.candidate_id', (int) $profile['id'])
                ->orderBy('matches.matched_at', 'DESC')
                ->findAll();

            foreach ($rows as $row) {
                $decoded = json_decode((string) ($row['score_breakdown'] ?? '[]'), true);
                $row['breakdown'] = is_array($decoded) ? $decoded : [];
                $matches[] = $row;
            }
        }

        return view('pelamar/match/index', [
            'title'   => 'Daftar Match Saya - JobConnect',
            'matches' => $matches,
        ]);
    }
}
