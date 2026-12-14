<?php

namespace App\Controllers\Rekruter;

use App\Controllers\BaseController;
use App\Models\CompanyModel;
use App\Models\JobCategoryModel;
use App\Models\JobModel;
use App\Models\JobSkillModel;
use App\Models\SkillModel;
use CodeIgniter\HTTP\RedirectResponse;

class LowonganController extends BaseController
{
    public function index()
    {
        $company = $this->requireCompany();
        if ($company instanceof RedirectResponse) {
            return $company;
        }

        $statusFilter = trim((string) $this->request->getGet('status'));

        $builder = (new JobModel())
            ->select('jobs.*, job_categories.name AS category_name, COUNT(job_skills.id) AS skills_count')
            ->join('job_categories', 'job_categories.id = jobs.category_id', 'left')
            ->join('job_skills', 'job_skills.job_id = jobs.id', 'left')
            ->where('jobs.company_id', (int) $company['id'])
            ->groupBy('jobs.id')
            ->orderBy('jobs.created_at', 'DESC');

        if (in_array($statusFilter, ['draft', 'published', 'archived'], true)) {
            $builder->where('jobs.status', $statusFilter);
        }

        return view('rekruter/lowongan/index', [
            'title'        => 'Kelola Lowongan - Rekruter JobConnect',
            'company'      => $company,
            'jobs'         => $builder->findAll(),
            'statusFilter' => $statusFilter,
        ]);
    }

    public function create()
    {
        $company = $this->requireCompany();
        if ($company instanceof RedirectResponse) {
            return $company;
        }

        return view('rekruter/lowongan/form', [
            'title'           => 'Buat Lowongan Baru - Rekruter JobConnect',
            'company'         => $company,
            'job'             => null,
            'selectedSkills'  => [],
            'categories'      => (new JobCategoryModel())->orderBy('name', 'ASC')->findAll(),
            'skills'          => (new SkillModel())->orderBy('name', 'ASC')->findAll(),
            'options'         => jc_options(),
            'action'          => site_url('rekruter/lowongan/simpan'),
        ]);
    }

    public function store(): RedirectResponse
    {
        $company = $this->requireCompany();
        if ($company instanceof RedirectResponse) {
            return $company;
        }

        $validated = $this->validateJobInput();
        if ($validated instanceof RedirectResponse) {
            return $validated;
        }

        [$data, $skillIds] = $validated;

        $forcedDraft = false;
        if ($data['status'] === 'published' && empty($company['verified_at'])) {
            $data['status']       = 'draft';
            $data['published_at'] = null;
            $forcedDraft          = true;
        } elseif ($data['status'] === 'published') {
            $data['published_at'] = date('Y-m-d H:i:s');
        } else {
            $data['published_at'] = null;
        }

        $jobModel      = new JobModel();
        $jobSkillModel = new JobSkillModel();
        $db            = db_connect();

        $db->transBegin();

        $data['company_id'] = (int) $company['id'];
        $data['slug']       = generate_unique_slug($jobModel, $data['title']);
        $data['view_count'] = 0;

        $jobId = $jobModel->insert($data, true);
        if (! $jobId) {
            $db->transRollback();

            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan lowongan baru.');
        }

        $this->syncJobSkills($jobSkillModel, (int) $jobId, $skillIds);

        if ($db->transStatus() === false) {
            $db->transRollback();

            return redirect()->back()->withInput()->with('error', 'Terjadi kendala saat menyimpan lowongan.');
        }

        $db->transCommit();

        if ($forcedDraft) {
            return redirect()->to(site_url('rekruter/lowongan'))
                ->with('warning', 'Lowongan tersimpan sebagai Draf karena perusahaan Anda belum diverifikasi admin. Lowongan belum akan masuk ke deck pelamar.');
        }

        return redirect()->to(site_url('rekruter/lowongan'))
            ->with('success', 'Lowongan "' . $data['title'] . '" berhasil disimpan.');
    }

