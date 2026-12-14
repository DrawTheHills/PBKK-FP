<?php

use CodeIgniter\Model;

if (! function_exists('generate_unique_slug')) {
    /**
     * Membuat slug unik berbasis teks untuk tabel yang dikelola model tertentu.
     */
    function generate_unique_slug(Model $model, string $text, ?int $ignoreId = null): string
    {
        helper('url');
        $base = url_title(trim($text), '-', true);
        if ($base === '') {
            $base = 'item';
        }

        $slug    = $base;
        $counter = 2;

        while (true) {
            $builder = $model->builder()->where('slug', $slug);
            if ($ignoreId !== null) {
                $builder->where('id !=', $ignoreId);
            }

            if ($builder->countAllResults() === 0) {
                return $slug;
            }

            $slug = $base . '-' . $counter;
            $counter++;
        }
    }
}

if (! function_exists('jc_options')) {
    /**
     * Daftar opsi ENUM beserta label Bahasa Indonesia yang konsisten di seluruh aplikasi.
     *
     * @return array<string, array<string, string>>
     */
    function jc_options(): array
    {
        return [
            'company_size' => [
                '1-10'   => '1–10 karyawan',
                '11-50'  => '11–50 karyawan',
                '51-200' => '51–200 karyawan',
                '200+'   => 'Lebih dari 200 karyawan',
            ],
            'education' => [
                'sma' => 'SMA / SMK',
                'd3'  => 'Diploma 3 (D3)',
                's1'  => 'Sarjana (S1)',
                's2'  => 'Magister (S2)',
                's3'  => 'Doktor (S3)',
            ],
            'work_hours' => [
                'pagi'      => 'Pagi (07.00–15.00)',
                'siang'     => 'Siang (09.00–17.00)',
                'malam'     => 'Malam / Shift Malam',
                'fleksibel' => 'Fleksibel',
            ],
            'work_mode' => [
                'wfo'    => 'Kantor Penuh (WFO)',
                'hybrid' => 'Hibrida (Hybrid)',
                'wfh'    => 'Jarak Jauh Penuh (WFH)',
            ],
            'work_style' => [
                'mandiri'     => 'Mandiri',
                'campuran'    => 'Campuran',
                'kolaboratif' => 'Kolaboratif',
            ],
            'env_pace' => [
                'tenang'   => 'Tenang & Terstruktur',
                'seimbang' => 'Seimbang',
                'dinamis'  => 'Dinamis & Cepat',
            ],
            'overtime' => [
                'jarang'   => 'Jarang Lembur',
                'sesekali' => 'Sesekali Lembur',
                'sering'   => 'Siap / Sering Lembur',
            ],
            'comm_style' => [
                'tertulis' => 'Dominan Tertulis (Chat/Dokumen)',
                'campuran' => 'Campuran',
                'lisan'    => 'Dominan Lisan (Rapat/Diskusi Langsung)',
            ],
            'job_status' => [
                'draft'     => 'Draf',
                'published' => 'Tayang',
                'archived'  => 'Diarsipkan',
            ],
            'application_status' => [
                'baru'        => 'Baru',
                'penyaringan' => 'Penyaringan',
                'wawancara'   => 'Wawancara',
                'penawaran'   => 'Penawaran',
                'diterima'    => 'Diterima',
                'ditolak'     => 'Ditolak',
                'dibatalkan'  => 'Dibatalkan',
            ],
        ];
    }
}

if (! function_exists('jc_label')) {
    function jc_label(string $group, ?string $value, string $fallback = '-'): string
    {
        if ($value === null || $value === '') {
            return $fallback;
        }

        $options = jc_options();

        return $options[$group][$value] ?? $value;
    }
}

if (! function_exists('jc_format_rupiah')) {
    function jc_format_rupiah(?int $min, ?int $max): string
    {
        if ($min === null && $max === null) {
            return 'Kompetitif / Negosiasi';
        }
        if ($min !== null && $max !== null) {
            return 'Rp ' . number_format($min, 0, ',', '.') . ' – Rp ' . number_format($max, 0, ',', '.');
        }
        if ($min !== null) {
            return 'Mulai Rp ' . number_format($min, 0, ',', '.');
        }

        return 'Hingga Rp ' . number_format($max, 0, ',', '.');
    }
}

if (! function_exists('jc_status_badge_class')) {
    function jc_status_badge_class(string $status): string
    {
        return match ($status) {
            'baru'        => 'bg-primary',
            'penyaringan' => 'bg-info text-dark',
            'wawancara'   => 'bg-warning text-dark',
            'penawaran'   => 'jc-badge-offer',
            'diterima'    => 'bg-success',
            'ditolak'     => 'bg-danger',
            'dibatalkan'  => 'bg-secondary',
            default       => 'bg-secondary',
        };
    }
}

