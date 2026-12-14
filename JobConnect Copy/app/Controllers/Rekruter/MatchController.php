<?php

namespace App\Controllers\Rekruter;

use App\Controllers\BaseController;
use App\Models\JobModel;
use App\Models\MatchModel;
use CodeIgniter\HTTP\RedirectResponse;

class MatchController extends BaseController
{
    public function index()
    {
        $companyId = session()->get('company_id');
        if (empty($companyId)) {
            return redirect()->to(site_url('rekruter/perusahaan'))
                ->with('warning', 'Lengkapi profil perusahaan Anda terlebih dahulu untuk melihat daftar Match.');
        }

        $jobFilter = (int) $this->request->getGet('job_id');
        $jobs      = (new JobModel())
            ->where('company_id', (int) $companyId)
            ->orderBy('created_at', 'DESC')
            ->findAll();

        $builder = (new MatchModel())
            ->select(
                'matches.*, jobs.title AS job_title, jobs.status AS job_status, ' .
                'candidate_profiles.headline AS candidate_headline, candidate_profiles.city AS candidate_city, ' .
                'candidate_profiles.district AS candidate_district, candidate_profiles.photo_path AS candidate_photo, ' .
                'users.name AS candidate_name, users.email AS candidate_email, ' .
                'applications.id AS application_id, applications.status AS application_status'
            )
            ->join('jobs', 'jobs.id = matches.job_id')
            ->join('candidate_profiles', 'candidate_profiles.id = matches.candidate_id')
            ->join('users', 'users.id = candidate_profiles.user_id')
            ->join('applications', 'applications.match_id = matches.id', 'left')
            ->where('jobs.company_id', (int) $companyId)
            ->orderBy('matches.matched_at', 'DESC');

        if ($jobFilter > 0) {
            $builder->where('matches.job_id', $jobFilter);
        }

        $rows    = $builder->findAll();
        $matches = [];
        foreach ($rows as $row) {
            $decoded = json_decode((string) ($row['score_breakdown'] ?? '[]'), true);
            $row['breakdown'] = is_array($decoded) ? $decoded : [];
            $matches[] = $row;
        }

        return view('rekruter/match/index', [
            'title'     => 'Daftar Match Kandidat - Rekruter JobConnect',
            'jobs'      => $jobs,
            'jobFilter' => $jobFilter,
            'matches'   => $matches,
        ]);
    }
}
