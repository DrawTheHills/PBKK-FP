<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

class PenggunaController extends BaseController
{
    public function index()
    {
        $roleFilter   = trim((string) $this->request->getGet('role'));
        $statusFilter = trim((string) $this->request->getGet('status'));
        $keyword      = trim((string) $this->request->getGet('q'));

        $builder = (new UserModel())
            ->select('users.*, companies.name AS company_name')
            ->join('companies', 'companies.id = users.company_id', 'left')
            ->orderBy('users.created_at', 'DESC');

        if (in_array($roleFilter, ['admin', 'recruiter', 'candidate'], true)) {
            $builder->where('users.role', $roleFilter);
        }

        if ($statusFilter === 'active') {
            $builder->where('users.is_active', 1);
        } elseif ($statusFilter === 'inactive') {
            $builder->where('users.is_active', 0);
        }

        if ($keyword !== '') {
            $builder->groupStart()
                ->like('users.name', $keyword)
                ->orLike('users.email', $keyword)
                ->groupEnd();
        }

        return view('admin/pengguna/index', [
            'title'        => 'Kelola Pengguna - Admin JobConnect',
            'users'        => $builder->findAll(),
            'roleFilter'   => $roleFilter,
            'statusFilter' => $statusFilter,
            'keyword'      => $keyword,
        ]);
    }

    public function toggleStatus(int $id): RedirectResponse
    {
        $currentAdminId = (int) session()->get('user_id');
        if ($id === $currentAdminId) {
            return redirect()->to(site_url('admin/pengguna'))
                ->with('error', 'Anda tidak dapat menonaktifkan akun admin yang sedang Anda gunakan.');
        }

        $userModel = new UserModel();
        $user      = $userModel->find($id);

        if ($user === null) {
            return redirect()->to(site_url('admin/pengguna'))
                ->with('error', 'Data pengguna tidak ditemukan.');
        }

        $newStatus = (int) $user['is_active'] === 1 ? 0 : 1;
        $userModel->update($id, ['is_active' => $newStatus]);

        $statusLabel = $newStatus === 1 ? 'diaktifkan kembali' : 'dinonaktifkan';

        return redirect()->to(site_url('admin/pengguna'))
            ->with('success', sprintf('Akun %s (%s) berhasil %s.', $user['name'], $user['email'], $statusLabel));
    }
}
