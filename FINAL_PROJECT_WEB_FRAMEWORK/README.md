# JobConnect

**Lowongan yang cocok dengan cara Anda bekerja, bukan hanya dengan CV Anda.**

JobConnect adalah aplikasi web portal lowongan kerja berbasis **CodeIgniter 4.7.7**, **MySQL/MariaDB**, **Bootstrap 5.3.3 lokal**, dan **font Inter lokal** (100% *offline-first* tanpa CDN eksternal) yang mempertemukan pelamar dan perusahaan melalui mekanisme **swipe dua arah** (*mutual match*) dengan **skor kecocokan transparan 0–100** (40% kualifikasi + 60% kebiasaan kerja pada 7 dimensi).

> **Mata Kuliah:** Pemrograman Berbasis Kerangka Kerja (PBKK) — Final Project Project Based Learning  
> **Departemen:** Teknik Informatika

---

## Ringkasan Fitur Utama

- **Autentikasi & Tiga Peran (`Pelamar`, `Rekruter`, `Admin`):** enkripsi kata sandi (`password_hash`/`password_verify`), filter CSRF global, `RoleFilter` sisi server, `ProfilLengkapFilter`, verifikasi kepemilikan data (HTTP 403), serta aktivasi/penonaktifan akun oleh admin.
- **CRUD Penuh (13 Tabel Berelasi & 19 Kunci Asing):** kategori lowongan (dengan proteksi hapus `ON DELETE RESTRICT`), keterampilan baku, profil perusahaan + unggah logo tervalidasi, verifikasi perusahaan oleh admin, lowongan lengkap 6 dimensi budaya kerja + pengarsipan (`archived`), serta biodata + foto + kuesioner kebiasaan kerja 7 dimensi pelamar.
- **Mesin Skor Deterministik (`MatchScoreService` + `KomuteEstimator`):** satu sumber kebenaran dengan 10 dimensi berbobot tetap berjumlah 100 (40 kualifikasi + 60 kebiasaan), rincian alasan berbahasa Indonesia per dimensi, estimasi komute lokal tanpa API peta, dan halaman uji internal `/uji-skor`.
- **Deck & Swipe Dua Arah Interaktif (`swipe.js` Pointer Events):** 5 gerbang keras (`DeckService`), urutan skor menurun + *tie-breaker* `published_at`, efek tumpukan kartu (*card stack*), stempel overlay dinamis `SUKA`/`LEWATI`, tiga jalur masukan setara (geser tetikus/sentuh, tombol Suka/Lewati ≥ 56 px, panah papan ketik `←`/`→`), transaksi mutual match anti *race condition* (`MatchService`), dan modal perayaan *Mutual Match*.
- **Siklus Lamaran & Riwayat Status (`LamaranService`):** perpindahan tahap berurutan (`baru → penyaringan → wawancara → penawaran → diterima` atau `ditolak`), pembatalan oleh pelamar sebelum status akhir, *progress bar* + *vertical stepper*, dan lini masa catatan rekruter atomik.
- **Dashboard Tiga Peran & Laporan Corong Rekrutmen:** ringkasan metrik nyata per peran, pelacakan `view_count`, laporan corong per lowongan (`Tayangan`, `Minat`, `Match`, `Lamaran`, `Diterima`), filter rentang tanggal, dan ekspor berkas CSV.

---

## Prasyarat Sistem

- **PHP 8.2+** dengan ekstensi aktif: `intl`, `mbstring`, `mysqlnd`, `mysqli`, `json`, `curl`, dan `zip`.
- **MySQL 8.0+** atau **MariaDB 10.4+** (mendukung tipe kolom `JSON`, port `3306` aktif — misalnya via XAMPP).
- **Composer 2.x** (untuk memasang dependensi CodeIgniter 4).

---

## Langkah Instalasi dari Nol (NFR-009 / T100)

### Opsi A — Instalasi Melalui Migrasi & Seeder (Direkomendasikan)

1. **Masuk ke folder `01_SOURCE_CODE/` dan pasang dependensi Composer:**
   ```powershell
   cd 01_SOURCE_CODE
   composer install
   ```

