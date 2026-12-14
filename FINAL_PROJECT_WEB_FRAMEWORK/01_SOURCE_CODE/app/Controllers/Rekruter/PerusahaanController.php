<?php

namespace App\Controllers\Rekruter;

use App\Controllers\BaseController;
use App\Models\CompanyModel;
use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

class PerusahaanController extends BaseController
{
    public function index()
    {
        $companyId = session()->get('company_id');
        $company   = $companyId ? (new CompanyModel())->find((int) $companyId) : null;

        return view('rekruter/perusahaan/form', [
            'title'   => 'Profil Perusahaan - Rekruter JobConnect',
            'company' => $company,
            'options' => jc_options(),
        ]);
    }

    public function save(): RedirectResponse
    {
        $companyModel = new CompanyModel();
        $userModel    = new UserModel();
        $userId       = (int) session()->get('user_id');
        $companyId    = session()->get('company_id') ? (int) session()->get('company_id') : null;
        $existing     = $companyId ? $companyModel->find($companyId) : null;

        $input = [
            'name'        => trim((string) $this->request->getPost('name')),
            'industry'    => trim((string) $this->request->getPost('industry')),
            'size'        => trim((string) $this->request->getPost('size')),
            'city'        => trim((string) $this->request->getPost('city')),
            'district'    => trim((string) $this->request->getPost('district')),
            'description' => trim((string) $this->request->getPost('description')),
        ];

        $rules = [
            'name'        => 'required|min_length[2]|max_length[150]',
            'industry'    => 'required|min_length[2]|max_length[100]',
            'size'        => 'required|in_list[1-10,11-50,51-200,200+]',
            'city'        => 'required|min_length[2]|max_length[100]',
            'district'    => 'required|min_length[2]|max_length[100]',
            'description' => 'required|min_length[20]',
        ];

        $messages = [
            'name' => [
                'required'   => 'Nama perusahaan wajib diisi.',
                'min_length' => 'Nama perusahaan minimal 2 karakter.',
                'max_length' => 'Nama perusahaan maksimal 150 karakter.',
            ],
            'industry' => [
                'required'   => 'Bidang industri wajib diisi.',
                'min_length' => 'Bidang industri minimal 2 karakter.',
                'max_length' => 'Bidang industri maksimal 100 karakter.',
            ],
            'size' => [
                'required' => 'Ukuran perusahaan wajib dipilih.',
                'in_list'  => 'Pilihan ukuran perusahaan tidak valid.',
            ],
            'city' => [
                'required'   => 'Kota lokasi kantor wajib diisi.',
                'min_length' => 'Nama kota minimal 2 karakter.',
            ],
            'district' => [
                'required'   => 'Kecamatan lokasi kantor wajib diisi.',
                'min_length' => 'Nama kecamatan minimal 2 karakter.',
            ],
            'description' => [
                'required'   => 'Deskripsi perusahaan wajib diisi.',
                'min_length' => 'Deskripsi perusahaan minimal 20 karakter.',
            ],
        ];

        $logoFile = $this->request->getFile('logo');
        if ($logoFile !== null && $logoFile->getError() !== UPLOAD_ERR_NO_FILE) {
            $rules['logo'] = 'uploaded[logo]|is_image[logo]|mime_in[logo,image/jpg,image/jpeg,image/png,image/webp]|ext_in[logo,jpg,jpeg,png,webp]|max_size[logo,2048]';
            $messages['logo'] = [
                'uploaded' => 'Berkas logo gagal diunggah.',
                'is_image' => 'Logo perusahaan harus berupa berkas gambar.',
                'mime_in'  => 'Format logo yang diperbolehkan hanya JPG, PNG, atau WebP.',
                'ext_in'   => 'Ekstensi logo yang diperbolehkan hanya .jpg, .jpeg, .png, atau .webp.',
                'max_size' => 'Ukuran logo maksimal 2 MB.',
            ];
        }

        $validation = service('validation');
        $validation->setRules($rules, $messages);

        if (! $validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $logoPath = $existing['logo_path'] ?? null;
        if ($logoFile !== null && $logoFile->getError() !== UPLOAD_ERR_NO_FILE) {
            $targetDir = WRITEPATH . 'uploads' . DIRECTORY_SEPARATOR . 'logos';
            if (! is_dir($targetDir)) {
                mkdir($targetDir, 0755, true);
            }

            $newName = $logoFile->getRandomName();
            $logoFile->move($targetDir, $newName);

            if (! empty($logoPath)) {
                $oldFile = $targetDir . DIRECTORY_SEPARATOR . basename($logoPath);
                if (is_file($oldFile)) {
                    @unlink($oldFile);
                }
            }

            $logoPath = $newName;
        }

        $db = db_connect();
        $db->transBegin();

        if ($existing === null) {
            $newCompanyId = $companyModel->insert([
                'name'        => $input['name'],
                'slug'        => generate_unique_slug($companyModel, $input['name']),
                'industry'    => $input['industry'],
                'size'        => $input['size'],
                'city'        => $input['city'],
                'district'    => $input['district'],
                'logo_path'   => $logoPath,
                'description' => $input['description'],
                'verified_at' => null,
            ], true);

            if (! $newCompanyId) {
                $db->transRollback();

                return redirect()->back()->withInput()->with('error', 'Gagal menyimpan profil perusahaan.');
            }

            $userModel->update($userId, ['company_id' => (int) $newCompanyId]);
            session()->set('company_id', (int) $newCompanyId);
            $message = 'Profil perusahaan berhasil dibuat. Tunggu verifikasi admin sebelum menayangkan lowongan.';
        } else {
            $companyModel->update((int) $existing['id'], [
                'name'        => $input['name'],
                'slug'        => generate_unique_slug($companyModel, $input['name'], (int) $existing['id']),
                'industry'    => $input['industry'],
                'size'        => $input['size'],
                'city'        => $input['city'],
                'district'    => $input['district'],
                'logo_path'   => $logoPath,
                'description' => $input['description'],
            ]);
            $message = 'Profil perusahaan berhasil diperbarui.';
        }

        if ($db->transStatus() === false) {
            $db->transRollback();

            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan saat menyimpan data perusahaan.');
        }

        $db->transCommit();

        return redirect()->to(site_url('rekruter/perusahaan'))->with('success', $message);
    }
}
