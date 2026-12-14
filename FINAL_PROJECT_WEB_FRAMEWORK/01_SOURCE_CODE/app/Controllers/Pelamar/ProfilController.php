<?php

namespace App\Controllers\Pelamar;

use App\Controllers\BaseController;
use App\Models\ApplicationModel;
use App\Models\CandidateInterestModel;
use App\Models\CandidateProfileModel;
use App\Models\CandidateSkillModel;
use App\Models\JobCategoryModel;
use App\Models\SkillModel;
use App\Models\UserModel;
use App\Services\LamaranService;
use CodeIgniter\HTTP\RedirectResponse;

class ProfilController extends BaseController
{
    public function index()
    {
        $userId  = (int) session()->get('user_id');
        $user    = (new UserModel())->find($userId);
        $profile = $this->ensureProfile($userId);

        $selectedSkills = array_map(
            static fn (array $row): int => (int) $row['skill_id'],
            (new CandidateSkillModel())->where('candidate_id', (int) $profile['id'])->findAll()
        );

        $selectedInterests = array_map(
            static fn (array $row): int => (int) $row['category_id'],
            (new CandidateInterestModel())->where('candidate_id', (int) $profile['id'])->findAll()
        );

        return view('pelamar/profil', [
            'title'             => 'Profil & Kebiasaan Kerja - JobConnect',
            'user'              => $user,
            'profile'           => $profile,
            'biodataReady'      => $this->isBiodataComplete($profile),
            'kuesionerReady'    => $this->isKuesionerComplete($profile),
            'selectedSkills'    => $selectedSkills,
            'selectedInterests' => $selectedInterests,
            'skills'            => (new SkillModel())->orderBy('name', 'ASC')->findAll(),
            'categories'        => (new JobCategoryModel())->orderBy('name', 'ASC')->findAll(),
            'options'           => jc_options(),
        ]);
    }