2. **Buat basis data MySQL `jobconnect_db`:**
   ```sql
   CREATE DATABASE IF NOT EXISTS jobconnect_db
     CHARACTER SET utf8mb4
     COLLATE utf8mb4_general_ci;
   ```

3. **Salin `.env.example` menjadi `.env`** dan sesuaikan kredensial basis data lokal Anda:
   ```ini
   CI_ENVIRONMENT = development
   app.baseURL = 'http://localhost:8080/'

   database.default.hostname = 127.0.0.1
   database.default.database = jobconnect_db
   database.default.username = root
   database.default.password =
   database.default.DBDriver = MySQLi
   database.default.port = 3306
   ```

4. **Jalankan migrasi 13 tabel + 19 kunci asing:**
   ```powershell
   php spark migrate
   ```
   *(Untuk mengatur ulang skema dari awal: `php spark migrate:refresh`)*

5. **Isi data benih siap demo (`DatabaseSeeder`):**
   ```powershell
   php spark db:seed DatabaseSeeder
   ```

6. **Jalankan server pengembangan lokal:**
   ```powershell
   php spark serve
   ```
   Buka `http://localhost:8080/` pada peramban. Seluruh halaman, Bootstrap, ikon SVG, dan font Inter berjalan **100% lokal tanpa koneksi internet**.

### Opsi B — Impor Langsung Berkas Dump SQL

Anda juga dapat langsung mengimpor `02_DATABASE/jobconnect.sql` (yang sudah memuat 13 tabel, 19 kunci asing, dan seluruh data benih siap demo) melalui phpMyAdmin atau CLI MySQL:
```powershell
mysql -h 127.0.0.1 -u root < 02_DATABASE/jobconnect.sql
```
Setelah impor, jalankan `composer install`, salin `.env.example` menjadi `.env`, lalu jalankan `php spark serve` di dalam `01_SOURCE_CODE/`.

---

## Akun Demo (Data Benih)

Seluruh akun demo menggunakan domain `@jobconnect.example` dengan kata sandi seragam: **`Password123!`**

| Peran | Surel | Keterangan & Skenario Demo |
|---|---|---|
| **Admin** | `admin@jobconnect.example` | Dashboard admin, kelola pengguna, verifikasi perusahaan, kategori & keterampilan |
| **Rekruter 1** | `rekruter1@jobconnect.example` | `PT Nusantara Digital Solusi` (Terverifikasi — 5 lowongan tayang, punya match, lamaran `diterima`, laporan corong) |
| **Rekruter 2** | `rekruter2@jobconnect.example` | `CV Kreasi Analitika Mandiri` (Terverifikasi — lowongan data/keamanan, 1 lowongan diarsipkan, uji SP-16 lintas perusahaan) |
| **Rekruter 3** | `rekruter3@jobconnect.example` | `PT Awan Karya Nusantara` (Terverifikasi — lowongan WFH lintas kota & WFO Jakarta untuk uji KT-04 & SP-06) |
| **Rekruter 4** | `rekruter4@jobconnect.example` | `PT Rintisan Baru Sejahtera` (**Belum Terverifikasi** — untuk demo SP-18 lowongan tertahan sebagai draf) |
| **Pelamar 1** | `pelamar1@jobconnect.example` | Profil lengkap (Surabaya), memiliki lamaran `diterima` & 8 kartu terurut skor di deck |
| **Pelamar 2–12** | `pelamar2@jobconnect.example` s/d `pelamar12@jobconnect.example` | Profil lengkap dengan variasi lokasi, kebiasaan kerja, match, dan tahap lamaran |
| **Pelamar 13** | `pelamar13@jobconnect.example` | Profil lengkap **tanpa keterampilan** (uji kasus tepi KT-02) |
| **Pelamar 14–15** | `pelamar14@jobconnect.example`, `pelamar15@jobconnect.example` | Profil **belum lengkap** (`is_complete = 0` — uji `ProfilLengkapFilter` SP-03) |

- Halaman uji internal mesin skor: `http://localhost:8080/uji-skor`

---

## Pengujian Otomatis & Hasil Verifikasi

