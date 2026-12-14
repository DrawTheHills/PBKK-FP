<?php

namespace App\Controllers\Rekruter;

use App\Controllers\BaseController;
use App\Models\ApplicationModel;
use App\Models\ApplicationStatusLogModel;
use App\Models\CandidateSkillModel;
use App\Models\JobModel;
use App\Services\LamaranService;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

class LamaranController extends BaseController
{
    public function index()
    {
        $companyId = session()->get('company_id');
        if (empty($companyId)) {
            return redirect()->to(site_url('rekruter/perusahaan'))
                ->with('warning', 'Lengkapi profil perusahaan Anda terlebih dahulu untuk mengelola lamaran.');
        }

        $statusFilter = trim((string) $this->request->getGet('status'));
        $jobFilter    = (int) $this->request->getGet('job_id');

        $jobs = (new JobModel())
            ->where('company_id', (int) $companyId)
            ->orderBy('created_at', 'DESC')
            ->findAll();

        $builder = (new ApplicationModel())
            ->select(
                'applications.*, jobs.title AS job_title, jobs.status AS job_status, ' .
                'matches.match_score, matches.matched_at, ' .
                'candidate_profiles.headline AS candidate_headline, candidate_profiles.city AS candidate_city, ' .
                'candidate_profiles.district AS candidate_district, candidate_profiles.photo_path AS candidate_photo, ' .
                'users.name AS candidate_name, users.email AS candidate_email'
            )
            ->join('jobs', 'jobs.id = applications.job_id')
            ->join('matches', 'matches.id = applications.match_id')
            ->join('candidate_profiles', 'candidate_profiles.id = applications.candidate_id')
            ->join('users', 'users.id = candidate_profiles.user_id')
            ->where('jobs.company_id', (int) $companyId)
            ->orderBy('applications.updated_at', 'DESC');

        if ($jobFilter > 0) {
            $builder->where('applications.job_id', $jobFilter);
        }

        if (in_array($statusFilter, ['baru', 'penyaringan', 'wawancara', 'penawaran', 'diterima', 'ditolak', 'dibatalkan'], true)) {
            $builder->where('applications.status', $statusFilter);
        }

        return view('rekruter/lamaran/index', [
            'title'        => 'Kelola Lamaran - Rekruter JobConnect',
            'applications' => $builder->findAll(),
            'jobs'         => $jobs,
            'jobFilter'    => $jobFilter,
            'statusFilter' => $statusFilter,
            'options'      => jc_options(),
        ]);
    }

    public function show(int $id)
    {
        $companyId = session()->get('company_id');
        if (empty($companyId)) {
            return redirect()->to(site_url('rekruter/perusahaan'))
                ->with('warning', 'Lengkapi profil perusahaan Anda terlebih dahulu.');
        }

        $app = $this->findOwnedApplication($id, (int) $companyId);
        if ($app === null) {
            return $this->forbiddenResponse();
        }

        $service        = new LamaranService();
        $allowedNext    = $service->getAllowedNextStatuses((string) $app['status'], 'recruiter');
        $breakdown      = json_decode((string) ($app['score_breakdown'] ?? '[]'), true);
        $candidateSkills = (new CandidateSkillModel())
            ->select('skills.name')
            ->join('skills', 'skills.id = candidate_skills.skill_id')
            ->where('candidate_skills.candidate_id', (int) $app['candidate_id'])
            ->orderBy('skills.name', 'ASC')
            ->findColumn('name') ?? [];

        $logs = (new ApplicationStatusLogModel())
            ->select('application_status_logs.*, users.name AS actor_name, users.role AS actor_role')
            ->join('users', 'users.id = application_status_logs.changed_by', 'left')
            ->where('application_status_logs.application_id', $id)
            ->orderBy('application_status_logs.created_at', 'ASC')
            ->orderBy('application_status_logs.id', 'ASC')
            ->findAll();

        return view('rekruter/lamaran/show', [
            'title'           => 'Detail Lamaran #' . $id . ' - Rekruter JobConnect',
            'app'             => $app,
            'breakdown'       => is_array($breakdown) ? $breakdown : [],
            'candidateSkills' => $candidateSkills,
            'allowedNext'     => $allowedNext,
            'isTerminal'      => $service->isTerminal((string) $app['status']),
            'logs'            => $logs,
        ]);
    }

