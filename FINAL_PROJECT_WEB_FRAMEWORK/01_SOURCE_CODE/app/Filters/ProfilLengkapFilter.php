<?php

namespace App\Filters;

use App\Models\CandidateProfileModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class ProfilLengkapFilter implements FilterInterface
{
    /**
     * Menahan akses pelamar ke deck lowongan selama biodata dan kuesioner kebiasaan belum lengkap.
     *
     * @param list<string>|null $arguments
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        $userId = session()->get('user_id');
        if (empty($userId)) {
            return redirect()->to(site_url('masuk'))
                ->with('error', 'Silakan masuk terlebih dahulu.');
        }

        $profileModel = new CandidateProfileModel();
        $profile      = $profileModel->findByUserId((int) $userId);

        if ($profile === null || (int) $profile['is_complete'] !== 1) {
            if ($request instanceof IncomingRequest && ($request->isAJAX() || str_contains($request->getHeaderLine('Accept'), 'application/json'))) {
                return service('response')
                    ->setStatusCode(403)
                    ->setJSON([
                        'status'   => 'error',
                        'message'  => 'Lengkapi biodata dan kuesioner kebiasaan kerja Anda terlebih dahulu sebelum membuka deck lowongan.',
                        'redirect' => site_url('pelamar/profil'),
                    ]);
            }

            return redirect()->to(site_url('pelamar/profil'))
                ->with('warning', 'Lengkapi biodata dan kuesioner kebiasaan kerja Anda terlebih dahulu sebelum membuka deck lowongan.');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
