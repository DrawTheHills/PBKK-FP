<?php

namespace App\Database\Seeds;

use App\Models\JobCategoryModel;
use CodeIgniter\Database\Seeder;

class KategoriSeeder extends Seeder
{
    public function run()
    {
        helper('jobconnect');
        $model = new JobCategoryModel();

        $categories = [
            'Pengembangan Perangkat Lunak',
            'Data dan Analitik',
            'Desain UI/UX',
            'Manajemen Produk',
            'Infrastruktur dan DevOps',
            'Keamanan Siber',
            'Jaminan Mutu (QA)',
            'Pemasaran Digital',
        ];

        foreach ($categories as $name) {
            if ($model->where('name', $name)->first() === null) {
                $model->insert([
                    'name' => $name,
                    'slug' => generate_unique_slug($model, $name),
                ]);
            }
        }
    }
}
