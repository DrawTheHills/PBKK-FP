<?php

namespace App\Database\Seeds;

use App\Models\CompanyModel;
use CodeIgniter\Database\Seeder;

class PerusahaanSeeder extends Seeder
{
    public function run()
    {
        $model = new CompanyModel();

        $companies = [
            [
                'name'        => 'PT Nusantara Digital Solusi',
                'slug'        => 'pt-nusantara-digital-solusi',
                'industry'    => 'Teknologi Informasi',
                'size'        => '51-200',
                'city'        => 'Surabaya',
                'district'    => 'Sukolilo',
                'logo_path'   => null,
                'description' => 'Perusahaan pengembang perangkat lunak dan layanan cloud untuk sektor pendidikan serta UMKM di Indonesia dengan budaya kerja hybrid dan kolaboratif.',
                'verified_at' => '2026-11-20 09:00:00',
            ],
            [
                'name'        => 'CV Kreasi Analitika Mandiri',
                'slug'        => 'cv-kreasi-analitika-mandiri',
                'industry'    => 'Data dan Konsultansi',
                'size'        => '11-50',
                'city'        => 'Surabaya',
                'district'    => 'Gubeng',
                'logo_path'   => null,
                'description' => 'Studio analitik data dan produk digital dengan ritme kerja tenang, komunikasi tertulis terstruktur, dan fokus pada ketepatan riset.',
                'verified_at' => '2026-11-22 10:30:00',
            ],
            [
                'name'        => 'PT Awan Karya Nusantara',
                'slug'        => 'pt-awan-karya-nusantara',
                'industry'    => 'SaaS & Produk Digital',
                'size'        => '200+',
                'city'        => 'Jakarta',
                'district'    => 'Setiabudi',
                'logo_path'   => null,
                'description' => 'Perusahaan produk perangkat lunak berbasis jarak jauh (WFH) dan hibrida dengan tim lintas kota di seluruh Indonesia.',
                'verified_at' => '2026-11-25 14:15:00',
            ],
            [
                'name'        => 'PT Rintisan Baru Sejahtera',
                'slug'        => 'pt-rintisan-baru-sejahtera',
                'industry'    => 'Perdagangan Elektronik',
                'size'        => '1-10',
                'city'        => 'Bandung',
                'district'    => 'Coblong',
                'logo_path'   => null,
                'description' => 'Perusahaan rintisan perdagangan daring yang baru bergabung di JobConnect dan sedang menunggu proses verifikasi admin (skenario SP-18).',
                'verified_at' => null,
            ],
        ];

        foreach ($companies as $data) {
            if ($model->where('slug', $data['slug'])->first() === null) {
                $model->insert($data);
            }
        }
    }
}
