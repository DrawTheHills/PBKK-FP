<?php

namespace App\Filters;

use App\Models\UserModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    /**
     * Memastikan pengguna sudah masuk, berstatus aktif, dan memiliki peran yang diizinkan.
     *
     * @param list<string>|null $arguments
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        $userId  = $session->get('user_id');

        if (empty($userId)) {
            if ($this->wantsJson($request)) {
                return service('response')
                    ->setStatusCode(401)
                    ->setJSON([
                        'status'  => 'error',
                        'message' => 'Sesi berakhir. Silakan masuk kembali.',
                    ]);
            }

            return redirect()->to(site_url('masuk'))
                ->with('error', 'Silakan masuk terlebih dahulu untuk mengakses halaman tersebut.');
        }

        $userModel = new UserModel();
        $user      = $userModel->find((int) $userId);

        if ($user === null || (int) $user['is_active'] !== 1) {
            $session->destroy();

            if ($this->wantsJson($request)) {
                return service('response')
                    ->setStatusCode(403)
                    ->setJSON([
                        'status'  => 'error',
                        'message' => 'Akun Anda sedang dinonaktifkan. Hubungi admin untuk informasi lebih lanjut.',
                    ]);
            }

            return redirect()->to(site_url('masuk'))
                ->with('error', 'Akun Anda sedang dinonaktifkan. Hubungi admin untuk informasi lebih lanjut.');
        }

        // Sinkronkan informasi penting dari basis data agar perubahan peran/perusahaan langsung berlaku.
        $session->set([
            'user_name'  => $user['name'],
            'user_email' => $user['email'],
            'user_role'  => $user['role'],
            'company_id' => $user['company_id'],
        ]);

        if (! empty($arguments) && ! in_array($user['role'], $arguments, true)) {
            if ($this->wantsJson($request)) {
                return service('response')
                    ->setStatusCode(403)
                    ->setJSON([
                        'status'  => 'error',
                        'message' => 'Akses ditolak. Anda tidak memiliki izin untuk tindakan ini.',
                    ]);
            }

            return redirect()->to(self::homePathForRole($user['role']))
                ->with('error', 'Akses ditolak. Anda diarahkan kembali ke halaman sesuai peran Anda.');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }

    public static function homePathForRole(string $role): string
    {
        return match ($role) {
            'admin'     => site_url('admin/dashboard'),
            'recruiter' => site_url('rekruter/dashboard'),
            default     => site_url('pelamar/dashboard'),
        };
    }

    private function wantsJson(RequestInterface $request): bool
    {
        if (! $request instanceof IncomingRequest) {
            return false;
        }

        return $request->isAJAX()
            || str_contains($request->getHeaderLine('Accept'), 'application/json');
    }
}
