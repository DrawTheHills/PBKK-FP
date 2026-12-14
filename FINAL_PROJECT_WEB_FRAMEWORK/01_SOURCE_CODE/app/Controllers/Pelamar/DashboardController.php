<?php

namespace App\Controllers\Pelamar;

use App\Controllers\BaseController;
use App\Models\ApplicationModel;
use App\Models\CandidateProfileModel;
use App\Models\MatchModel;
use App\Models\SwipeModel;
use App\Services\LamaranService;

class DashboardController extends BaseController
{
    public function index()
    {
        $profile = (new CandidateProfileModel())->findByUserId((int) session()->get('user_id'));

        $stats = [
            'swipe_count'               => 0,
            'swipe_right_count'         => 0,
            'swipe_left_count'          => 0,
            'match_count'               => 0,
            'active_applications_count' => 0,
            'avg_match_score'           => null,
        ];
        $recentApplications = [];

        if ($profile !== null) {
            $candId = (int) $profile['id'];

            $stats['swipe_count'] = (new SwipeModel())
                ->where('actor_role', 'candidate')
                ->where('candidate_id', $candId)
                ->countAllResults();

            $stats['swipe_right_count'] = (new SwipeModel())
                ->where('actor_role', 'candidate')
                ->where('candidate_id', $candId)
                ->where('direction', 'right')
                ->countAllResults();

            $stats['swipe_left_count'] = $stats['swipe_count'] - $stats['swipe_right_count'];

            $matchAgg = (new MatchModel())
                ->select('COUNT(*) AS match_count, AVG(match_score) AS avg_score')
                ->where('candidate_id', $candId)
                ->first();

            $stats['match_count']     = (int) ($matchAgg['match_count'] ?? 0);
            $stats['avg_match_score'] = ($stats['match_count'] > 0 && $matchAgg['avg_score'] !== null)
                ? round((float) $matchAgg['avg_score'], 1)
                : null;

            $stats['active_applications_count'] = (new ApplicationModel())
                ->where('candidate_id', $candId)
                ->whereIn('status', LamaranService::CANDIDATE_CANCELLABLE)
                ->countAllResults();

            $recentApplications = (new ApplicationModel())
                ->select('applications.id, applications.status, applications.updated_at, jobs.title AS job_title, companies.name AS company_name, matches.match_score')
                ->join('jobs', 'jobs.id = applications.job_id')
                ->join('companies', 'companies.id = jobs.company_id')
                ->join('matches', 'matches.id = applications.match_id')
                ->where('applications.candidate_id', $candId)
                ->orderBy('applications.updated_at', 'DESC')
                ->limit(5)
                ->findAll();
        }

        return view('pelamar/dashboard', [
            'title'              => 'Dashboard Pelamar - JobConnect',
            'profile'            => $profile,
            'stats'              => $stats,
            'recentApplications' => $recentApplications,
        ]);
    }
}
