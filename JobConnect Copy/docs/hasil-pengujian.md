# Laporan Hasil Pengujian — JobConnect

**Dokumen Pengujian Resmi (Pasal XI Constitution & Tugas T095–T101)**

| Kolom | Isi |
|---|---|
| Aplikasi | JobConnect (CodeIgniter 4.7.7 + MySQL/MariaDB + Bootstrap 5.3.3 lokal) |
| Tanggal Pengujian | 13 Desember 2026 |
| Lingkungan | PHP 8.2.12 (XAMPP), MariaDB 10.4.32, Windows 11, Google Chrome (CDP) |
| Sumber Data Uji | `php spark migrate:refresh` + `php spark db:seed DatabaseSeeder` |
| Hasil Keseluruhan | **LULUS (31/31 skenario HTTP/sistem + 12/12 unit test PHPUnit + 16/16 WCAG AA + 12/12 CDP responsif)** |

---

## 1. Ringkasan Data Benih (`DatabaseSeeder` — T095)

| Entitas / Metrik | Jumlah / Nilai | Syarat Referensi | Status |
|---|---|---|---|
| Kategori lowongan (`job_categories`) | 8 | 8 kategori (`plan.md` 8) | Lulus |
| Keterampilan (`skills`) | 40 | 40 keterampilan (`plan.md` 8) | Lulus |
| Perusahaan (`companies`) | 4 (3 terverifikasi, 1 belum) | Min. 3 terverifikasi + 1 belum (SP-18) | Lulus |
| Pengguna (`users`) | 20 (1 admin, 4 rekruter, 15 pelamar) | 1 + 4 + 15 (`plan.md` 8) | Lulus |
| Lowongan (`jobs`) | 15 (12 tayang, 2 draf, 1 arsip) | 12 + 2 + 1 (`plan.md` 8) | Lulus |
| Swipe (`swipes`) | 26 (lewat `MatchService`) | Melalui layanan (`plan.md` 8) | Lulus |
| Match (`matches`) | 8 (lewat `MatchService`) | Min. 6 match (Pasal V.3) | Lulus |
| Lamaran (`applications`) | 8 (tersebar pada seluruh 7 status, 2 `diterima`) | Min. 1 mencapai `diterima` (Pasal V.3) | Lulus |
| Riwayat status (`application_status_logs`) | 26 (lewat `LamaranService`) | Transaksional (Pasal VIII.3) | Lulus |
| Rasio match dari swipe kanan pelamar | **57,1%** (8 dari 14) | Minimal 20% (`PRD.md` 7.1) | Lulus |
| Rata-rata skor kecocokan match | **98,6 / 100** (min 89, maks 100) | Minimal 70 / 100 (`PRD.md` 7.1) | Lulus |

---

## 2. Pengujian 20 Skenario Penerimaan (SP-01 s/d SP-20 — T096)