    public function updateStatus(int $id): ResponseInterface|RedirectResponse
    {
        $companyId = session()->get('company_id');
        if (empty($companyId)) {
            return redirect()->to(site_url('rekruter/perusahaan'))
                ->with('warning', 'Lengkapi profil perusahaan Anda terlebih dahulu.');
        }

        $app = $this->findOwnedApplication($id, (int) $companyId);
        if ($app === null) {
            return $this->forbiddenResponse();
        }

        $toStatus = trim((string) $this->request->getPost('to_status'));
        $note     = trim((string) $this->request->getPost('note'));

        $validation = service('validation');
        $validation->setRules([
            'to_status' => 'required|in_list[baru,penyaringan,wawancara,penawaran,diterima,ditolak,dibatalkan]',
            'note'      => 'permit_empty|max_length[1000]',
        ], [
            'to_status' => [
                'required' => 'Tahap tujuan wajib dipilih.',
                'in_list'  => 'Status tujuan tidak valid.',
            ],
            'note' => [
                'max_length' => 'Catatan maksimal 1000 karakter.',
            ],
        ]);

        if (! $validation->run(['to_status' => $toStatus, 'note' => $note])) {
            return redirect()->to(site_url('rekruter/lamaran/' . $id))
                ->withInput()
                ->with('errors', $validation->getErrors());
        }

        $result = (new LamaranService())->transition(
            $id,
            $toStatus,
            'recruiter',
            (int) session()->get('user_id'),
            $note
        );

        if (! $result['ok']) {
            return redirect()->to(site_url('rekruter/lamaran/' . $id))
                ->withInput()
                ->with('error', $result['message']);
        }

        return redirect()->to(site_url('rekruter/lamaran/' . $id))
            ->with('success', $result['message']);
    }

    /**
     * Verifikasi kepemilikan lamaran melalui jobs.company_id (T080, SP-16, Pasal IV.6).
     *
     * @return array<string, mixed>|null
     */
    private function findOwnedApplication(int $applicationId, int $companyId): ?array
    {
        return (new ApplicationModel())
            ->select(
                'applications.*, jobs.title AS job_title, jobs.city AS job_city, jobs.district AS job_district, ' .
                'jobs.work_mode AS job_work_mode, jobs.status AS job_status, jobs.company_id AS job_company_id, ' .
                'matches.match_score, matches.score_breakdown, matches.matched_at, ' .
                'candidate_profiles.headline AS candidate_headline, candidate_profiles.bio AS candidate_bio, ' .
                'candidate_profiles.city AS candidate_city, candidate_profiles.district AS candidate_district, ' .
                'candidate_profiles.education_level AS candidate_education, candidate_profiles.experience_years AS candidate_experience, ' .
                'candidate_profiles.photo_path AS candidate_photo, ' .
                'users.name AS candidate_name, users.email AS candidate_email'
            )
            ->join('jobs', 'jobs.id = applications.job_id')
            ->join('matches', 'matches.id = applications.match_id')
            ->join('candidate_profiles', 'candidate_profiles.id = applications.candidate_id')
            ->join('users', 'users.id = candidate_profiles.user_id')
            ->where('applications.id', $applicationId)
            ->where('jobs.company_id', $companyId)
            ->first();
    }

    private function forbiddenResponse(): ResponseInterface
    {
        return $this->response
            ->setStatusCode(403)
            ->setBody(view('errors/forbidden', [
                'title'   => 'Akses Ditolak - JobConnect',
                'message' => 'Akses ditolak. Lamaran ini tidak ditemukan atau bukan milik perusahaan Anda.',
                'backUrl' => site_url('rekruter/lamaran'),
            ]));
    }
}
