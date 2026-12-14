<?php

namespace App\Controllers\Pelamar;

use App\Controllers\BaseController;
use App\Models\CandidateProfileModel;
use App\Services\DeckService;
use App\Services\MatchService;
use CodeIgniter\HTTP\ResponseInterface;

class DeckController extends BaseController
{
    public function index()
    {
        return view('pelamar/deck', [
            'title'         => 'Deck Lowongan - JobConnect',
            'actorRole'     => 'candidate',
            'cardsEndpoint' => site_url('pelamar/deck/cards'),
            'swipeEndpoint' => site_url('pelamar/deck/swipe'),
            'matchListUrl'  => site_url('pelamar/match'),
        ]);
    }

    public function cards(): ResponseInterface
    {
        $profile = (new CandidateProfileModel())->findByUserId((int) session()->get('user_id'));
        if ($profile === null || (int) $profile['is_complete'] !== 1) {
            return $this->response->setStatusCode(403)->setJSON([
                'ok'      => false,
                'message' => 'Lengkapi biodata dan kuesioner kebiasaan kerja Anda terlebih dahulu.',
                'cards'   => [],
            ]);
        }

        $excludeIds = $this->parseExcludeIds((string) $this->request->getGet('exclude'));
        $limit      = (int) ($this->request->getGet('limit') ?: DeckService::DEFAULT_LIMIT);
        $cards      = (new DeckService())->getCandidateDeck((int) $profile['id'], $limit, $excludeIds);

        // T084 (FR-056): Tambah view_count secara atomik untuk setiap lowongan yang ditayangkan di deck pelamar
        if (! empty($cards)) {
            $shownJobIds = array_values(array_unique(array_map(
                static fn (array $card): int => (int) $card['job_id'],
                $cards
            )));
            if (! empty($shownJobIds)) {
                $db           = db_connect();
                $placeholders = implode(',', array_fill(0, count($shownJobIds), '?'));
                $db->query(
                    "UPDATE `jobs` SET `view_count` = `view_count` + 1 WHERE `id` IN ({$placeholders})",
                    $shownJobIds
                );
            }
        }

        return $this->response->setJSON([
            'ok'    => true,
            'count' => count($cards),
            'cards' => $cards,
        ]);
    }

    public function swipe(): ResponseInterface
    {
        $profile = (new CandidateProfileModel())->findByUserId((int) session()->get('user_id'));
        if ($profile === null || (int) $profile['is_complete'] !== 1) {
            return $this->jsonWithCsrf(403, [
                'ok'      => false,
                'message' => 'Lengkapi profil dan kuesioner kebiasaan Anda terlebih dahulu.',
            ]);
        }

        $payload   = $this->readPayload();
        $jobId     = (int) ($payload['target_id'] ?? $payload['job_id'] ?? 0);
        $direction = trim((string) ($payload['direction'] ?? ''));

        if ($jobId <= 0 || ! in_array($direction, ['right', 'left'], true)) {
            return $this->jsonWithCsrf(422, [
                'ok'      => false,
                'message' => 'Data swipe tidak lengkap atau arah tidak valid.',
            ]);
        }

        $result = (new MatchService())->recordSwipe(
            'candidate',
            (int) $profile['id'],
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
            'match_list_url' => site_url('pelamar/match'),
        ]);
    }

    /**
     * @return list<int>
     */
    private function parseExcludeIds(string $raw): array
    {
        if (trim($raw) === '') {
            return [];
        }

        $parts = explode(',', $raw);

        return array_values(array_unique(array_filter(array_map('intval', $parts), static fn (int $v) => $v > 0)));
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
