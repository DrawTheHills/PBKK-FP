<?php

namespace App\Database\Seeds;

use App\Models\ApplicationModel;
use App\Models\CandidateProfileModel;
use App\Models\JobModel;
use App\Models\UserModel;
use App\Services\LamaranService;
use CodeIgniter\Database\Seeder;

/**
 * Menggerakkan lamaran hasil match melalui LamaranService agar tersebar di seluruh tahap status
 * (termasuk minimal satu lamaran mencapai status akhir 'diterima' — Pasal V.3 & plan.md bagian 8).
 */
class LamaranSeeder extends Seeder
{
    public function run()
    {
        $lamaranService = new LamaranService();
        $appModel       = new ApplicationModel();
        $userModel      = new UserModel();
        $profileModel   = new CandidateProfileModel();
        $jobModel       = new JobModel();

        $users = [];
        $profilesByEmail = [];
        foreach ($userModel->findAll() as $u) {
            $users[$u['email']] = (int) $u['id'];
            if ($u['role'] === 'candidate') {
                $p = $profileModel->findByUserId((int) $u['id']);
                if ($p !== null) {
                    $profilesByEmail[$u['email']] = (int) $p['id'];
                }
            }
        }
        $jobs = [];
        foreach ($jobModel->findAll() as $j) {
            $jobs[$j['slug']] = (int) $j['id'];
        }

        // Jalur status untuk masing-masing lamaran:
        // 1. pelamar1 x backend-developer-codeigniter-4 -> DITERIMA (alur lengkap 4 perpindahan)
        // 2. pelamar2 x data-analyst-bisnis-sql         -> PENAWARAN
        // 3. pelamar3 x senior-fullstack-engineer-wfh   -> WAWANCARA
        // 4. pelamar4 x product-designer-ui-ux          -> PENYARINGAN
        // 5. pelamar5 x cloud-devops-engineer-wfh       -> DITERIMA (kedua)
        // 6. pelamar6 x qa-engineer-otomatisasi-web     -> DITOLAK
        // 7. pelamar7 x frontend-web-developer-wfo      -> DIBATALKAN (oleh pelamar)
        // 8. pelamar9 x backend-developer-codeigniter-4 -> tetap BARU
        $journeys = [
            ['pelamar1@jobconnect.example', 'backend-developer-codeigniter-4', [
                ['penyaringan', 'recruiter', 'rekruter1@jobconnect.example', 'Skor kecocokan kebiasaan kerja sangat tinggi; lanjut penyaringan berkas.', '2026-12-04 09:00:00'],
                ['wawancara',   'recruiter', 'rekruter1@jobconnect.example', 'Undangan wawancara teknis daring bersama Tech Lead.',                    '2026-12-06 10:00:00'],
                ['penawaran',   'recruiter', 'rekruter1@jobconnect.example', 'Hasil wawancara sangat baik; surat penawaran kerja telah dikirim.',       '2026-12-08 14:00:00'],
                ['diterima',    'recruiter', 'rekruter1@jobconnect.example', 'Kandidat menyetujui penawaran dan resmi bergabung bulan depan.',          '2026-12-10 11:00:00'],
            ]],
            ['pelamar2@jobconnect.example', 'data-analyst-bisnis-sql', [
                ['penyaringan', 'recruiter', 'rekruter2@jobconnect.example', 'Portofolio SQL Analitik & Power BI sangat relevan.',                      '2026-12-05 10:00:00'],
                ['wawancara',   'recruiter', 'rekruter2@jobconnect.example', 'Wawancara studi kasus analitik bersama manajer data.',                    '2026-12-08 13:00:00'],
                ['penawaran',   'recruiter', 'rekruter2@jobconnect.example', 'Surat penawaran kompensasi & jadwal hybrid dikirim untuk ditinjau.',      '2026-12-11 10:00:00'],
            ]],
            ['pelamar3@jobconnect.example', 'senior-fullstack-engineer-wfh', [
                ['penyaringan', 'recruiter', 'rekruter3@jobconnect.example', 'Pengalaman kerja WFH dan stack TypeScript/React sangat sesuai.',          '2026-12-06 11:00:00'],
                ['wawancara',   'recruiter', 'rekruter3@jobconnect.example', 'Dijadwalkan sesi wawancara arsitektur & live coding.',                    '2026-12-09 14:00:00'],
            ]],
            ['pelamar4@jobconnect.example', 'product-designer-ui-ux', [
                ['penyaringan', 'recruiter', 'rekruter1@jobconnect.example', 'Portofolio desain UI/UX sedang ditinjau oleh Lead Designer.',               '2026-12-07 10:30:00'],
            ]],
            ['pelamar5@jobconnect.example', 'cloud-devops-engineer-wfh', [
                ['penyaringan', 'recruiter', 'rekruter3@jobconnect.example', 'Kualifikasi Docker, CI/CD, dan Linux memenuhi seluruh kriteria.',          '2026-12-08 09:30:00'],
                ['wawancara',   'recruiter', 'rekruter3@jobconnect.example', 'Wawancara infrastruktur dengan VP Engineering.',                            '2026-12-09 15:00:00'],
                ['penawaran',   'recruiter', 'rekruter3@jobconnect.example', 'Penawaran paket kerja jarak jauh penuh dikirimkan.',                      '2026-12-11 09:00:00'],
                ['diterima',    'recruiter', 'rekruter3@jobconnect.example', 'Kandidat resmi diterima sebagai Cloud & DevOps Engineer.',                '2026-12-12 16:00:00'],
            ]],
            ['pelamar6@jobconnect.example', 'qa-engineer-otomatisasi-web', [
                ['penyaringan', 'recruiter', 'rekruter1@jobconnect.example', 'Masuk tahap penyaringan awal QA Automation.',                               '2026-12-09 10:00:00'],
                ['ditolak',     'recruiter', 'rekruter1@jobconnect.example', 'Terima kasih telah berpartisipasi; posisi saat ini telah terisi.',        '2026-12-11 17:00:00'],
            ]],
            ['pelamar7@jobconnect.example', 'frontend-web-developer-wfo', [
                ['penyaringan', 'recruiter', 'rekruter1@jobconnect.example', 'Berkas masuk tahap penyaringan tim Frontend.',                              '2026-12-10 10:00:00'],
                ['dibatalkan',  'candidate', 'pelamar7@jobconnect.example',  'Saya membatalkan lamaran karena jadwal kuliah akhir semester.',           '2026-12-11 19:00:00'],
            ]],
        ];

        foreach ($journeys as [$candEmail, $jobSlug, $steps]) {
            if (! isset($profilesByEmail[$candEmail], $jobs[$jobSlug])) {
                continue;
            }
            $app = $appModel
                ->where('candidate_id', $profilesByEmail[$candEmail])
                ->where('job_id', $jobs[$jobSlug])
                ->first();

            if ($app === null || $app['status'] !== 'baru') {
                continue;
            }

            foreach ($steps as [$toStatus, $actorRole, $actorEmail, $note, $ts]) {
                $actorUserId = $users[$actorEmail] ?? 0;
                if ($actorUserId <= 0) {
                    continue;
                }
                $lamaranService->transition((int) $app['id'], $toStatus, $actorRole, $actorUserId, $note, $ts);
            }
        }
    }
}
