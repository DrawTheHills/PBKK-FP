<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SkillModel;
use CodeIgniter\HTTP\RedirectResponse;

class KeterampilanController extends BaseController
{
    public function index()
    {
        $keyword = trim((string) $this->request->getGet('q'));

        $builder = (new SkillModel())
            ->select('skills.*, COUNT(DISTINCT candidate_skills.id) AS candidate_count, COUNT(DISTINCT job_skills.id) AS job_count')
            ->join('candidate_skills', 'candidate_skills.skill_id = skills.id', 'left')
            ->join('job_skills', 'job_skills.skill_id = skills.id', 'left')
            ->groupBy('skills.id')
            ->orderBy('skills.name', 'ASC');

        if ($keyword !== '') {
            $builder->like('skills.name', $keyword);
        }

        return view('admin/keterampilan/index', [
            'title'   => 'Kelola Keterampilan - Admin JobConnect',
            'skills'  => $builder->findAll(),
            'keyword' => $keyword,
        ]);
    }

    public function create()
    {
        return view('admin/keterampilan/form', [
            'title'  => 'Tambah Keterampilan - Admin JobConnect',
            'skill'  => null,
            'action' => site_url('admin/keterampilan/simpan'),
        ]);
    }

    public function store(): RedirectResponse
    {
        $input = [
            'name' => trim((string) $this->request->getPost('name')),
        ];

        $rules = [
            'name' => 'required|min_length[2]|max_length[80]|is_unique[skills.name]',
        ];

        $messages = [
            'name' => [
                'required'   => 'Nama keterampilan wajib diisi.',
                'min_length' => 'Nama keterampilan minimal 2 karakter.',
                'max_length' => 'Nama keterampilan maksimal 80 karakter.',
                'is_unique'  => 'Keterampilan tersebut sudah ada dalam daftar.',
            ],
        ];

        $validation = service('validation');
        $validation->setRules($rules, $messages);

        if (! $validation->run($input)) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $model = new SkillModel();
        $model->insert([
            'name' => $input['name'],
            'slug' => generate_unique_slug($model, $input['name']),
        ]);

        return redirect()->to(site_url('admin/keterampilan'))
            ->with('success', 'Keterampilan "' . $input['name'] . '" berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $skill = (new SkillModel())->find($id);
        if ($skill === null) {
            return redirect()->to(site_url('admin/keterampilan'))
                ->with('error', 'Data keterampilan tidak ditemukan.');
        }

        return view('admin/keterampilan/form', [
            'title'  => 'Ubah Keterampilan - Admin JobConnect',
            'skill'  => $skill,
            'action' => site_url('admin/keterampilan/' . $id . '/perbarui'),
        ]);
    }

    public function update(int $id): RedirectResponse
    {
        $model = new SkillModel();
        $skill = $model->find($id);
        if ($skill === null) {
            return redirect()->to(site_url('admin/keterampilan'))
                ->with('error', 'Data keterampilan tidak ditemukan.');
        }

        $input = [
            'name' => trim((string) $this->request->getPost('name')),
        ];

        $rules = [
            'name' => "required|min_length[2]|max_length[80]|is_unique[skills.name,id,{$id}]",
        ];

        $messages = [
            'name' => [
                'required'   => 'Nama keterampilan wajib diisi.',
                'min_length' => 'Nama keterampilan minimal 2 karakter.',
                'max_length' => 'Nama keterampilan maksimal 80 karakter.',
                'is_unique'  => 'Nama keterampilan tersebut sudah dipakai.',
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

        return redirect()->to(site_url('admin/keterampilan'))
            ->with('success', 'Keterampilan berhasil diperbarui.');
    }

    public function delete(int $id): RedirectResponse
    {
        $model = new SkillModel();
        $skill = $model->find($id);
        if ($skill === null) {
            return redirect()->to(site_url('admin/keterampilan'))
                ->with('error', 'Data keterampilan tidak ditemukan.');
        }

        $model->delete($id);

        return redirect()->to(site_url('admin/keterampilan'))
            ->with('success', 'Keterampilan "' . $skill['name'] . '" berhasil dihapus.');
    }
}
