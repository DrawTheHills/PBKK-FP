<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CompanyModel;
use CodeIgniter\HTTP\RedirectResponse;

class PerusahaanController extends BaseController
{
    public function index()
    {
        $statusFilter = trim((string) $this->request->getGet('status'));
        $keyword      = trim((string) $this->request->getGet('q'));

        $builder = (new CompanyModel())
            ->select('companies.*, COUNT(DISTINCT jobs.id) AS jobs_count, COUNT(DISTINCT users.id) AS recruiters_count')
            ->join('jobs', 'jobs.company_id = companies.id', 'left')
            ->join('users', 'users.company_id = companies.id', 'left')
            ->groupBy('companies.id')
            ->orderBy('companies.created_at', 'DESC');

        if ($statusFilter === 'verified') {
            $builder->where('companies.verified_at IS NOT NULL', null, false);
        } elseif ($statusFilter === 'unverified') {
            $builder->where('companies.verified_at IS NULL', null, false);
        }

        if ($keyword !== '') {
            $builder->groupStart()
                ->like('companies.name', $keyword)
                ->orLike('companies.industry', $keyword)
                ->orLike('companies.city', $keyword)
                ->groupEnd();
        }

        return view('admin/perusahaan/index', [
            'title'        => 'Verifikasi Perusahaan - Admin JobConnect',
            'companies'    => $builder->findAll(),
            'statusFilter' => $statusFilter,
            'keyword'      => $keyword,
        ]);
    }

    public function verify(int $id): RedirectResponse
    {
        $model   = new CompanyModel();
        $company = $model->find($id);
        if ($company === null) {
            return redirect()->to(site_url('admin/perusahaan'))
                ->with('error', 'Data perusahaan tidak ditemukan.');
        }

        $model->update($id, ['verified_at' => date('Y-m-d H:i:s')]);

        return redirect()->to(site_url('admin/perusahaan'))
            ->with('success', 'Perusahaan "' . $company['name'] . '" telah diverifikasi dan kini dapat menayangkan lowongan.');
    }

    public function revoke(int $id): RedirectResponse
    {
        $model   = new CompanyModel();
        $company = $model->find($id);
        if ($company === null) {
            return redirect()->to(site_url('admin/perusahaan'))
                ->with('error', 'Data perusahaan tidak ditemukan.');
        }

        $model->update($id, ['verified_at' => null]);

        return redirect()->to(site_url('admin/perusahaan'))
            ->with('warning', 'Verifikasi perusahaan "' . $company['name'] . '" telah dicabut. Lowongan perusahaan ini tidak akan masuk deck pelamar.');
    }
}