    public function edit(int $id)
    {
        $company = $this->requireCompany();
        if ($company instanceof RedirectResponse) {
            return $company;
        }

        $job = $this->findOwnedJob($id, (int) $company['id']);
        if ($job === null) {
            return redirect()->to(site_url('rekruter/lowongan'))
                ->with('error', 'Lowongan tidak ditemukan atau bukan milik perusahaan Anda.');
        }

        $selectedSkills = array_map(
            static fn (array $row): int => (int) $row['skill_id'],
            (new JobSkillModel())->where('job_id', $id)->findAll()
        );

        return view('rekruter/lowongan/form', [
            'title'          => 'Ubah Lowongan - Rekruter JobConnect',
            'company'        => $company,
            'job'            => $job,
            'selectedSkills' => $selectedSkills,
            'categories'     => (new JobCategoryModel())->orderBy('name', 'ASC')->findAll(),
            'skills'         => (new SkillModel())->orderBy('name', 'ASC')->findAll(),
            'options'        => jc_options(),
            'action'         => site_url('rekruter/lowongan/' . $id . '/perbarui'),
        ]);
    }

    public function update(int $id): RedirectResponse
    {
        $company = $this->requireCompany();
        if ($company instanceof RedirectResponse) {
            return $company;
        }

        $job = $this->findOwnedJob($id, (int) $company['id']);
        if ($job === null) {
            return redirect()->to(site_url('rekruter/lowongan'))
                ->with('error', 'Lowongan tidak ditemukan atau bukan milik perusahaan Anda.');
        }

        $validated = $this->validateJobInput();
        if ($validated instanceof RedirectResponse) {
            return $validated;
        }

        [$data, $skillIds] = $validated;

        $forcedDraft = false;
        if ($data['status'] === 'published' && empty($company['verified_at'])) {
            $data['status']       = 'draft';
            $data['published_at'] = null;
            $forcedDraft          = true;
        } elseif ($data['status'] === 'published') {
            $data['published_at'] = $job['published_at'] ?: date('Y-m-d H:i:s');
        } else {
            $data['published_at'] = $job['published_at'];
        }

        $jobModel      = new JobModel();
        $jobSkillModel = new JobSkillModel();
        $db            = db_connect();

        $db->transBegin();

        $data['slug'] = generate_unique_slug($jobModel, $data['title'], $id);
        $jobModel->update($id, $data);
        $this->syncJobSkills($jobSkillModel, $id, $skillIds);

        if ($db->transStatus() === false) {
            $db->transRollback();

            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui data lowongan.');
        }

        $db->transCommit();

        if ($forcedDraft) {
            return redirect()->to(site_url('rekruter/lowongan'))
                ->with('warning', 'Perubahan tersimpan, namun status ditahan sebagai Draf karena perusahaan belum diverifikasi admin.');
        }

        return redirect()->to(site_url('rekruter/lowongan'))
            ->with('success', 'Lowongan "' . $data['title'] . '" berhasil diperbarui.');
    }

    public function archive(int $id): RedirectResponse
    {
        $company = $this->requireCompany();
        if ($company instanceof RedirectResponse) {
            return $company;
        }

        $job = $this->findOwnedJob($id, (int) $company['id']);
        if ($job === null) {
            return redirect()->to(site_url('rekruter/lowongan'))
                ->with('error', 'Lowongan tidak ditemukan atau bukan milik perusahaan Anda.');
        }

        (new JobModel())->update($id, ['status' => 'archived']);

        return redirect()->to(site_url('rekruter/lowongan'))
            ->with('success', 'Lowongan "' . $job['title'] . '" telah diarsipkan. Match dan lamaran yang sudah terbentuk tetap terjaga.');
    }

    /**
     * Memastikan rekruter telah memiliki profil perusahaan.
     *
     * @return array<string, mixed>|RedirectResponse
     */
    private function requireCompany()
    {
        $companyId = session()->get('company_id');
        if (empty($companyId)) {
            return redirect()->to(site_url('rekruter/perusahaan'))
                ->with('warning', 'Lengkapi profil perusahaan Anda terlebih dahulu sebelum mengelola lowongan.');
        }

        $company = (new CompanyModel())->find((int) $companyId);
        if ($company === null) {
            return redirect()->to(site_url('rekruter/perusahaan'))
                ->with('warning', 'Profil perusahaan tidak ditemukan. Silakan lengkapi kembali.');
        }

        return $company;
    }