    public function saveBiodata(): RedirectResponse
    {
        $userId  = (int) session()->get('user_id');
        $profile = $this->ensureProfile($userId);

        $input = [
            'name'             => trim((string) $this->request->getPost('name')),
            'headline'         => trim((string) $this->request->getPost('headline')),
            'bio'              => trim((string) $this->request->getPost('bio')),
            'city'             => trim((string) $this->request->getPost('city')),
            'district'         => trim((string) $this->request->getPost('district')),
            'education_level'  => trim((string) $this->request->getPost('education_level')),
            'experience_years' => trim((string) $this->request->getPost('experience_years')),
        ];

        $rules = [
            'name'             => 'required|min_length[3]|max_length[100]',
            'headline'         => 'required|min_length[3]|max_length[150]',
            'bio'              => 'required|min_length[20]',
            'city'             => 'required|min_length[2]|max_length[100]',
            'district'         => 'required|min_length[2]|max_length[100]',
            'education_level'  => 'required|in_list[sma,d3,s1,s2,s3]',
            'experience_years' => 'required|is_natural|less_than_equal_to[50]',
        ];

        $messages = [
            'name' => [
                'required'   => 'Nama lengkap wajib diisi.',
                'min_length' => 'Nama lengkap minimal 3 karakter.',
            ],
            'headline' => [
                'required'   => 'Judul profil (headline) wajib diisi.',
                'min_length' => 'Judul profil minimal 3 karakter.',
                'max_length' => 'Judul profil maksimal 150 karakter.',
            ],
            'bio' => [
                'required'   => 'Ringkasan diri wajib diisi.',
                'min_length' => 'Ringkasan diri minimal 20 karakter.',
            ],
            'city'             => ['required' => 'Kota domisili wajib diisi.'],
            'district'         => ['required' => 'Kecamatan domisili wajib diisi.'],
            'education_level'  => ['required' => 'Jenjang pendidikan terakhir wajib dipilih.', 'in_list' => 'Pilihan pendidikan tidak valid.'],
            'experience_years' => [
                'required'           => 'Lama pengalaman kerja wajib diisi (isi 0 jika lulusan baru).',
                'is_natural'         => 'Lama pengalaman harus berupa bilangan bulat non-negatif.',
                'less_than_equal_to' => 'Lama pengalaman maksimal 50 tahun.',
            ],
        ];

        $photoFile = $this->request->getFile('photo');
        if ($photoFile !== null && $photoFile->getError() !== UPLOAD_ERR_NO_FILE) {
            $rules['photo'] = 'uploaded[photo]|is_image[photo]|mime_in[photo,image/jpg,image/jpeg,image/png,image/webp]|ext_in[photo,jpg,jpeg,png,webp]|max_size[photo,2048]';
            $messages['photo'] = [
                'uploaded' => 'Berkas foto profil gagal diunggah.',
                'is_image' => 'Foto profil harus berupa berkas gambar.',
                'mime_in'  => 'Format foto yang diperbolehkan hanya JPG, PNG, atau WebP.',
                'ext_in'   => 'Ekstensi foto yang diperbolehkan hanya .jpg, .jpeg, .png, atau .webp.',
                'max_size' => 'Ukuran foto profil maksimal 2 MB.',
            ];
        }

        $validation = service('validation');
        $validation->setRules($rules, $messages);

        if (! $validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $photoPath = $profile['photo_path'] ?? null;
        if ($photoFile !== null && $photoFile->getError() !== UPLOAD_ERR_NO_FILE) {
            $targetDir = WRITEPATH . 'uploads' . DIRECTORY_SEPARATOR . 'photos';
            if (! is_dir($targetDir)) {
                mkdir($targetDir, 0755, true);
            }

            $newName = $photoFile->getRandomName();
            $photoFile->move($targetDir, $newName);

            if (! empty($photoPath)) {
                $oldFile = $targetDir . DIRECTORY_SEPARATOR . basename($photoPath);
                if (is_file($oldFile)) {
                    @unlink($oldFile);
                }
            }

            $photoPath = $newName;
        }

        $skillIds    = $this->sanitizeExistingIds($this->request->getPost('skill_ids'), new SkillModel());
        $categoryIds = $this->sanitizeExistingIds($this->request->getPost('category_ids'), new JobCategoryModel());

        $updatedFields = [
            'headline'         => $input['headline'],
            'bio'              => $input['bio'],
            'photo_path'       => $photoPath,
            'city'             => $input['city'],
            'district'         => $input['district'],
            'education_level'  => $input['education_level'],
            'experience_years' => (int) $input['experience_years'],
        ];

        $mergedProfile                = array_merge($profile, $updatedFields);
        $updatedFields['is_complete'] = ($this->isBiodataComplete($mergedProfile) && $this->isKuesionerComplete($mergedProfile)) ? 1 : 0;

        $db                 = db_connect();
        $userModel          = new UserModel();
        $profileModel       = new CandidateProfileModel();
        $candSkillModel     = new CandidateSkillModel();
        $candInterestModel  = new CandidateInterestModel();
        $candidateProfileId = (int) $profile['id'];

        $db->transBegin();

        $userModel->update($userId, ['name' => $input['name']]);
        $profileModel->update($candidateProfileId, $updatedFields);

        $candSkillModel->where('candidate_id', $candidateProfileId)->delete();
        foreach ($skillIds as $skillId) {
            $candSkillModel->insert([
                'candidate_id' => $candidateProfileId,
                'skill_id'     => $skillId,
            ]);
        }

        $candInterestModel->where('candidate_id', $candidateProfileId)->delete();
        foreach ($categoryIds as $categoryId) {
            $candInterestModel->insert([
                'candidate_id' => $candidateProfileId,
                'category_id'  => $categoryId,
            ]);
        }

        if ($db->transStatus() === false) {
            $db->transRollback();

            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan saat menyimpan biodata Anda.');
        }

        $db->transCommit();
        session()->set('user_name', $input['name']);

        if ($updatedFields['is_complete'] === 1) {
            return redirect()->to(site_url('pelamar/profil'))
                ->with('success', 'Biodata, keterampilan, dan minat berhasil disimpan. Profil Anda sudah lengkap dan Deck Lowongan siap dibuka!');
        }

        return redirect()->to(site_url('pelamar/profil') . '#kuesioner-kebiasaan')
            ->with('success', 'Biodata berhasil disimpan. Lanjutkan mengisi Kuesioner Kebiasaan Kerja (7 dimensi) di bawah ini untuk membuka Deck Lowongan.');
    }

    public function saveKuesioner(): RedirectResponse
    {
        $userId  = (int) session()->get('user_id');
        $profile = $this->ensureProfile($userId);

        $input = [
            'productive_hours'    => trim((string) $this->request->getPost('productive_hours')),
            'work_mode'           => trim((string) $this->request->getPost('work_mode')),
            'work_style'          => trim((string) $this->request->getPost('work_style')),
            'env_pace'            => trim((string) $this->request->getPost('env_pace')),
            'overtime_tolerance'  => trim((string) $this->request->getPost('overtime_tolerance')),
            'comm_style'          => trim((string) $this->request->getPost('comm_style')),
            'max_commute_minutes' => trim((string) $this->request->getPost('max_commute_minutes')),
        ];

        $rules = [
            'productive_hours'    => 'required|in_list[pagi,siang,malam,fleksibel]',
            'work_mode'           => 'required|in_list[wfo,hybrid,wfh]',
            'work_style'          => 'required|in_list[mandiri,campuran,kolaboratif]',
            'env_pace'            => 'required|in_list[tenang,seimbang,dinamis]',
            'overtime_tolerance'  => 'required|in_list[jarang,sesekali,sering]',
            'comm_style'          => 'required|in_list[tertulis,campuran,lisan]',
            'max_commute_minutes' => 'required|is_natural_no_zero|greater_than_equal_to[5]|less_than_equal_to[300]',
        ];

        $messages = [
            'productive_hours'   => ['required' => 'Jam produktif wajib dipilih.', 'in_list' => 'Pilihan jam produktif tidak valid.'],
            'work_mode'          => ['required' => 'Mode kerja pilihan wajib dipilih.', 'in_list' => 'Pilihan mode kerja tidak valid.'],
            'work_style'         => ['required' => 'Gaya kerja wajib dipilih.', 'in_list' => 'Pilihan gaya kerja tidak valid.'],
            'env_pace'           => ['required' => 'Tempo lingkungan kerja wajib dipilih.', 'in_list' => 'Pilihan tempo kerja tidak valid.'],
            'overtime_tolerance' => ['required' => 'Toleransi lembur wajib dipilih.', 'in_list' => 'Pilihan toleransi lembur tidak valid.'],
            'comm_style'         => ['required' => 'Gaya komunikasi wajib dipilih.', 'in_list' => 'Pilihan gaya komunikasi tidak valid.'],
            'max_commute_minutes' => [
                'required'              => 'Batas waktu tempuh (komute) wajib diisi.',
                'is_natural_no_zero'    => 'Batas waktu komute harus berupa angka bulat positif (dalam menit).',
                'greater_than_equal_to' => 'Batas waktu komute minimal 5 menit.',
                'less_than_equal_to'    => 'Batas waktu komute maksimal 300 menit.',
            ],
        ];

        $validation = service('validation');
        $validation->setRules($rules, $messages);

        if (! $validation->run($input)) {
            return redirect()->to(site_url('pelamar/profil') . '#kuesioner-kebiasaan')
                ->withInput()
                ->with('errors', $validation->getErrors());
        }

        $updatedFields = [
            'productive_hours'    => $input['productive_hours'],
            'work_mode'           => $input['work_mode'],
            'work_style'          => $input['work_style'],
            'env_pace'            => $input['env_pace'],
            'overtime_tolerance'  => $input['overtime_tolerance'],
            'comm_style'          => $input['comm_style'],
            'max_commute_minutes' => (int) $input['max_commute_minutes'],
        ];

        $mergedProfile                = array_merge($profile, $updatedFields);
        $updatedFields['is_complete'] = ($this->isBiodataComplete($mergedProfile) && $this->isKuesionerComplete($mergedProfile)) ? 1 : 0;

        (new CandidateProfileModel())->update((int) $profile['id'], $updatedFields);

        if ($updatedFields['is_complete'] === 1) {
            return redirect()->to(site_url('pelamar/profil'))
                ->with('success', 'Kuesioner kebiasaan kerja berhasil disimpan! Profil Anda kini lengkap dan Deck Lowongan telah terbuka.');
        }

        return redirect()->to(site_url('pelamar/profil'))
            ->with('warning', 'Kuesioner kebiasaan kerja tersimpan, tetapi biodata Anda belum lengkap. Lengkapi biodata di atas agar Deck Lowongan dapat dibuka.');
    }

    /**
     * KT-06: Menonaktifkan akun pelamar dan otomatis menutup seluruh lamaran aktif menjadi 'dibatalkan'.
     */
    public function deactivateAccount(): RedirectResponse
    {
        $userId  = (int) session()->get('user_id');
        $profile = (new CandidateProfileModel())->findByUserId($userId);
        $db      = db_connect();
        $service = new LamaranService();

        $db->transBegin();

        if ($profile !== null) {
            $activeApps = (new ApplicationModel())
                ->where('candidate_id', (int) $profile['id'])
                ->whereIn('status', LamaranService::CANDIDATE_CANCELLABLE)
                ->findAll();

            foreach ($activeApps as $app) {
                $service->transition(
                    (int) $app['id'],
                    'dibatalkan',
                    'candidate',
                    $userId,
                    'Lamaran ditutup otomatis karena pelamar menonaktifkan akun.'
                );
            }
        }

        (new UserModel())->update($userId, ['is_active' => 0]);

        if ($db->transStatus() === false) {
            $db->transRollback();

            return redirect()->to(site_url('pelamar/profil'))
                ->with('error', 'Gagal menonaktifkan akun Anda. Silakan coba lagi.');
        }

        $db->transCommit();
        session()->destroy();

        return redirect()->to(site_url('masuk'))
            ->with('success', 'Akun Anda telah dinonaktifkan dan seluruh lamaran berjalan telah dibatalkan otomatis.');
    }

    /**
     * Memastikan pengguna pelamar memiliki baris pada candidate_profiles.
     *
     * @return array<string, mixed>
     */
    private function ensureProfile(int $userId): array
    {
        $model   = new CandidateProfileModel();
        $profile = $model->findByUserId($userId);
        if ($profile !== null) {
            return $profile;
        }

        $id = $model->insert([
            'user_id'     => $userId,
            'is_complete' => 0,
        ], true);

        return $model->find((int) $id);
    }

    private function isBiodataComplete(array $profile): bool
    {
        $requiredText = ['headline', 'bio', 'city', 'district', 'education_level'];
        foreach ($requiredText as $field) {
            if (empty($profile[$field]) || trim((string) $profile[$field]) === '') {
                return false;
            }
        }

        return $profile['experience_years'] !== null && $profile['experience_years'] !== '';
    }

    private function isKuesionerComplete(array $profile): bool
    {
        $dimensions = [
            'productive_hours',
            'work_mode',
            'work_style',
            'env_pace',
            'overtime_tolerance',
            'comm_style',
        ];

        foreach ($dimensions as $dim) {
            if (empty($profile[$dim])) {
                return false;
            }
        }

        return ! empty($profile['max_commute_minutes']) && (int) $profile['max_commute_minutes'] >= 5;
    }

    /**
     * @param mixed $rawIds
     * @return list<int>
     */
    private function sanitizeExistingIds($rawIds, \CodeIgniter\Model $model): array
    {
        if (! is_array($rawIds) || empty($rawIds)) {
            return [];
        }

        $cleanIds = array_values(array_unique(array_filter(array_map('intval', $rawIds), static fn (int $v) => $v > 0)));
        if (empty($cleanIds)) {
            return [];
        }

        $valid = $model->whereIn('id', $cleanIds)->findColumn('id') ?? [];

        return array_map('intval', $valid);
    }
}
