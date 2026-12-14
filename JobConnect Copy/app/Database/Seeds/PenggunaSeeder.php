<?php

namespace App\Database\Seeds;

use App\Models\CandidateInterestModel;
use App\Models\CandidateProfileModel;
use App\Models\CandidateSkillModel;
use App\Models\CompanyModel;
use App\Models\JobCategoryModel;
use App\Models\SkillModel;
use App\Models\UserModel;
use CodeIgniter\Database\Seeder;

class PenggunaSeeder extends Seeder
{
    public const DEMO_PASSWORD = 'Password123!';

    public function run()
    {
        $userModel     = new UserModel();
        $profileModel  = new CandidateProfileModel();
        $candSkill     = new CandidateSkillModel();
        $candInterest  = new CandidateInterestModel();
        $companyModel  = new CompanyModel();
        $skillModel    = new SkillModel();
        $categoryModel = new JobCategoryModel();

        $passHash = password_hash(self::DEMO_PASSWORD, PASSWORD_DEFAULT);

        // Peta lookup nama -> id
        $companies = [];
        foreach ($companyModel->findAll() as $c) {
            $companies[$c['slug']] = (int) $c['id'];
        }
        $skills = [];
        foreach ($skillModel->findAll() as $s) {
            $skills[$s['name']] = (int) $s['id'];
        }
        $categories = [];
        foreach ($categoryModel->findAll() as $cat) {
            $categories[$cat['name']] = (int) $cat['id'];
        }

        // 1. Admin (1 akun)
        $this->ensureUser($userModel, [
            'company_id'    => null,
            'name'          => 'Admin JobConnect',
            'email'         => 'admin@jobconnect.example',
            'password_hash' => $passHash,
            'role'          => 'admin',
            'is_active'     => 1,
        ]);

        // 2. Rekruter (4 akun untuk 4 perusahaan)
        $recruiters = [
            ['Rina Kartika',    'rekruter1@jobconnect.example', 'pt-nusantara-digital-solusi'],
            ['Budi Santoso',    'rekruter2@jobconnect.example', 'cv-kreasi-analitika-mandiri'],
            ['Dina Larasati',   'rekruter3@jobconnect.example', 'pt-awan-karya-nusantara'],
            ['Hendra Wijaya',   'rekruter4@jobconnect.example', 'pt-rintisan-baru-sejahtera'],
        ];
        foreach ($recruiters as [$name, $email, $compSlug]) {
            $this->ensureUser($userModel, [
                'company_id'    => $companies[$compSlug] ?? null,
                'name'          => $name,
                'email'         => $email,
                'password_hash' => $passHash,
                'role'          => 'recruiter',
                'is_active'     => 1,
            ]);
        }

        // 3. Pelamar (15 akun: 13 profil lengkap termasuk pelamar13 tanpa skill untuk KT-02, dan pelamar14-15 is_complete=0 untuk SP-03)
        $candidates = [
            [
                'name' => 'Andi Pratama', 'email' => 'pelamar1@jobconnect.example', 'complete' => 1,
                'headline' => 'Backend Developer PHP & CodeIgniter 4',
                'bio' => 'Lulusan Teknik Informatika dengan pengalaman membangun sistem backend, integrasi MySQL, dan arsitektur REST API.',
                'city' => 'Surabaya', 'district' => 'Sukolilo', 'edu' => 's1', 'exp' => 2,
                'hours' => 'siang', 'mode' => 'hybrid', 'style' => 'kolaboratif', 'pace' => 'seimbang', 'ot' => 'sesekali', 'comm' => 'campuran', 'commute' => 45,
                'skills' => ['PHP', 'CodeIgniter 4', 'MySQL', 'REST API', 'Git', 'Bootstrap 5'],
                'interests' => [],
            ],
            [
                'name' => 'Siti Rahmawati', 'email' => 'pelamar2@jobconnect.example', 'complete' => 1,
                'headline' => 'Analis Data & Business Intelligence',
                'bio' => 'Berfokus pada pengolahan data bisnis menggunakan SQL Analitik, Python, dan visualisasi dasbor interaktif.',
                'city' => 'Surabaya', 'district' => 'Gubeng', 'edu' => 's1', 'exp' => 2,
                'hours' => 'pagi', 'mode' => 'hybrid', 'style' => 'mandiri', 'pace' => 'tenang', 'ot' => 'jarang', 'comm' => 'tertulis', 'commute' => 45,
                'skills' => ['Python', 'SQL Analitik', 'Power BI', 'Tableau', 'Excel Lanjutan'],
                'interests' => ['Data dan Analitik', 'Manajemen Produk'],
            ],
            [
                'name' => 'Dimas Nugroho', 'email' => 'pelamar3@jobconnect.example', 'complete' => 1,
                'headline' => 'Fullstack JavaScript & Cloud Engineer',
                'bio' => 'Senang bekerja jarak jauh penuh bersama tim produk lintas kota membangun aplikasi web modern dan skalabel.',
                'city' => 'Bandung', 'district' => 'Coblong', 'edu' => 's1', 'exp' => 3,
                'hours' => 'fleksibel', 'mode' => 'wfh', 'style' => 'mandiri', 'pace' => 'dinamis', 'ot' => 'sesekali', 'comm' => 'tertulis', 'commute' => 20,
                'skills' => ['JavaScript', 'TypeScript', 'React', 'Node.js', 'PostgreSQL', 'Docker', 'Git'],
                'interests' => ['Pengembangan Perangkat Lunak', 'Infrastruktur dan DevOps'],
            ],
            [
                'name' => 'Nadia Putri', 'email' => 'pelamar4@jobconnect.example', 'complete' => 1,
                'headline' => 'Desainer UI/UX & Peneliti Pengguna',
                'bio' => 'Merancang antarmuka web dan aplikasi yang mudah digunakan, aksesibel, dan berbasis hasil wawancara pengguna.',
                'city' => 'Surabaya', 'district' => 'Sukolilo', 'edu' => 's1', 'exp' => 2,
                'hours' => 'siang', 'mode' => 'hybrid', 'style' => 'kolaboratif', 'pace' => 'seimbang', 'ot' => 'jarang', 'comm' => 'campuran', 'commute' => 45,
                'skills' => ['Figma', 'Wireframing', 'Prototipe UI', 'Riset Pengguna', 'Design System', 'HTML & CSS'],
                'interests' => ['Desain UI/UX', 'Manajemen Produk'],
            ],
            [
                'name' => 'Rizky Ramadhan', 'email' => 'pelamar5@jobconnect.example', 'complete' => 1,
                'headline' => 'DevOps & Linux System Engineer',
                'bio' => 'Mengelola kontainer Docker, otomasi CI/CD, pemantauan server Linux, dan keandalan layanan produksi.',
                'city' => 'Jakarta', 'district' => 'Setiabudi', 'edu' => 's1', 'exp' => 4,
                'hours' => 'fleksibel', 'mode' => 'wfh', 'style' => 'mandiri', 'pace' => 'dinamis', 'ot' => 'sering', 'comm' => 'tertulis', 'commute' => 60,
                'skills' => ['Linux', 'Docker', 'CI/CD', 'Nginx', 'AWS Dasar', 'Git', 'Python'],
                'interests' => ['Infrastruktur dan DevOps', 'Keamanan Siber'],
            ],
            [
                'name' => 'Ayu Wulandari', 'email' => 'pelamar6@jobconnect.example', 'complete' => 1,
                'headline' => 'Quality Assurance Automation Engineer',
                'bio' => 'Menjaga kualitas rilis aplikasi web melalui pengujian unit, pengujian integrasi, dan skrip otomasi Selenium.',
                'city' => 'Surabaya', 'district' => 'Rungkut', 'edu' => 's1', 'exp' => 2,
                'hours' => 'siang', 'mode' => 'hybrid', 'style' => 'campuran', 'pace' => 'seimbang', 'ot' => 'jarang', 'comm' => 'campuran', 'commute' => 45,
                'skills' => ['Pengujian Unit', 'Pengujian Otomatis', 'Selenium', 'Git', 'SQL Analitik'],
                'interests' => ['Jaminan Mutu (QA)', 'Pengembangan Perangkat Lunak'],
            ],
            [
                'name' => 'Fajar Hidayat', 'email' => 'pelamar7@jobconnect.example', 'complete' => 1,
                'headline' => 'Frontend Developer Bootstrap & Vue.js',
                'bio' => 'Membangun antarmuka responsif dan cepat dengan perhatian khusus pada aksesibilitas dan pengalaman pengguna.',
                'city' => 'Surabaya', 'district' => 'Sukolilo', 'edu' => 'd3', 'exp' => 1,
                'hours' => 'pagi', 'mode' => 'wfo', 'style' => 'kolaboratif', 'pace' => 'dinamis', 'ot' => 'sesekali', 'comm' => 'lisan', 'commute' => 30,
                'skills' => ['HTML & CSS', 'Bootstrap 5', 'JavaScript', 'Vue.js', 'Git'],
                'interests' => ['Pengembangan Perangkat Lunak', 'Desain UI/UX'],
            ],
            [
                'name' => 'Lestari Kusuma', 'email' => 'pelamar8@jobconnect.example', 'complete' => 1,
                'headline' => 'Product Manager Digital',
                'bio' => 'Menjembatani kebutuhan bisnis, riset pengguna, dan tim rekayasa dengan metode Scrum dan Agile.',
                'city' => 'Jakarta', 'district' => 'Kebayoran Baru', 'edu' => 's2', 'exp' => 5,
                'hours' => 'siang', 'mode' => 'hybrid', 'style' => 'kolaboratif', 'pace' => 'dinamis', 'ot' => 'sesekali', 'comm' => 'lisan', 'commute' => 45,
                'skills' => ['Scrum & Agile', 'Manajemen Proyek', 'Riset Pengguna', 'SQL Analitik'],
                'interests' => ['Manajemen Produk'],
            ],
            [
                'name' => 'Bagus Setiawan', 'email' => 'pelamar9@jobconnect.example', 'complete' => 1,
                'headline' => 'Junior Web Developer PHP & MySQL',
                'bio' => 'Lulusan baru bersemangat tinggi di bidang pengembangan web PHP, CodeIgniter 4, dan desain basis data relasional.',
                'city' => 'Surabaya', 'district' => 'Mulyorejo', 'edu' => 's1', 'exp' => 0,
                'hours' => 'siang', 'mode' => 'hybrid', 'style' => 'campuran', 'pace' => 'seimbang', 'ot' => 'sesekali', 'comm' => 'campuran', 'commute' => 45,
                'skills' => ['PHP', 'CodeIgniter 4', 'MySQL', 'HTML & CSS', 'Bootstrap 5', 'Git'],
                'interests' => ['Pengembangan Perangkat Lunak'],
            ],
            [
                'name' => 'Clara Wijaya', 'email' => 'pelamar10@jobconnect.example', 'complete' => 1,
                'headline' => 'Spesialis Pemasaran Digital & SEO',
                'bio' => 'Mengelola strategi pertumbuhan organik, penulisan konten, dan kampanye kinerja digital berbasis data.',
                'city' => 'Yogyakarta', 'district' => 'Depok', 'edu' => 's1', 'exp' => 2,
                'hours' => 'fleksibel', 'mode' => 'wfh', 'style' => 'campuran', 'pace' => 'dinamis', 'ot' => 'jarang', 'comm' => 'campuran', 'commute' => 30,
                'skills' => ['SEO & SEM', 'Penulisan Konten', 'Excel Lanjutan'],
                'interests' => ['Pemasaran Digital'],
            ],
            [
                'name' => 'Eko Prasetyo', 'email' => 'pelamar11@jobconnect.example', 'complete' => 1,
                'headline' => 'Analis Keamanan Siber',
                'bio' => 'Berpengalaman melakukan audit kerentanan aplikasi web, penguatan server Linux, dan pemantauan insiden keamanan.',
                'city' => 'Surabaya', 'district' => 'Gubeng', 'edu' => 's1', 'exp' => 3,
                'hours' => 'malam', 'mode' => 'wfo', 'style' => 'mandiri', 'pace' => 'tenang', 'ot' => 'sering', 'comm' => 'tertulis', 'commute' => 60,
                'skills' => ['Linux', 'Nginx', 'Python', 'Docker', 'AWS Dasar'],
                'interests' => ['Keamanan Siber', 'Infrastruktur dan DevOps'],
            ],
            [
                'name' => 'Gita Permatasari', 'email' => 'pelamar12@jobconnect.example', 'complete' => 1,
                'headline' => 'Data Scientist Junior',
                'bio' => 'Tertarik pada pemodelan prediktif, pembersihan data, dan penyajian insight untuk keputusan manajemen.',
                'city' => 'Malang', 'district' => 'Lowokwaru', 'edu' => 's2', 'exp' => 1,
                'hours' => 'pagi', 'mode' => 'wfh', 'style' => 'mandiri', 'pace' => 'tenang', 'ot' => 'jarang', 'comm' => 'tertulis', 'commute' => 30,
                'skills' => ['Python', 'Machine Learning Dasar', 'SQL Analitik', 'Power BI'],
                'interests' => ['Data dan Analitik'],
            ],
            [
                // KT-02: Pelamar lengkap tanpa keterampilan tercatat
                'name' => 'Ilham Mahendra', 'email' => 'pelamar13@jobconnect.example', 'complete' => 1,
                'headline' => 'Lulusan Baru Siap Belajar (Tanpa Skill Tercatat)',
                'bio' => 'Lulusan baru yang ingin mencoba peluang karier di berbagai bidang teknologi dan produk digital.',
                'city' => 'Surabaya', 'district' => 'Sukolilo', 'edu' => 's1', 'exp' => 0,
                'hours' => 'siang', 'mode' => 'hybrid', 'style' => 'kolaboratif', 'pace' => 'seimbang', 'ot' => 'sesekali', 'comm' => 'campuran', 'commute' => 45,
                'skills' => [],
                'interests' => [],
            ],
            [
                // SP-03: Profil belum lengkap (is_complete = 0)
                'name' => 'Joko Susilo', 'email' => 'pelamar14@jobconnect.example', 'complete' => 0,
                'headline' => null, 'bio' => null, 'city' => null, 'district' => null, 'edu' => null, 'exp' => 0,
                'hours' => null, 'mode' => null, 'style' => null, 'pace' => null, 'ot' => null, 'comm' => null, 'commute' => null,
                'skills' => [], 'interests' => [],
            ],
            [
                // SP-03: Profil belum lengkap (biodata ada, kuesioner belum)
                'name' => 'Kartika Sari', 'email' => 'pelamar15@jobconnect.example', 'complete' => 0,
                'headline' => 'Calon Analis Bisnis',
                'bio' => 'Sedang melengkapi profil dan belum mengisi kuesioner kebiasaan kerja.',
                'city' => 'Surabaya', 'district' => 'Tegalsari', 'edu' => 's1', 'exp' => 1,
                'hours' => null, 'mode' => null, 'style' => null, 'pace' => null, 'ot' => null, 'comm' => null, 'commute' => null,
                'skills' => ['Excel Lanjutan'], 'interests' => [],
            ],
        ];

        foreach ($candidates as $c) {
            $userId = $this->ensureUser($userModel, [
                'company_id'    => null,
                'name'          => $c['name'],
                'email'         => $c['email'],
                'password_hash' => $passHash,
                'role'          => 'candidate',
                'is_active'     => 1,
            ]);

            $existingProfile = $profileModel->findByUserId($userId);
            if ($existingProfile === null) {
                $profileId = (int) $profileModel->insert([
                    'user_id'             => $userId,
                    'headline'            => $c['headline'],
                    'bio'                 => $c['bio'],
                    'photo_path'          => null,
                    'city'                => $c['city'],
                    'district'            => $c['district'],
                    'education_level'     => $c['edu'],
                    'experience_years'    => $c['exp'],
                    'productive_hours'    => $c['hours'],
                    'work_mode'           => $c['mode'],
                    'work_style'          => $c['style'],
                    'env_pace'            => $c['pace'],
                    'overtime_tolerance'  => $c['ot'],
                    'comm_style'          => $c['comm'],
                    'max_commute_minutes' => $c['commute'],
                    'is_complete'         => $c['complete'],
                ], true);
            } else {
                $profileId = (int) $existingProfile['id'];
            }

            foreach ($c['skills'] as $skName) {
                if (isset($skills[$skName])) {
                    $exists = $candSkill->where('candidate_id', $profileId)->where('skill_id', $skills[$skName])->first();
                    if ($exists === null) {
                        $candSkill->insert(['candidate_id' => $profileId, 'skill_id' => $skills[$skName]]);
                    }
                }
            }

            foreach ($c['interests'] as $catName) {
                if (isset($categories[$catName])) {
                    $exists = $candInterest->where('candidate_id', $profileId)->where('category_id', $categories[$catName])->first();
                    if ($exists === null) {
                        $candInterest->insert(['candidate_id' => $profileId, 'category_id' => $categories[$catName]]);
                    }
                }
            }
        }
    }

    private function ensureUser(UserModel $model, array $data): int
    {
        $existing = $model->findByEmail($data['email']);
        if ($existing !== null) {
            return (int) $existing['id'];
        }

        return (int) $model->insert($data, true);
    }
}
