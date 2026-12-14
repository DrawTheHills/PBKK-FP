<?php

namespace App\Controllers\Rekruter;

use App\Controllers\BaseController;
use App\Models\ApplicationModel;
use App\Models\CompanyModel;
use App\Models\JobModel;
use App\Models\MatchModel;
use App\Models\SwipeModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $companyId = session()->get('company_id');
        $company   = $companyId ? (new CompanyModel())->find((int) $companyId) : null;

        $stageOrder = ['baru', 'penyaringan', 'wawancara', 'penawaran', 'diterima', 'ditolak', 'dibatalkan'];
        $applicationsByStage = array_fill_keys($stageOrder, 0);

        $stats = [
            'published_jobs_count'      => 0,
            'draft_jobs_count'          => 0,
            'archived_jobs_count'       => 0,
            'screened_candidates_count' => 0,
            'match_count'               => 0,
            'total_applications_count'  => 0,
        ];

        if ($company !== null) {
            $cId = (int) $company['id'];

            $stats['published_jobs_count'] = (new JobModel())
                ->where('company_id', $cId)
                ->where('status', 'published')
                ->countAllResults();

            $stats['draft_jobs_count'] = (new JobModel())
                ->where('company_id', $cId)
                ->where('status', 'draft')
                ->countAllResults();

            $stats['archived_jobs_count'] = (new JobModel())
                ->where('company_id', $cId)
                ->where('status', 'archived')
                ->countAllResults();

            $stats['screened_candidates_count'] = (new SwipeModel())
                ->join('jobs', 'jobs.id = swipes.job_id')
                ->where('swipes.actor_role', 'recruiter')
                ->where('jobs.company_id', $cId)
                ->countAllResults();

            $stats['match_count'] = (new MatchModel())
                ->join('jobs', 'jobs.id = matches.job_id')
                ->where('jobs.company_id', $cId)
                ->countAllResults();

            $stageRows = (new ApplicationModel())
                ->select('applications.status, COUNT(*) AS total')
                ->join('jobs', 'jobs.id = applications.job_id')
                ->where('jobs.company_id', $cId)
                ->groupBy('applications.status')
                ->findAll();

            foreach ($stageRows as $row) {
                $st = (string) $row['status'];
                if (array_key_exists($st, $applicationsByStage)) {
                    $applicationsByStage[$st] = (int) $row['total'];
                }
                $stats['total_applications_count'] += (int) $row['total'];
            }
        }

        return view('rekruter/dashboard', [
            'title'               => 'Dashboard Rekruter - JobConnect',
            'company'             => $company,
            'stats'               => $stats,
            'applicationsByStage' => $applicationsByStage,
        ]);
    }
}
