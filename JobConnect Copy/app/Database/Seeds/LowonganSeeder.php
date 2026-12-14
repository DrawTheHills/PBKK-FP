<?php

namespace App\Database\Seeds;

use App\Models\CompanyModel;
use App\Models\JobCategoryModel;
use App\Models\JobModel;
use App\Models\JobSkillModel;
use App\Models\SkillModel;
use CodeIgniter\Database\Seeder;

class LowonganSeeder extends Seeder
{
    public function run()
    {
        $companyModel  = new CompanyModel();
        $categoryModel = new JobCategoryModel();
        $skillModel    = new SkillModel();
        $jobModel      = new JobModel();
        $jobSkillModel = new JobSkillModel();

        $companies = [];
        foreach ($companyModel->findAll() as $c) {
            $companies[$c['slug']] = (int) $c['id'];
        }
        $categories = [];
        foreach ($categoryModel->findAll() as $cat) {
            $categories[$cat['name']] = (int) $cat['id'];
        }
        $skills = [];
        foreach ($skillModel->findAll() as $s) {
            $skills[$s['name']] = (int) $s['id'];
        }

        // 12 published, 2 draft, 1 archived (total 15 lowongan) — budaya beragam (plan.md bagian 8 & 12)
        $jobs = [
            // --- 12 PUBLISHED ---
            [
                'company' => 'pt-nusantara-digital-solusi', 'category' => 'Pengembangan Perangkat Lunak',
                'title' => 'Backend Developer CodeIgniter 4', 'slug' => 'backend-developer-codeigniter-4',
                'description' => 'Mengembangkan aplikasi web berskala produksi berbasis CodeIgniter 4 dan MySQL bersama tim lintas fungsi.',
                'city' => 'Surabaya', 'district' => 'Sukolilo', 'smin' => 8000000, 'smax' => 12000000,
                'edu' => 's1', 'exp' => 1, 'hours' => 'siang', 'mode' => 'hybrid', 'style' => 'kolaboratif', 'pace' => 'seimbang', 'ot' => 'jarang', 'comm' => 'campuran',
                'status' => 'published', 'views' => 24, 'pub' => '2026-12-01 09:00:00',
                'skills' => ['PHP', 'CodeIgniter 4', 'MySQL', 'REST API', 'Git'],
            ],
            [
                'company' => 'pt-nusantara-digital-solusi', 'category' => 'Desain UI/UX',
                'title' => 'Product Designer UI/UX', 'slug' => 'product-designer-ui-ux',
                'description' => 'Merancang alur antarmuka responsif, prototipe Figma, serta riset kegunaan untuk produk web Nusantara Digital.',
                'city' => 'Surabaya', 'district' => 'Sukolilo', 'smin' => 7500000, 'smax' => 11000000,
                'edu' => 's1', 'exp' => 1, 'hours' => 'siang', 'mode' => 'hybrid', 'style' => 'kolaboratif', 'pace' => 'seimbang', 'ot' => 'jarang', 'comm' => 'campuran',
                'status' => 'published', 'views' => 18, 'pub' => '2026-12-02 10:00:00',
                'skills' => ['Figma', 'Wireframing', 'Prototipe UI', 'Riset Pengguna', 'Design System'],
            ],
            [
                'company' => 'pt-nusantara-digital-solusi', 'category' => 'Jaminan Mutu (QA)',
                'title' => 'QA Engineer Otomatisasi Web', 'slug' => 'qa-engineer-otomatisasi-web',
                'description' => 'Menyusun rencana pengujian fungsional dan menjalankan skrip pengujian otomatis sebelum setiap rilis.',
                'city' => 'Surabaya', 'district' => 'Sukolilo', 'smin' => 7000000, 'smax' => 10000000,
                'edu' => 's1', 'exp' => 1, 'hours' => 'siang', 'mode' => 'hybrid', 'style' => 'campuran', 'pace' => 'seimbang', 'ot' => 'jarang', 'comm' => 'campuran',
                'status' => 'published', 'views' => 15, 'pub' => '2026-12-03 11:00:00',
                'skills' => ['Pengujian Unit', 'Pengujian Otomatis', 'Selenium', 'Git'],
            ],
            [
                'company' => 'pt-nusantara-digital-solusi', 'category' => 'Pengembangan Perangkat Lunak',
                'title' => 'Frontend Web Developer (WFO)', 'slug' => 'frontend-web-developer-wfo',
                'description' => 'Membangun tampilan web Bootstrap 5 dan Vue.js secara intensif langsung bersama tim desain di kantor Surabaya.',
                'city' => 'Surabaya', 'district' => 'Sukolilo', 'smin' => 6500000, 'smax' => 9500000,
                'edu' => 'd3', 'exp' => 1, 'hours' => 'pagi', 'mode' => 'wfo', 'style' => 'kolaboratif', 'pace' => 'dinamis', 'ot' => 'sesekali', 'comm' => 'lisan',
                'status' => 'published', 'views' => 14, 'pub' => '2026-12-04 08:30:00',
                'skills' => ['HTML & CSS', 'Bootstrap 5', 'JavaScript', 'Vue.js'],
            ],
            [
                // KT-03: Lowongan tanpa syarat keterampilan khusus (0 job_skills)
                'company' => 'pt-nusantara-digital-solusi', 'category' => 'Pengembangan Perangkat Lunak',
                'title' => 'Management Trainee Teknologi (Terbuka Semua Skill)', 'slug' => 'management-trainee-teknologi',
                'description' => 'Program akselerasi karier bagi lulusan baru dengan pelatihan intensif tanpa syarat keterampilan teknis awal.',
                'city' => 'Surabaya', 'district' => 'Sukolilo', 'smin' => 6000000, 'smax' => 7500000,
                'edu' => 's1', 'exp' => 0, 'hours' => 'siang', 'mode' => 'hybrid', 'style' => 'kolaboratif', 'pace' => 'seimbang', 'ot' => 'sesekali', 'comm' => 'campuran',
                'status' => 'published', 'views' => 20, 'pub' => '2026-12-05 09:00:00',
                'skills' => [],
            ],
            [
                'company' => 'cv-kreasi-analitika-mandiri', 'category' => 'Data dan Analitik',
                'title' => 'Data Analyst Bisnis & SQL', 'slug' => 'data-analyst-bisnis-sql',
                'description' => 'Mengolah data transaksi klien, membuat laporan berkala Power BI/Tableau, dan memberikan rekomendasi strategis.',
                'city' => 'Surabaya', 'district' => 'Gubeng', 'smin' => 8000000, 'smax' => 11500000,
                'edu' => 's1', 'exp' => 1, 'hours' => 'pagi', 'mode' => 'hybrid', 'style' => 'mandiri', 'pace' => 'tenang', 'ot' => 'jarang', 'comm' => 'tertulis',
                'status' => 'published', 'views' => 19, 'pub' => '2026-12-06 09:00:00',
                'skills' => ['Python', 'SQL Analitik', 'Power BI', 'Tableau'],
            ],
            [
                'company' => 'cv-kreasi-analitika-mandiri', 'category' => 'Data dan Analitik',
                'title' => 'Junior Data Scientist (WFH)', 'slug' => 'junior-data-scientist-wfh',
                'description' => 'Membangun prototipe model prediktif dan otomasi pipeline analitik dengan Python secara jarak jauh penuh.',
                'city' => 'Surabaya', 'district' => 'Gubeng', 'smin' => 9000000, 'smax' => 13000000,
                'edu' => 's1', 'exp' => 1, 'hours' => 'pagi', 'mode' => 'wfh', 'style' => 'mandiri', 'pace' => 'tenang', 'ot' => 'jarang', 'comm' => 'tertulis',
                'status' => 'published', 'views' => 16, 'pub' => '2026-12-07 10:00:00',
                'skills' => ['Python', 'Machine Learning Dasar', 'SQL Analitik'],
            ],
            [
                'company' => 'cv-kreasi-analitika-mandiri', 'category' => 'Keamanan Siber',
                'title' => 'Security Operations Analyst (Shift Malam WFO)', 'slug' => 'security-operations-analyst-malam',
                'description' => 'Memantau keamanan infrastruktur jaringan dan respons insiden pada shift malam di pusat operasi Gubeng.',
                'city' => 'Surabaya', 'district' => 'Gubeng', 'smin' => 9500000, 'smax' => 14000000,
                'edu' => 's1', 'exp' => 2, 'hours' => 'malam', 'mode' => 'wfo', 'style' => 'mandiri', 'pace' => 'tenang', 'ot' => 'sering', 'comm' => 'tertulis',
                'status' => 'published', 'views' => 11, 'pub' => '2026-12-08 13:00:00',
                'skills' => ['Linux', 'Nginx', 'Python', 'Docker'],
            ],
            [
                // KT-04: Lowongan WFH lintas kota (Jakarta)
                'company' => 'pt-awan-karya-nusantara', 'category' => 'Pengembangan Perangkat Lunak',
                'title' => 'Senior Fullstack Engineer (Full WFH)', 'slug' => 'senior-fullstack-engineer-wfh',
                'description' => 'Merancang fitur inti platform SaaS dengan TypeScript, React, dan Node.js dalam tim kerja jarak jauh penuh.',
                'city' => 'Jakarta', 'district' => 'Setiabudi', 'smin' => 14000000, 'smax' => 20000000,
                'edu' => 's1', 'exp' => 2, 'hours' => 'fleksibel', 'mode' => 'wfh', 'style' => 'mandiri', 'pace' => 'dinamis', 'ot' => 'sesekali', 'comm' => 'tertulis',
                'status' => 'published', 'views' => 28, 'pub' => '2026-12-09 09:00:00',
                'skills' => ['JavaScript', 'TypeScript', 'React', 'Node.js', 'PostgreSQL', 'Docker'],
            ],
            [
                'company' => 'pt-awan-karya-nusantara', 'category' => 'Infrastruktur dan DevOps',
                'title' => 'Cloud & DevOps Engineer (WFH)', 'slug' => 'cloud-devops-engineer-wfh',
                'description' => 'Mengotomasi deployment CI/CD, orkestrasi kontainer Docker, dan keandalan layanan cloud.',
                'city' => 'Jakarta', 'district' => 'Setiabudi', 'smin' => 13000000, 'smax' => 18000000,
                'edu' => 's1', 'exp' => 3, 'hours' => 'fleksibel', 'mode' => 'wfh', 'style' => 'mandiri', 'pace' => 'dinamis', 'ot' => 'sering', 'comm' => 'tertulis',
                'status' => 'published', 'views' => 17, 'pub' => '2026-12-10 10:00:00',
                'skills' => ['Linux', 'Docker', 'CI/CD', 'Nginx', 'AWS Dasar'],
            ],
            [
                // SP-06: WFO Jakarta — akan disaring gerbang keras komute untuk pelamar Surabaya berbatas <= 60 mnt
                'company' => 'pt-awan-karya-nusantara', 'category' => 'Manajemen Produk',
                'title' => 'Senior Product Manager (WFO Jakarta)', 'slug' => 'senior-product-manager-wfo-jakarta',
                'description' => 'Memimpin peta jalan produk utama secara tatap muka bersama jajaran manajemen di kantor Jakarta Selatan.',
                'city' => 'Jakarta', 'district' => 'Setiabudi', 'smin' => 16000000, 'smax' => 24000000,
                'edu' => 's1', 'exp' => 4, 'hours' => 'siang', 'mode' => 'wfo', 'style' => 'kolaboratif', 'pace' => 'dinamis', 'ot' => 'sesekali', 'comm' => 'lisan',
                'status' => 'published', 'views' => 12, 'pub' => '2026-12-11 11:00:00',
                'skills' => ['Scrum & Agile', 'Manajemen Proyek', 'Riset Pengguna'],
            ],
            [
                'company' => 'pt-awan-karya-nusantara', 'category' => 'Pemasaran Digital',
                'title' => 'Digital Growth & SEO Specialist (WFH)', 'slug' => 'digital-growth-seo-specialist-wfh',
                'description' => 'Mengembangkan trafik organik, strategi konten, dan analisis kampanye pemasaran produk SaaS.',
                'city' => 'Jakarta', 'district' => 'Setiabudi', 'smin' => 7500000, 'smax' => 11000000,
                'edu' => 's1', 'exp' => 1, 'hours' => 'fleksibel', 'mode' => 'wfh', 'style' => 'campuran', 'pace' => 'dinamis', 'ot' => 'jarang', 'comm' => 'campuran',
                'status' => 'published', 'views' => 13, 'pub' => '2026-12-12 09:00:00',
                'skills' => ['SEO & SEM', 'Penulisan Konten', 'Excel Lanjutan'],
            ],

            // --- 2 DRAFT ---
            [
                'company' => 'pt-rintisan-baru-sejahtera', 'category' => 'Pengembangan Perangkat Lunak',
                'title' => 'Web Developer E-Commerce (Menunggu Verifikasi)', 'slug' => 'web-developer-ecommerce-draft',
                'description' => 'Lowongan draf milik perusahaan belum terverifikasi admin (SP-18). Tidak boleh masuk deck pelamar.',
                'city' => 'Bandung', 'district' => 'Coblong', 'smin' => 6500000, 'smax' => 9000000,
                'edu' => 's1', 'exp' => 1, 'hours' => 'siang', 'mode' => 'hybrid', 'style' => 'kolaboratif', 'pace' => 'dinamis', 'ot' => 'sesekali', 'comm' => 'campuran',
                'status' => 'draft', 'views' => 0, 'pub' => null,
                'skills' => ['PHP', 'MySQL', 'JavaScript'],
            ],
            [
                'company' => 'pt-nusantara-digital-solusi', 'category' => 'Pengembangan Perangkat Lunak',
                'title' => 'Golang Microservices Engineer (Draf Internal)', 'slug' => 'golang-microservices-draft',
                'description' => 'Lowongan masih berstatus draf dan belum diterbitkan oleh rekruter.',
                'city' => 'Surabaya', 'district' => 'Sukolilo', 'smin' => 11000000, 'smax' => 16000000,
                'edu' => 's1', 'exp' => 2, 'hours' => 'siang', 'mode' => 'hybrid', 'style' => 'campuran', 'pace' => 'seimbang', 'ot' => 'jarang', 'comm' => 'campuran',
                'status' => 'draft', 'views' => 0, 'pub' => null,
                'skills' => ['Go', 'PostgreSQL', 'Docker', 'REST API'],
            ],

            // --- 1 ARCHIVED ---
            [
                'company' => 'cv-kreasi-analitika-mandiri', 'category' => 'Pengembangan Perangkat Lunak',
                'title' => 'Backend PHP Legacy Maintainer (Diarsipkan)', 'slug' => 'backend-php-legacy-archived',
                'description' => 'Lowongan yang telah diarsipkan oleh perusahaan (FR-023 & KT-05). Tidak masuk deck pelamar.',
                'city' => 'Surabaya', 'district' => 'Gubeng', 'smin' => 7000000, 'smax' => 9000000,
                'edu' => 'd3', 'exp' => 1, 'hours' => 'pagi', 'mode' => 'wfo', 'style' => 'mandiri', 'pace' => 'tenang', 'ot' => 'jarang', 'comm' => 'tertulis',
                'status' => 'archived', 'views' => 10, 'pub' => '2026-11-15 09:00:00',
                'skills' => ['PHP', 'MySQL'],
            ],
        ];

        foreach ($jobs as $j) {
            $existing = $jobModel->where('slug', $j['slug'])->first();
            if ($existing === null) {
                $jobId = (int) $jobModel->insert([
                    'company_id'           => $companies[$j['company']],
                    'category_id'          => $categories[$j['category']],
                    'title'                => $j['title'],
                    'slug'                 => $j['slug'],
                    'description'          => $j['description'],
                    'city'                 => $j['city'],
                    'district'             => $j['district'],
                    'salary_min'           => $j['smin'],
                    'salary_max'           => $j['smax'],
                    'min_education'        => $j['edu'],
                    'min_experience_years' => $j['exp'],
                    'work_hours'           => $j['hours'],
                    'work_mode'            => $j['mode'],
                    'work_style'           => $j['style'],
                    'env_pace'             => $j['pace'],
                    'overtime_expectation' => $j['ot'],
                    'comm_style'           => $j['comm'],
                    'status'               => $j['status'],
                    'view_count'           => $j['views'],
                    'published_at'         => $j['pub'],
                ], true);
            } else {
                $jobId = (int) $existing['id'];
            }

            foreach ($j['skills'] as $skName) {
                if (isset($skills[$skName])) {
                    $exists = $jobSkillModel->where('job_id', $jobId)->where('skill_id', $skills[$skName])->first();
                    if ($exists === null) {
                        $jobSkillModel->insert(['job_id' => $jobId, 'skill_id' => $skills[$skName]]);
                    }
                }
            }
        }
    }
}
