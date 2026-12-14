<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\JobCategoryModel;
use App\Models\JobModel;
use CodeIgniter\HTTP\RedirectResponse;

class KategoriController extends BaseController
{
    public function index()
    {
        $keyword = trim((string) $this->request->getGet('q'));

        $builder = (new JobCategoryModel())
            ->select('job_categories.*, COUNT(jobs.id) AS jobs_count')
            ->join('jobs', 'jobs.category_id = job_categories.id', 'left')
            ->groupBy('job_categories.id')
            ->orderBy('job_categories.name', 'ASC');

        if ($keyword !== '') {
            $builder->like('job_categories.name', $keyword);
        }

        return view('admin/kategori/index', [
            'title'      => 'Kelola Kategori Lowongan - Admin JobConnect',
            'categories' => $builder->findAll(),
            'keyword'    => $keyword,
        ]);
    }

    public function create()
    {
        return view('admin/kategori/form', [
            'title'    => 'Tambah Kategori Lowongan - Admin JobConnect',
            'category' => null,
            'action'   => site_url('admin/kategori/simpan'),
        ]);
    }

    public function store(): RedirectResponse
    {
        $input = [
            'name' => trim((string) $this->request->getPost('name')),
        ];

        $rules = [
            'name' => 'required|min_length[2]|max_length[100]|is_unique[job_categories.name]',
        ];

        $messages = [
            'name' => [
                'required'   => 'Nama kategori wajib diisi.',
                'min_length' => 'Nama kategori minimal 2 karakter.',
                'max_length' => 'Nama kategori maksimal 100 karakter.',
                'is_unique'  => 'Nama kategori tersebut sudah tersedia.',
            ],
        ];

        $validation = service('validation');
        $validation->setRules($rules, $messages);

        if (! $validation->run($input)) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $model = new JobCategoryModel();
        $model->insert([
            'name' => $input['name'],
            'slug' => generate_unique_slug($model, $input['name']),
        ]);

        return redirect()->to(site_url('admin/kategori'))
            ->with('success', 'Kategori lowongan "' . $input['name'] . '" berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $category = (new JobCategoryModel())->find($id);
        if ($category === null) {
            return redirect()->to(site_url('admin/kategori'))
                ->with('error', 'Kategori lowongan tidak ditemukan.');
        }

        return view('admin/kategori/form', [
            'title'    => 'Ubah Kategori Lowongan - Admin JobConnect',
            'category' => $category,
            'action'   => site_url('admin/kategori/' . $id . '/perbarui'),
        ]);
    }

    public function update(int $id): RedirectResponse
    {
        $model    = new JobCategoryModel();
        $category = $model->find($id);
        if ($category === null) {
            return redirect()->to(site_url('admin/kategori'))
                ->with('error', 'Kategori lowongan tidak ditemukan.');
        }

        $input = [
            'name' => trim((string) $this->request->getPost('name')),
        ];

        $rules = [
            'name' => "required|min_length[2]|max_length[100]|is_unique[job_categories.name,id,{$id}]",
        ];

        $messages = [
            'name' => [
                'required'   => 'Nama kategori wajib diisi.',
                'min_length' => 'Nama kategori minimal 2 karakter.',
                'max_length' => 'Nama kategori maksimal 100 karakter.',
                'is_unique'  => 'Nama kategori tersebut sudah digunakan kategori lain.',
            ],
        ];

        $validation = service('validation');
        $validation->setRules($rules, $messages);

        if (! $validation->run($input)) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $model->update($id, [
            'name' => $input['name'],
            'slug' => generate_unique_slug($model, $input['name'], $id),
        ]);

        return redirect()->to(site_url('admin/kategori'))
            ->with('success', 'Kategori lowongan berhasil diperbarui.');
    }

    public function delete(int $id): RedirectResponse
    {
        $model    = new JobCategoryModel();
        $category = $model->find($id);
        if ($category === null) {
            return redirect()->to(site_url('admin/kategori'))
                ->with('error', 'Kategori lowongan tidak ditemukan.');
        }

        $jobsCount = (new JobModel())->where('category_id', $id)->countAllResults();
        if ($jobsCount > 0) {
            return redirect()->to(site_url('admin/kategori'))
                ->with('error', sprintf(
                    'Kategori "%s" tidak dapat dihapus karena masih dipakai oleh %d lowongan.',
                    $category['name'],
                    $jobsCount
                ));
        }

        $model->delete($id);

        return redirect()->to(site_url('admin/kategori'))
            ->with('success', 'Kategori lowongan "' . $category['name'] . '" berhasil dihapus.');
    }
}
