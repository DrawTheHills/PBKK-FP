<?php

namespace App\Controllers\Pelamar;

use App\Controllers\BaseController;
use App\Models\ApplicationModel;
use App\Models\ApplicationStatusLogModel;
use App\Models\CandidateProfileModel;
use App\Services\LamaranService;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

class LamaranController extends BaseController
{
    public function index()
    {
        $profile      = (new CandidateProfileModel())->findByUserId((int) session()->get('user_id'));
        $statusFilter = trim((string) $this->request->getGet('status'));
        $applications = [];

        if ($profile !== null) {
            $builder = (new ApplicationModel())
                ->select(
                    'applications.*, jobs.title AS job_title, jobs.city AS job_city, jobs.district AS job_district, ' .
                    'jobs.work_mode AS job_work_mode, jobs.status AS job_status, ' .
                    'companies.name AS company_name, companies.logo_path AS company_logo, ' .
                    'matches.match_score, matches.matched_at'
                )
                ->join('jobs', 'jobs.id = applications.job_id')
                ->join('companies', 'companies.id = jobs.company_id')
                ->join('matches', 'matches.id = applications.match_id')
                ->where('applications.candidate_id', (int) $profile['id'])
                ->orderBy('applications.updated_at', 'DESC');

            if (in_array($statusFilter, ['baru', 'penyaringan', 'wawancara', 'penawaran', 'diterima', 'ditolak', 'dibatalkan'], true)) {
                $builder->where('applications.status', $statusFilter);
            }

            $applications = $builder->findAll();
        }

        return view('pelamar/lamaran/index', [
            'title'        => 'Lamaran Saya - JobConnect',
            'applications' => $applications,
            'statusFilter' => $statusFilter,
            'options'      => jc_options(),
        ]);
    }

    public function show(int $id)
    {
        $profile = (new CandidateProfileModel())->findByUserId((int) session()->get('user_id'));
        if ($profile === null) {
            return $this->forbiddenResponse();
        }

        $app = $this->findOwnedApplication($id, (int) $profile['id']);
        if ($app === null) {
            return $this->forbiddenResponse();
        }

        $service   = new LamaranService();
        $breakdown = json_decode((string) ($app['score_breakdown'] ?? '[]'), true);
        $logs      = (new ApplicationStatusLogModel())
            ->select('application_status_logs.*, users.name AS actor_name, users.role AS actor_role')
            ->join('users', 'users.id = application_status_logs.changed_by', 'left')
            ->where('application_status_logs.application_id', $id)
            ->orderBy('application_status_logs.created_at', 'ASC')
            ->orderBy('application_status_logs.id', 'ASC')
            ->findAll();

        return view('pelamar/lamaran/show', [
            'title'      => 'Detail Lamaran #' . $id . ' - JobConnect',
            'app'        => $app,
            'breakdown'  => is_array($breakdown) ? $breakdown : [],
            'canCancel'  => ! empty($service->getAllowedNextStatuses((string) $app['status'], 'candidate')),
            'isTerminal' => $service->isTerminal((string) $app['status']),
            'logs'       => $logs,
        ]);
    }

    public function cancel(int $id): ResponseInterface|RedirectResponse
    {
        $profile = (new CandidateProfileModel())->findByUserId((int) session()->get('user_id'));
        if ($profile === null) {
            return $this->forbiddenResponse();
        }

        $app = $this->findOwnedApplication($id, (int) $profile['id']);
        if ($app === null) {
            return $this->forbiddenResponse();
        }

        $note = trim((string) $this->request->getPost('note'));
        if (mb_strlen($note) > 1000) {
            return redirect()->to(site_url('pelamar/lamaran/' . $id))
                ->withInput()
                ->with('error', 'Alasan pembatalan maksimal 1000 karakter.');
        }

        $result = (new LamaranService())->transition(
            $id,
            'dibatalkan',
            'candidate',
            (int) session()->get('user_id'),
            $note !== '' ? $note : 'Lamaran dibatalkan oleh pelamar.'
        );

        if (! $result['ok']) {
            return redirect()->to(site_url('pelamar/lamaran/' . $id))
                ->with('error', $result['message']);
        }

        return redirect()->to(site_url('pelamar/lamaran/' . $id))
            ->with('success', $result['message']);
    }

    /**
     * Verifikasi kepemilikan lamaran melalui applications.candidate_id (T080, SP-16, Pasal IV.6).
     *
     * @return array<string, mixed>|null
     */
    private function findOwnedApplication(int $applicationId, int $candidateProfileId): ?array
    {
        return (new ApplicationModel())
            ->select(
                'applications.*, jobs.title AS job_title, jobs.description AS job_description, ' .
                'jobs.city AS job_city, jobs.district AS job_district, jobs.work_mode AS job_work_mode, ' .
                'jobs.salary_min AS job_salary_min, jobs.salary_max AS job_salary_max, jobs.status AS job_status, ' .
                'companies.name AS company_name, companies.industry AS company_industry, companies.logo_path AS company_logo, ' .
                'matches.match_score, matches.score_breakdown, matches.matched_at'
            )
            ->join('jobs', 'jobs.id = applications.job_id')
            ->join('companies', 'companies.id = jobs.company_id')
            ->join('matches', 'matches.id = applications.match_id')
            ->where('applications.id', $applicationId)
            ->where('applications.candidate_id', $candidateProfileId)
            ->first();
    }

    private function forbiddenResponse(): ResponseInterface
    {
        return $this->response
            ->setStatusCode(403)
            ->setBody(view('errors/forbidden', [
                'title'   => 'Akses Ditolak - JobConnect',
                'message' => 'Akses ditolak. Lamaran ini tidak ditemukan atau bukan milik akun Anda.',
                'backUrl' => site_url('pelamar/lamaran'),
            ]));
    }
}