    /**
     * Verifikasi kepemilikan lowongan oleh perusahaan rekruter (Pasal IV.6 & KT-07).
     *
     * @return array<string, mixed>|null
     */
    private function findOwnedJob(int $jobId, int $companyId): ?array
    {
        $job = (new JobModel())->find($jobId);
        if ($job === null || (int) $job['company_id'] !== $companyId) {
            return null;
        }

        return $job;
    }

    /**
     * Validasi seluruh masukan lowongan termasuk 6 kolom budaya kerja dan keterampilan.
     *
     * @return array{0: array<string, mixed>, 1: list<int>}|RedirectResponse
     */
    private function validateJobInput()
    {
        $salaryMinRaw = trim((string) $this->request->getPost('salary_min'));
        $salaryMaxRaw = trim((string) $this->request->getPost('salary_max'));

        $input = [
            'category_id'          => trim((string) $this->request->getPost('category_id')),
            'title'                => trim((string) $this->request->getPost('title')),
            'description'          => trim((string) $this->request->getPost('description')),
            'city'                 => trim((string) $this->request->getPost('city')),
            'district'             => trim((string) $this->request->getPost('district')),
            'salary_min'           => $salaryMinRaw === '' ? null : $salaryMinRaw,
            'salary_max'           => $salaryMaxRaw === '' ? null : $salaryMaxRaw,
            'min_education'        => trim((string) $this->request->getPost('min_education')),
            'min_experience_years' => trim((string) $this->request->getPost('min_experience_years')),
            'work_hours'           => trim((string) $this->request->getPost('work_hours')),
            'work_mode'            => trim((string) $this->request->getPost('work_mode')),
            'work_style'           => trim((string) $this->request->getPost('work_style')),
            'env_pace'             => trim((string) $this->request->getPost('env_pace')),
            'overtime_expectation' => trim((string) $this->request->getPost('overtime_expectation')),
            'comm_style'           => trim((string) $this->request->getPost('comm_style')),
            'status'               => trim((string) $this->request->getPost('status')),
        ];

        $rules = [
            'category_id'          => 'required|is_natural_no_zero|is_not_unique[job_categories.id]',
            'title'                => 'required|min_length[3]|max_length[150]',
            'description'          => 'required|min_length[20]',
            'city'                 => 'required|min_length[2]|max_length[100]',
            'district'             => 'required|min_length[2]|max_length[100]',
            'salary_min'           => 'permit_empty|is_natural',
            'salary_max'           => 'permit_empty|is_natural',
            'min_education'        => 'required|in_list[sma,d3,s1,s2,s3]',
            'min_experience_years' => 'required|is_natural|less_than_equal_to[50]',
            'work_hours'           => 'required|in_list[pagi,siang,malam,fleksibel]',
            'work_mode'            => 'required|in_list[wfo,hybrid,wfh]',
            'work_style'           => 'required|in_list[mandiri,campuran,kolaboratif]',
            'env_pace'             => 'required|in_list[tenang,seimbang,dinamis]',
            'overtime_expectation' => 'required|in_list[jarang,sesekali,sering]',
            'comm_style'           => 'required|in_list[tertulis,campuran,lisan]',
            'status'               => 'required|in_list[draft,published,archived]',
        ];

        $messages = [
            'category_id' => [
                'required'      => 'Kategori lowongan wajib dipilih.',
                'is_not_unique' => 'Kategori lowongan tidak valid.',
            ],
            'title' => [
                'required'   => 'Judul lowongan wajib diisi.',
                'min_length' => 'Judul lowongan minimal 3 karakter.',
                'max_length' => 'Judul lowongan maksimal 150 karakter.',
            ],
            'description' => [
                'required'   => 'Deskripsi pekerjaan wajib diisi.',
                'min_length' => 'Deskripsi pekerjaan minimal 20 karakter.',
            ],
            'city'                 => ['required' => 'Kota penempatan wajib diisi.'],
            'district'             => ['required' => 'Kecamatan penempatan wajib diisi.'],
            'salary_min'           => ['is_natural' => 'Imbalan minimum harus berupa angka bulat non-negatif.'],
            'salary_max'           => ['is_natural' => 'Imbalan maksimum harus berupa angka bulat non-negatif.'],
            'min_education'        => ['required' => 'Pendidikan minimum wajib dipilih.', 'in_list' => 'Pilihan pendidikan tidak valid.'],
            'min_experience_years' => [
                'required'           => 'Pengalaman minimum wajib diisi (isi 0 untuk lulusan baru).',
                'is_natural'         => 'Pengalaman minimum harus berupa angka bulat non-negatif.',
                'less_than_equal_to' => 'Pengalaman minimum maksimal 50 tahun.',
            ],
            'work_hours'           => ['required' => 'Jam kerja wajib dipilih.', 'in_list' => 'Pilihan jam kerja tidak valid.'],
            'work_mode'            => ['required' => 'Mode kerja wajib dipilih.', 'in_list' => 'Pilihan mode kerja tidak valid.'],
            'work_style'           => ['required' => 'Gaya kerja wajib dipilih.', 'in_list' => 'Pilihan gaya kerja tidak valid.'],
            'env_pace'             => ['required' => 'Tempo lingkungan kerja wajib dipilih.', 'in_list' => 'Pilihan tempo kerja tidak valid.'],
            'overtime_expectation' => ['required' => 'Harapan lembur wajib dipilih.', 'in_list' => 'Pilihan lembur tidak valid.'],
            'comm_style'           => ['required' => 'Gaya komunikasi wajib dipilih.', 'in_list' => 'Pilihan gaya komunikasi tidak valid.'],
            'status'               => ['required' => 'Status lowongan wajib dipilih.', 'in_list' => 'Pilihan status tidak valid.'],
        ];

        $validation = service('validation');
        $validation->setRules($rules, $messages);

        if (! $validation->run($input)) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $salaryMin = $input['salary_min'] !== null ? (int) $input['salary_min'] : null;
        $salaryMax = $input['salary_max'] !== null ? (int) $input['salary_max'] : null;
        if ($salaryMin !== null && $salaryMax !== null && $salaryMax < $salaryMin) {
            return redirect()->back()->withInput()->with('errors', [
                'salary_max' => 'Imbalan maksimum tidak boleh lebih kecil dari imbalan minimum.',
            ]);
        }

        $rawSkillIds = $this->request->getPost('skill_ids');
        $skillIds    = [];
        if (is_array($rawSkillIds) && ! empty($rawSkillIds)) {
            $cleanIds = array_values(array_unique(array_filter(array_map('intval', $rawSkillIds), static fn (int $v) => $v > 0)));
            if (! empty($cleanIds)) {
                $validRows = (new SkillModel())->whereIn('id', $cleanIds)->findColumn('id') ?? [];
                $skillIds  = array_map('intval', $validRows);
            }
        }

        return [[
            'category_id'          => (int) $input['category_id'],
            'title'                => $input['title'],
            'description'          => $input['description'],
            'city'                 => $input['city'],
            'district'             => $input['district'],
            'salary_min'           => $salaryMin,
            'salary_max'           => $salaryMax,
            'min_education'        => $input['min_education'],
            'min_experience_years' => (int) $input['min_experience_years'],
            'work_hours'           => $input['work_hours'],
            'work_mode'            => $input['work_mode'],
            'work_style'           => $input['work_style'],
            'env_pace'             => $input['env_pace'],
            'overtime_expectation' => $input['overtime_expectation'],
            'comm_style'           => $input['comm_style'],
            'status'               => $input['status'],
        ], $skillIds];
    }

    /**
     * @param list<int> $skillIds
     */
    private function syncJobSkills(JobSkillModel $jobSkillModel, int $jobId, array $skillIds): void
    {
        $jobSkillModel->where('job_id', $jobId)->delete();
        foreach ($skillIds as $skillId) {
            $jobSkillModel->insert([
                'job_id'   => $jobId,
                'skill_id' => $skillId,
            ]);
        }
    }
}