| ID | Skenario | Langkah Uji Ringkas | Hasil Diharapkan | Hasil Aktual | Status | Tangkapan Layar |
|---|---|---|---|---|---|---|
| **SP-01** | Pendaftaran pelamar | `POST /daftar` dengan surel baru & peran `candidate` | Akun `candidate` + baris profil tercipta, diarahkan ke `/pelamar/profil` | Akun & profil terbentuk (`password_hash`), redirect ke `/pelamar/profil` | **LULUS** | `03_DOKUMENTASI/Screenshot/SP-01.png` |
| **SP-02** | Surel ganda ditolak | `POST /daftar` memakai `pelamar1@jobconnect.example` | Ditolak dengan pesan surel sudah terpakai | Redirect `/daftar`, pesan `"Surel tersebut sudah terpakai"`, jumlah akun tetap | **LULUS** | `03_DOKUMENTASI/Screenshot/SP-02.png` |
| **SP-03** | Deck terkunci tanpa profil kebiasaan | Masuk sebagai `pelamar14` (`is_complete=0`), buka `/pelamar/deck` | Diarahkan ke `/pelamar/profil` oleh `ProfilLengkapFilter` | Redirect ke `/pelamar/profil` dengan peringatan Bahasa Indonesia | **LULUS** | `03_DOKUMENTASI/Screenshot/SP-03.png` |
| **SP-04** | Kartu membawa skor & alasan | Masuk `pelamar1`, muat `/pelamar/deck/cards` | Setiap kartu membawa skor 0–100 + min. 3 alasan + 10 rincian | 8 kartu tampil (rentang skor `47..100`), tiap kartu punya 3 alasan utama & 10 rincian | **LULUS** | `03_DOKUMENTASI/Screenshot/SP-04.png` |
| **SP-05** | Urutan deck menurun | Periksa urutan skor pada kartu deck `pelamar1` | Terurut dari skor tertinggi ke terendah | Urutan skor: `100, 75, 62, 57, 57, 51, 49, 47` (monoton turun) | **LULUS** | `03_DOKUMENTASI/Screenshot/SP-05.png` |
| **SP-06** | Gerbang keras menyaring deck | Cek kemunculan lowongan WFO Jakarta & draf pada deck `pelamar1` (Surabaya, batas 45 mnt) | Tidak muncul sama sekali di deck | `Senior Product Manager (WFO Jakarta)` & lowongan draf/unverified tidak muncul | **LULUS** | `03_DOKUMENTASI/Screenshot/SP-06.png` |
| **SP-07** | Swipe kanan tercatat | `POST /pelamar/deck/swipe` arah `right` + CSRF, lalu muat ulang `/cards` | Tercatat di `swipes` dan kartu hilang permanen dari deck | HTTP 200, tersimpan dengan `score_snapshot`, tidak muncul lagi pada `/cards` | **LULUS** | `03_DOKUMENTASI/Screenshot/SP-07.png` |
| **SP-08** | Swipe tidak bisa ganda | Kirim ulang `POST /pelamar/deck/swipe` untuk `job_id` yang sama | Ditolak indeks unik DB, jumlah baris tidak bertambah | HTTP 409, pesan duplikat Bahasa Indonesia, baris `swipes` tetap 1 | **LULUS** | `03_DOKUMENTASI/Screenshot/SP-08.png` |
| **SP-09** | Match terbentuk dua arah | `rekruter1` swipe kanan `pelamar1` pada lowongan QA yang sudah di-like `pelamar1` | Terbentuk 1 match + 1 lamaran berstatus `baru` | HTTP 200, `matched=true`, 1 baris `matches` + 1 `applications` (`baru`) + 1 log awal | **LULUS** | `03_DOKUMENTASI/Screenshot/SP-09.png` |
| **SP-10** | Satu arah belum cukup | Cek `matches` untuk pasangan yang baru di-like `pelamar1` saja | Belum ada baris match | 0 baris match sebelum pihak lawan menyapu kanan | **LULUS** | `03_DOKUMENTASI/Screenshot/SP-10.png` |
| **SP-11** | Match tidak kembar (anti balapan) | Simulasi `INSERT IGNORE` ganda ke `matches` pada pasangan sama | Tepat 1 match & 1 lamaran terbentuk | `affected_rows = 0`, tidak ada duplikat match maupun lamaran | **LULUS** | `03_DOKUMENTASI/Screenshot/SP-11.png` |
| **SP-12** | Lowongan ditutup menghentikan deck | `rekruter1` mengarsipkan lowongan QA yang sudah bermatch, cek deck pelamar lain | Hilang dari deck, match & lamaran yang sudah ada tetap utuh | Lowongan hilang dari deck `pelamar9`, lamaran terkait tetap utuh | **LULUS** | `03_DOKUMENTASI/Screenshot/SP-12.png` |
| **SP-13** | Status lamaran bergerak maju | `rekruter1` memindahkan lamaran `baru → penyaringan` beserta catatan | Status berubah dan tercatat di `application_status_logs` | Status menjadi `penyaringan`, log bertambah dalam 1 transaksi DB | **LULUS** | `03_DOKUMENTASI/Screenshot/SP-13.png` |
| **SP-14** | Lompatan status ditolak | `rekruter1` mencoba mengubah `baru → diterima` langsung | Ditolak dengan pesan menyebut tahap sah berikutnya | Ditolak, pesan menyebut `"Penyaringan"` atau `"Ditolak"`, status tetap `baru` | **LULUS** | `03_DOKUMENTASI/Screenshot/SP-14.png` |
| **SP-15** | Akses lintas peran ditolak | `pelamar1` membuka `/admin/dashboard` dan `/rekruter/laporan` | Ditolak di server & dialihkan ke beranda pelamar | Kedua permintaan dialihkan ke `/pelamar/dashboard` oleh `RoleFilter` | **LULUS** | `03_DOKUMENTASI/Screenshot/SP-15.png` |
| **SP-16** | Data milik orang lain tidak terbaca | `rekruter2` membuka `/rekruter/lamaran/{id}` milik perusahaan `rekruter1` | Akses ditolak di sisi server | HTTP 403 (`errors/forbidden`) | **LULUS** | `03_DOKUMENTASI/Screenshot/SP-16.png` |
| **SP-17** | Laporan corong & ekspor CSV | `rekruter1` membuka `/rekruter/laporan` & mengunduh `/rekruter/laporan/ekspor-csv` | Angka cocok dengan SQL dan ekspor berformat `text/csv` | HTTP 200, angka 100% cocok SQL, CSV sah dengan `Content-Type: text/csv` | **LULUS** | `03_DOKUMENTASI/Screenshot/SP-17.png` |
| **SP-18** | Perusahaan belum terverifikasi | `rekruter4` (`verified_at=NULL`) menerbitkan lowongan (`status=published`) | Dipaksa tersimpan sebagai `draft`, tidak masuk deck | Tersimpan sebagai `draft` dengan peringatan verifikasi admin | **LULUS** | `03_DOKUMENTASI/Screenshot/SP-18.png` |
| **SP-19** | Antarmuka responsif 390px | Uji tata letak melalui Chrome DevTools Protocol pada lebar 390px | 0 px gulir mendatar, tombol ≥ 44px | `innerWidth = 390`, `scrollWidth = 390`, `minBtnHeight = 44px` | **LULUS** | `03_DOKUMENTASI/Screenshot/SP-19.png` |
| **SP-20** | Kegagalan jaringan tidak menelan aksi | Uji jalur `catch` pada `kirimSwipe()` di `public/assets/js/swipe.js` | Kartu dikembalikan ke posisi semula + muncul pesan error | `resetCardPosition(true)` & `showError(...)` dipanggil saat error HTTP/jaringan | **LULUS** | `03_DOKUMENTASI/Screenshot/SP-20.png` |

