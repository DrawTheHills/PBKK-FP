<?php

namespace App\Database\Seeds;

use App\Models\SkillModel;
use CodeIgniter\Database\Seeder;

class KeterampilanSeeder extends Seeder
{
    public function run()
    {
        helper('jobconnect');
        $model = new SkillModel();

        $skills = [
            'PHP', 'CodeIgniter 4', 'Laravel', 'MySQL', 'PostgreSQL',
            'JavaScript', 'TypeScript', 'HTML & CSS', 'Bootstrap 5', 'React',
            'Vue.js', 'Node.js', 'Python', 'Django', 'Go',
            'Java', 'REST API', 'Git', 'Docker', 'Linux',
            'CI/CD', 'Nginx', 'AWS Dasar', 'Pengujian Unit', 'Pengujian Otomatis',
            'Selenium', 'SQL Analitik', 'Tableau', 'Power BI', 'Excel Lanjutan',
            'Machine Learning Dasar', 'Figma', 'Wireframing', 'Prototipe UI', 'Riset Pengguna',
            'Design System', 'Scrum & Agile', 'Manajemen Proyek', 'SEO & SEM', 'Penulisan Konten',
        ];

        foreach ($skills as $name) {
            if ($model->where('name', $name)->first() === null) {
                $model->insert([
                    'name' => $name,
                    'slug' => generate_unique_slug($model, $name),
                ]);
            }
        }
    }
}
