<?php

namespace App\Controllers;

use App\Filters\RoleFilter;
use App\Models\CandidateProfileModel;
use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

class AuthController extends BaseController
{
    public function loginForm()
    {
        if (session()->get('user_id')) {
            return redirect()->to(RoleFilter::homePathForRole((string) session()->get('user_role')));
        }

        return view('auth/login', [
            'title' => 'Masuk - JobConnect',
        ]);
    }

    public function login(): RedirectResponse
    {
        $input = [
            'email'    => strtolower(trim((string) $this->request->getPost('email'))),
            'password' => (string) $this->request->getPost('password'),
        ];

        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required',
        ];

        $messages = [
            'email' => [
                'required'    => 'Alamat surel wajib diisi.',
                'valid_email' => 'Format alamat surel tidak valid.',
            ],
            'password' => [
                'required' => 'Kata sandi wajib diisi.',
            ],
        ];

        $validation = service('validation');
        $validation->setRules($rules, $messages);

        if (! $validation->run($input)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $validation->getErrors());
        }

        $userModel = new UserModel();
        $user      = $userModel->findByEmail($input['email']);

        if ($user === null || ! password_verify($input['password'], (string) $user['password_hash'])) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Surel atau kata sandi yang Anda masukkan tidak sesuai.');
        }

        if ((int) $user['is_active'] !== 1) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Akun Anda sedang dinonaktifkan oleh admin. Silakan hubungi pengelola platform.');
        }

        $this->establishSession($user);

        return redirect()->to(RoleFilter::homePathForRole((string) $user['role']))
            ->with('success', 'Selamat datang kembali, ' . $user['name'] . '.');
    }

    public function registerForm()
    {
        if (session()->get('user_id')) {
            return redirect()->to(RoleFilter::homePathForRole((string) session()->get('user_role')));
        }

        return view('auth/register', [
            'title' => 'Daftar Akun - JobConnect',
        ]);
    }

    public function register(): RedirectResponse
    {
        $input = [
            'name'             => trim((string) $this->request->getPost('name')),
            'email'            => strtolower(trim((string) $this->request->getPost('email'))),
            'role'             => trim((string) $this->request->getPost('role')),
            'password'         => (string) $this->request->getPost('password'),
            'password_confirm' => (string) $this->request->getPost('password_confirm'),
        ];

        $rules = [
            'name'             => 'required|min_length[3]|max_length[100]',
            'email'            => 'required|valid_email|max_length[150]|is_unique[users.email]',
            'role'             => 'required|in_list[candidate,recruiter]',
            'password'         => 'required|min_length[8]|max_length[72]',
            'password_confirm' => 'required|matches[password]',
        ];

        $messages = [
            'name' => [
                'required'   => 'Nama lengkap wajib diisi.',
                'min_length' => 'Nama lengkap minimal terdiri dari 3 karakter.',
                'max_length' => 'Nama lengkap maksimal 100 karakter.',
            ],
            'email' => [
                'required'    => 'Alamat surel wajib diisi.',
                'valid_email' => 'Format alamat surel tidak valid.',
                'max_length'  => 'Alamat surel maksimal 150 karakter.',
                'is_unique'   => 'Surel tersebut sudah terpakai. Gunakan surel lain atau silakan masuk.',
            ],
            'role' => [
                'required' => 'Peran akun wajib dipilih.',
                'in_list'  => 'Peran pendaftaran hanya tersedia untuk Pelamar atau Rekruter.',
            ],
            'password' => [
                'required'   => 'Kata sandi wajib diisi.',
                'min_length' => 'Kata sandi minimal terdiri dari 8 karakter.',
                'max_length' => 'Kata sandi maksimal 72 karakter.',
            ],
            'password_confirm' => [
                'required' => 'Konfirmasi kata sandi wajib diisi.',
                'matches'  => 'Konfirmasi kata sandi tidak sama dengan kata sandi.',
            ],
        ];

        $validation = service('validation');
        $validation->setRules($rules, $messages);

        if (! $validation->run($input)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $validation->getErrors());
        }

        $db           = db_connect();
        $userModel    = new UserModel();
        $profileModel = new CandidateProfileModel();

        $db->transBegin();

        $userId = $userModel->insert([
            'company_id'    => null,
            'name'          => $input['name'],
            'email'         => $input['email'],
            'password_hash' => password_hash($input['password'], PASSWORD_DEFAULT),
            'role'          => $input['role'],
            'is_active'     => 1,
        ], true);

        if (! $userId) {
            $db->transRollback();

            return redirect()->back()
                ->withInput()
                ->with('error', 'Pendaftaran gagal diproses. Silakan coba beberapa saat lagi.');
        }

        if ($input['role'] === 'candidate') {
            $profileCreated = $profileModel->insert([
                'user_id'     => (int) $userId,
                'is_complete' => 0,
            ]);

            if (! $profileCreated) {
                $db->transRollback();

                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Gagal menyiapkan profil pelamar. Silakan coba lagi.');
            }
        }

        if ($db->transStatus() === false) {
            $db->transRollback();

            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kendala saat menyimpan akun Anda.');
        }

        $db->transCommit();

        $user = $userModel->find((int) $userId);
        $this->establishSession($user);

        if ($input['role'] === 'candidate') {
            return redirect()->to(site_url('pelamar/profil'))
                ->with('success', 'Pendaftaran berhasil! Lengkapi biodata dan kuesioner kebiasaan kerja Anda untuk membuka deck lowongan.');
        }

        return redirect()->to(site_url('rekruter/dashboard'))
            ->with('success', 'Pendaftaran akun rekruter berhasil! Selamat datang di JobConnect.');
    }

    public function logout(): RedirectResponse
    {
        session()->destroy();

        return redirect()->to(site_url('masuk'))
            ->with('success', 'Anda telah keluar dari JobConnect.');
    }

    private function establishSession(array $user): void
    {
        $session = session();
        $session->regenerate(true);
        $session->set([
            'user_id'    => (int) $user['id'],
            'user_name'  => $user['name'],
            'user_email' => $user['email'],
            'user_role'  => $user['role'],
            'company_id' => $user['company_id'] !== null ? (int) $user['company_id'] : null,
        ]);
    }
}