---

## 3. Pengujian 8 Kasus Tepi (KT-01 s/d KT-08 — T097)

| Kode | Keadaan | Hasil Aktual | Status |
|---|---|---|---|
| **KT-01** | Deck habis | Menampilkan `#deck-empty-state` beserta saran melonggarkan batas komute / memperluas minat kategori dan tautan ke Profil & Daftar Match | **LULUS** |
| **KT-02** | Pelamar belum punya keterampilan (`pelamar13`) | Komponen keterampilan bernilai `0/25`, skor total tetap keluar, disertai alasan saran melengkapi daftar keterampilan | **LULUS** |
| **KT-03** | Lowongan tanpa syarat keterampilan (`Management Trainee Teknologi`) | Komponen keterampilan mendapat nilai penuh `25/25` | **LULUS** |
| **KT-04** | Pelamar Surabaya × Lowongan WFH Jakarta | Tidak terkena gerbang keras komute dan mendapat nilai komute penuh `12/12` | **LULUS** |
| **KT-05** | Rekruter mengarsipkan lowongan bermatch | Baris `jobs` tidak dihapus (`status = 'archived'`), seluruh match & lamaran tetap utuh | **LULUS** |
| **KT-06** | Pelamar menonaktifkan akun (`pelamar2`) | `users.is_active = 0` dan seluruh lamaran berjalan otomatis diubah ke `dibatalkan` beserta log riwayat dalam 1 transaksi DB | **LULUS** |
| **KT-07** | Dua rekruter pada satu perusahaan (`rekruter1` & `rekruter1b`) | Keduanya dapat mengakses seluruh lowongan dan lamaran milik `PT Nusantara Digital Solusi` | **LULUS** |
| **KT-08** | Skor seri pada deck | `DeckService` mengurutkan skor seri berdasarkan `published_at` terbaru lebih dulu | **LULUS** |

---

## 4. Pengujian Jalur Gagal (T098 — Pasal XI.3)

