<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ApplicationModel;
use App\Models\CompanyModel;
use App\Models\JobCategoryModel;
use App\Models\MatchModel;
use App\Models\UserModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $stats = [
            'total_users'           => (new UserModel())->countAllResults(),
            'candidate_count'       => (new UserModel())->where('role', 'candidate')->countAllResults(),
            'recruiter_count'       => (new UserModel())->where('role', 'recruiter')->countAllResults(),
            'admin_count'           => (new UserModel())->where('role', 'admin')->countAllResults(),
            'inactive_count'        => (new UserModel())->where('is_active', 0)->countAllResults(),
            'verified_companies'    => (new CompanyModel())->where('verified_at IS NOT NULL', null, false)->countAllResults(),
            'unverified_companies'  => (new CompanyModel())->where('verified_at IS NULL', null, false)->countAllResults(),
            'total_matches'         => (new MatchModel())->countAllResults(),
            'total_applications'    => (new ApplicationModel())->countAllResults(),
            'accepted_applications' => (new ApplicationModel())->where('status', 'diterima')->countAllResults(),
        ];

        $jobsPerCategory = (new JobCategoryModel())
            ->select(
                'job_categories.id, job_categories.name, ' .
                'COUNT(jobs.id) AS total_jobs, ' .
                "SUM(CASE WHEN jobs.status = 'published' THEN 1 ELSE 0 END) AS published_jobs"
            )
            ->join('jobs', 'jobs.category_id = job_categories.id', 'left')
            ->groupBy('job_categories.id')
            ->orderBy('total_jobs', 'DESC')
            ->orderBy('job_categories.name', 'ASC')
            ->findAll();

        return view('admin/dashboard', [
            'title'           => 'Dashboard Admin - JobConnect',
            'stats'           => $stats,
            'jobsPerCategory' => $jobsPerCategory,
        ]);
    }
}