- **Unit Test Mesin Skor (PHPUnit — `OK: 12 tests, 94 assertions`):**
  ```powershell
  php vendor/phpunit/phpunit/phpunit --no-coverage tests/unit/MatchScoreServiceTest.php
  ```
- **Rekap Hasil Pengujian Fase 9:**
  - `20/20` Skenario Penerimaan (`SP-01` s/d `SP-20`) **LULUS**.
  - `8/8` Kasus Tepi (`KT-01` s/d `KT-08`) **LULUS**.
  - `10/10` Jalur Gagal Keamanan & Integritas **LULUS**.
  - Performa muat deck (`NFR-001`): rata-rata **89,40 ms** (pelamar) & **95,01 ms** (rekruter), jauh di bawah batas `2000 ms`.
  - Audit offline (`NFR-006`): **0** rujukan CDN eksternal.
  - Responsif & aksesibilitas (`NFR-002`, `NFR-004`): `0 px` gulir mendatar di `390 px`, `768 px`, `1440 px`; seluruh kontras teks ≥ `4,5:1`; target sentuh ≥ `44 px`.

---

## Struktur Folder Pengumpulan (`FINAL_PROJECT_WEB_FRAMEWORK/`)

```text
FINAL_PROJECT_WEB_FRAMEWORK/
├── 01_SOURCE_CODE/              Kode sumber bersih aplikasi (tanpa vendor/, writable/cache, writable/logs, .git)
├── 02_DATABASE/
│   ├── jobconnect.sql           Hasil dump basis data MySQL/MariaDB beserta seluruh data benih
│   ├── ERD.mmd                  Sumber diagram ERD 13 tabel (siap ekspor ke ERD.png)
│   └── ERD.png                  [Ekspor dari ERD.mmd sebelum pengumpulan]
├── 03_DOKUMENTASI/
│   ├── UseCase.mmd              Sumber Use Case Diagram 3 aktor (siap ekspor ke UseCase.png)
│   ├── ActivityDiagram.mmd      Sumber Activity Diagram swipe -> match -> lamaran (siap ekspor ke ActivityDiagram.png)
│   ├── PANDUAN_EKSPOR_DIAGRAM.md Panduan merender berkas .mmd ke PNG resolusi tinggi
│   ├── UseCase.png              [Ekspor dari UseCase.mmd sebelum pengumpulan]
│   ├── ActivityDiagram.png      [Ekspor dari ActivityDiagram.mmd sebelum pengumpulan]
│   └── Screenshot/              Folder tangkapan layar bukti uji SP-01 s/d SP-20
├── 04_LAPORAN/
│   ├── Laporan_Final_Project.md Draf laporan lengkap 6 bab (siap konversi ke PDF)
│   └── Laporan_Final_Project.pdf [Konversi dari .md sebelum pengumpulan]
├── 05_VIDEO_DEMO/
│   ├── naskah-demo.md           Naskah demonstrasi lengkap 5–10 menit
│   └── Video_Demo.mp4           [Rekaman video demo sesuai naskah]
└── README.md                    Panduan pemasangan, akun demo, dan tabel kontribusi tim
```

---

## Tabel Kontribusi Anggota Tim (Pasal X.3 Constitution)

> **Catatan sebelum pengumpulan:** Lengkapi kolom Anggota 2 (Nama, NRP, persentase, dan rincian commit/tugas) sesuai pembagian kerja aktual tim Anda.

| No | Nama Anggota | NRP | Peran Utama | Cakupan Tugas (`tasks.md`) | Persentase Kontribusi |
|---|---|---|---|---|---|
| 1 | Malvin Jonathan | 5025241238 | Arsitektur Backend, Mesin Skor, Deck/Match & Pengujian | `[Isi rentang tugas, mis. T001–T028, T053–T080, T095–T105]` | `[Isi %]` |
| 2 | `[Nama Anggota 2]` | `[NRP Anggota 2]` | `[Isi peran, mis. CRUD Inti, UI/UX Responsif, Laporan & Dokumentasi]` | `[Isi rentang tugas, mis. T029–T052, T081–T094, T106–T109]` | `[Isi %]` |