| Skenario Jalur Gagal | Mekanisme Pengaman | Hasil Aktual | Status |
|---|---|---|---|
| Kata sandi salah saat masuk | `password_verify()` di `AuthController::login()` | Ditolak, kembali ke `/masuk` dengan pesan Bahasa Indonesia | **LULUS** |
| Akun nonaktif (`is_active = 0`) mencoba masuk | Pengecekan `is_active` di `AuthController` & `RoleFilter` | Ditolak dengan pesan akun dinonaktifkan | **LULUS** |
| Akses lintas peran (Pelamar → Admin/Rekruter) | `RoleFilter` sisi server | Dialihkan ke halaman peran sendiri | **LULUS** |
| Akses ID lamaran/lowongan perusahaan lain | Verifikasi kepemilikan `company_id` / `candidate_id` | HTTP 403 Akses Ditolak | **LULUS** |
| `POST` tanpa token CSRF (form & AJAX swipe) | Filter `csrf` global (`Filters.php`) | HTTP 403 Forbidden | **LULUS** |
| Registrasi peran `admin` lewat manipulasi POST | Validasi `in_list[candidate,recruiter]` | Ditolak validasi sisi server | **LULUS** |
| Unggah berkas non-gambar sebagai logo/foto | Validasi `is_image`, `mime_in`, `ext_in`, `max_size` | Ditolak dengan pesan Bahasa Indonesia | **LULUS** |
| Hapus kategori yang masih dipakai lowongan | Cek `JobModel` + FK `ON DELETE RESTRICT` | Ditolak dengan pesan Bahasa Indonesia | **LULUS** |
| Lompatan status lamaran (`baru → diterima`) | Peta transisi `LamaranService` | Ditolak + menyebut tahap sah berikutnya | **LULUS** |
| Swipe ganda pada pasangan yang sama | Indeks unik `uq_swipes_actor_candidate_job` | HTTP 409, jumlah baris tetap 1 | **LULUS** |

---

## 5. Pengujian Unit Mesin Skor (`MatchScoreServiceTest` — T060)

Dijalankan melalui `php vendor\phpunit\phpunit\phpunit --no-coverage tests\unit\MatchScoreServiceTest.php`:
- **Hasil:** `OK (12 tests, 94 assertions)` dalam `34 ms`.
- Mencakup 3 aturan `KomuteEstimator`, jumlah konstanta `BOBOT = 100` (`40 + 60`), skor sempurna (`100`), ketidakcocokan ekstrem (`2`), pembulatan total akhir (`51`), KT-02 (`75`), KT-03 (`100`), KT-04 (`100`), batas komute `1,25×` (`94` vs `88`), toleransi lembur searah (`100`), pasangan campuran realistis (`72`), dan determinisme 20 pemanggilan beruntun.

---

## 6. Audit Mode Offline (T099 — NFR-006 & Pasal VI)

- Pemindaian otomatis pada seluruh file di `app/Views/`, `public/assets/css/`, dan `public/assets/js/` untuk `<script src="http...">`, `<link href="http...">`, `@import http...`, dan `fetch("http...")`:
  - **Jumlah pelanggaran:** `0` (**LULUS**).
- Seluruh aset CSS/JS dimuat lokal dari `public/assets/bootstrap/` (Bootstrap 5.3.3), `public/assets/css/app.css`, dan `public/assets/js/swipe.js`, dengan font sistem lokal dan ikon SVG inline.

---

## 7. Pengukuran Performa Muat Deck (T101 — NFR-001)

Diukur pada data benih penuh (`DatabaseSeeder`) menggunakan 5 permintaan berturut-turut per endpoint terhadap `php spark serve`:

| Endpoint | Rata-rata (ms) | Maksimum (ms) | Batas NFR-001 | Status |
|---|---|---|---|---|
| `GET /pelamar/deck/cards` (`pelamar1`, 8 kartu) | **89,40 ms** | **93,26 ms** | < 2000 ms | **LULUS** |
| `GET /rekruter/deck/1/cards` (`rekruter1`) | **95,01 ms** | **100,99 ms** | < 2000 ms | **LULUS** |

---

## 8. Audit Responsif & Kontras WCAG 2.1 AA (Fase 8 — NFR-002 & NFR-004)

- **Kontras warna WCAG 2.1 AA:** 16/16 kombinasi warna **LULUS** (rentang `5,87:1` hingga `17,85:1`, seluruhnya ≥ `4,5:1`).
- **Target sentuh minimum:** seluruh tombol dan kontrol interaktif ≥ `44 px` (tombol swipe Suka/Lewati ≥ `52 px`).
- **Uji lebar layar Chrome DevTools Protocol:** `390 px`, `768 px`, dan `1440 px` seluruhnya mencatat `scrollWidth <= innerWidth` (`0 px` gulir mendatar).
