<?php

namespace App\Controllers\Rekruter;

use App\Controllers\BaseController;
use App\Models\CompanyModel;
use App\Models\JobModel;
use App\Services\DeckService;
use App\Services\MatchService;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

class DeckController extends BaseController
{
    public function index(?int $jobId = null)
    {
        $company = $this->requireCompany();
        if ($company instanceof RedirectResponse) {
            return $company;
        }

        $publishedJobs = (new JobModel())
            ->where('company_id', (int) $company['id'])
            ->where('status', 'published')
            ->orderBy('published_at', 'DESC')
            ->findAll();

        $activeJob = null;
        if ($jobId !== null) {
            foreach ($publishedJobs as $j) {
                if ((int) $j['id'] === $jobId) {
                    $activeJob = $j;
                    break;
                }
            }
            if ($activeJob === null) {
                return redirect()->to(site_url('rekruter/deck'))
                    ->with('error', 'Lowongan tidak ditemukan, bukan milik perusahaan Anda, atau tidak berstatus Tayang.');
            }
        } elseif (! empty($publishedJobs)) {
            $activeJob = $publishedJobs[0];
        }

        return view('rekruter/deck', [
            'title'         => 'Deck Kandidat - Rekruter JobConnect',
            'company'       => $company,
            'publishedJobs' => $publishedJobs,
            'activeJob'     => $activeJob,
            'actorRole'     => 'recruiter',
            'cardsEndpoint' => $activeJob ? site_url('rekruter/deck/' . $activeJob['id'] . '/cards') : '',
            'swipeEndpoint' => $activeJob ? site_url('rekruter/deck/' . $activeJob['id'] . '/swipe') : '',
            'matchListUrl'  => site_url('rekruter/match'),
        ]);
    }

    public function cards(int $jobId): ResponseInterface
    {
        $companyId = session()->get('company_id');
        if (empty($companyId)) {
            return $this->response->setStatusCode(403)->setJSON([
                'ok'      => false,
                'message' => 'Lengkapi profil perusahaan terlebih dahulu.',
                'cards'   => [],
            ]);
        }

        $job = (new JobModel())->find($jobId);
        if ($job === null || (int) $job['company_id'] !== (int) $companyId) {
            return $this->response->setStatusCode(403)->setJSON([
                'ok'      => false,
                'message' => 'Akses ditolak. Lowongan ini bukan milik perusahaan Anda.',
                'cards'   => [],
            ]);
        }

        $excludeIds = $this->parseExcludeIds((string) $this->request->getGet('exclude'));
        $limit      = (int) ($this->request->getGet('limit') ?: DeckService::DEFAULT_LIMIT);
        $cards      = (new DeckService())->getRecruiterDeck($jobId, (int) $companyId, $limit, $excludeIds);

        return $this->response->setJSON([
            'ok'    => true,
            'count' => count($cards),
            'cards' => $cards,
        ]);
    }

    public function swipe(int $jobId): ResponseInterface
    {
        $companyId = session()->get('company_id');
        if (empty($companyId)) {
            return $this->jsonWithCsrf(403, [
                'ok'      => false,
                'message' => 'Lengkapi profil perusahaan terlebih dahulu.',
            ]);
        }

        $job = (new JobModel())->find($jobId);
        if ($job === null || (int) $job['company_id'] !== (int) $companyId) {
            return $this->jsonWithCsrf(403, [
                'ok'      => false,
                'message' => 'Akses ditolak. Lowongan ini bukan milik perusahaan Anda.',
            ]);
        }

        $payload     = $this->readPayload();
        $candidateId = (int) ($payload['target_id'] ?? $payload['candidate_id'] ?? 0);
        $direction   = trim((string) ($payload['direction'] ?? ''));

        if ($candidateId <= 0 || ! in_array($direction, ['right', 'left'], true)) {
            return $this->jsonWithCsrf(422, [
                'ok'      => false,
                'message' => 'Data swipe kandidat tidak valid.',
            ]);
        }

        $result = (new MatchService())->recordSwipe(
            'recruiter',
            $candidateId,
            $jobId,
            $direction,
            (int) session()->get('user_id')
        );

        return $this->jsonWithCsrf($result['status_code'], [
            'ok'             => $result['ok'],
            'duplicate'      => $result['duplicate'],
            'matched'        => $result['matched'],
            'match_id'       => $result['match_id'],
            'application_id' => $result['application_id'],
            'match_score'    => $result['match_score'],
            'message'        => $result['message'],
            'match_list_url' => site_url('rekruter/match'),
        ]);
    }

    /**
     * @return array<string, mixed>|RedirectResponse
     */
    private function requireCompany()
    {
        $companyId = session()->get('company_id');
        if (empty($companyId)) {
            return redirect()->to(site_url('rekruter/perusahaan'))
                ->with('warning', 'Lengkapi profil perusahaan Anda terlebih dahulu sebelum membuka Deck Kandidat.');
        }

        $company = (new CompanyModel())->find((int) $companyId);
        if ($company === null) {
            return redirect()->to(site_url('rekruter/perusahaan'))
                ->with('warning', 'Data perusahaan tidak ditemukan.');
        }

        return $company;
    }

    /**
     * @return list<int>
     */
    private function parseExcludeIds(string $raw): array
    {
        if (trim($raw) === '') {
            return [];
        }

        return array_values(array_unique(array_filter(array_map('intval', explode(',', $raw)), static fn (int $v) => $v > 0)));
    }

    /**
     * @return array<string, mixed>
     */
    private function readPayload(): array
    {
        $json = $this->request->getJSON(true);
        if (is_array($json) && ! empty($json)) {
            return $json;
        }

        return $this->request->getPost() ?? [];
    }

    /**
     * @param array<string, mixed> $body
     */
    private function jsonWithCsrf(int $statusCode, array $body): ResponseInterface
    {
        $body['csrf_token']  = csrf_hash();
        $body['csrf_header'] = csrf_header();

        return $this->response->setStatusCode($statusCode)->setJSON($body);
    }
}
