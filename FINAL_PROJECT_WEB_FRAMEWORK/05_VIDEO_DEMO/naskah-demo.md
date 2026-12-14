# Naskah Video Demo — JobConnect (T108)

| Kolom | Isi |
|---|---|
| Target Durasi | **7 menit 30 detik – 8 menit 30 detik** (memenuhi rentang wajib **5–10 menit**, Pasal V.1) |
| Format Keluaran | `05_VIDEO_DEMO/Video_Demo.mp4` (1080p, 30 fps, audio narasi jelas) |
| Persiapan Awal | Jalankan `php spark migrate:refresh` → `php spark db:seed DatabaseSeeder` → `php spark serve` |
| Kata Sandi Demo | Seluruh akun `@jobconnect.example` memakai **`Password123!`** |

---

## Pra-Rekaman (Checklist 1 Menit Sebelum Mulai)

- [ ] Tutup tab yang tidak perlu; siapkan 2 jendela/profil peramban (Chrome Normal untuk Pelamar/Admin & Incognito untuk Rekruter) agar demo *mutual match* dua arah cepat tanpa sering keluar-masuk.
- [ ] Pastikan database sudah dalam keadaan segar (`DatabaseSeeder` baru dijalankan).
- [ ] Siapkan DevTools (F12) untuk mendemonstrasikan tab **Network → Offline** dan **Device Toolbar 390px**.

---

## Rincian Segmen & Narasi

### Segmen 1 — Pembukaan & Masalah yang Diselesaikan (`00:00 – 00:45`, 45 detik)
- **Layar:** Halaman beranda `http://localhost:8080/`.
- **Aksi:** Tampilkan landing page JobConnect, gulir singkat ke 3 kartu keunggulan.
- **Narasi:**
  > "Halo, kami dari tim JobConnect, Final Project PBKK. Portal lowongan kerja umumnya hanya mencocokkan CV dengan jabatan, padahal riset menunjukkan penyebab utama *turnover* justru ketidakcocokan budaya dan ritme kerja. JobConnect menyelesaikan hal ini dengan mesin skor transparan **40% kualifikasi + 60% kebiasaan kerja (7 dimensi)** serta mekanisme **swipe dua arah**—lamaran hanya terbentuk ketika pelamar dan HRD sama-sama tertarik. Aplikasi dibangun menggunakan CodeIgniter 4.7.7, MySQL 13 tabel berelasi, Bootstrap 5.3.3, dan font Inter yang 100% lokal tanpa CDN."

---

### Segmen 2 — Demo Peran Admin & Uji Mesin Skor (`00:45 – 01:55`, 70 detik)
- **Layar:** `/masuk` → masuk sebagai `admin@jobconnect.example` / `Password123!`.
- **Aksi:**
  1. Tunjukkan **Dashboard Admin** (`/admin/dashboard`): total 20 pengguna (1 admin, 4 rekruter, 15 pelamar), 3 perusahaan terverifikasi + 1 belum, total match, dan sebaran lowongan per kategori.
  2. Buka **Verifikasi Perusahaan** (`/admin/perusahaan`): tunjukkan `PT Rintisan Baru Sejahtera` berstatus *Belum Terverifikasi* (biarkan dulu untuk demo SP-18 nanti).
  3. Buka **Kategori** (`/admin/kategori`): coba klik **Hapus** pada kategori yang masih dipakai lowongan → tunjukkan sistem menolak dengan pesan Bahasa Indonesia (FR-025).
  4. Buka **Uji Internal Mesin Skor** (`/uji-skor`): klik satu preset kasus tepi (mis. `KT-03` atau pasangan database) → tunjukkan rincian 10 dimensi berbobot total 100 dari `MatchScoreService`.
- **Narasi:**
  > "Di panel Admin, pengelola memantau kesehatan platform, memverifikasi perusahaan agar lowongan palsu tidak masuk deck, serta mengelola kategori dan keterampilan dengan integritas `ON DELETE RESTRICT`. Pada halaman `/uji-skor`, kita bisa memverifikasi mesin skor deterministik tunggal: 40 poin kualifikasi dan 60 poin kebiasaan kerja yang selalu menyertakan alasan per dimensi."

---

### Segmen 3 — Demo Peran Pelamar: Profil Kebiasaan & Deck Swipe (`01:55 – 04:20`, 2 menit 25 detik)
- **Aksi Bagian A (Gerbang Profil Belum Lengkap — SP-03):**
  1. Keluar dari Admin, masuk sebagai `pelamar14@jobconnect.example` / `Password123!`.
  2. Klik menu **Deck** → tunjukkan `ProfilLengkapFilter` otomatis mengarahkan ke `/pelamar/profil` dengan peringatan kuning dan *Progress Bar + Vertical Stepper* kelengkapan profil.
- **Aksi Bagian B (Dashboard & Deck Pelamar Lengkap — SP-04 s/d SP-07):**
  3. Keluar, lalu masuk sebagai `pelamar1@jobconnect.example` / `Password123!`.
  4. Tunjukkan **Dashboard Pelamar** (`/pelamar/dashboard`): greeting hangat, badge *Profil Siap*, 4 kartu statistik berikon pastel, dan daftar lamaran terbaru.
  5. Buka **Profil** (`/pelamar/profil`): tunjukkan *stepper* 100%, biodata, chip keterampilan/minat, dan 7 dimensi kebiasaan kerja.
  6. Klik **Buka Deck Lowongan** (`/pelamar/deck`):
     - Tunjukkan efek tumpukan kartu (*card stack*), header pastel, badge mode kerja, dan urutan skor menurun (SP-05).
     - Klik **"Lihat Rincian Lengkap 10 Dimensi"** → tunjukkan modal rincian skor (Pasal III.2), lalu tutup modal.
     - Peragakan **3 jalur swipe setara**:
       - Seret kartu pertama ke kiri sedikit (tunjukkan stempel **LEWATI** miring & border merah muncul), lalu lepaskan agar kembali; atau tekan tombol panah kiri `←` untuk melewati 1 kartu.
       - Geser kartu berikutnya ke kanan melewati ambang (tunjukkan stempel **SUKA** hijau) atau tekan tombol **Suka** / panah kanan `→` untuk mencatat minat.
- **Narasi:**
  > "Pelamar yang belum melengkapi 7 dimensi kebiasaan otomatis ditahan oleh `ProfilLengkapFilter`. Pada akun `pelamar1`, deck langsung tersusun dari skor tertinggi ke terendah setelah melewati 5 gerbang keras—lowongan WFO lintas kota Jakarta dan perusahaan belum terverifikasi tidak masuk sama sekali. Interaksi swipe mendukung geser Pointer Events, tombol besar 56 piksel, dan tombol panah papan ketik."

---

### Segmen 4 — Demo Peran Rekruter & Perayaan Mutual Match Dua Arah (`04:20 – 05:55`, 95 detik)
- **Layar:** Jendela Incognito → masuk sebagai `rekruter1@jobconnect.example` / `Password123!`.
- **Aksi:**
  1. Tunjukkan **Dashboard Rekruter** (`/rekruter/dashboard`): lowongan tayang, kandidat tersaring, match, dan sebaran lamaran per tahap.
  2. Buka **Lowongan** (`/rekruter/lowongan`): klik **Ubah** pada salah satu lowongan sekilas untuk menunjukkan deklarasi 6 dimensi budaya kerja.
  3. Buka **Deck Kandidat** (`/rekruter/deck`): pilih lowongan yang baru saja di-like oleh `pelamar1` di Segmen 3!
  4. Temukan kartu `pelamar1` (teratas karena skor tinggi), lalu klik **Suka** (atau geser kanan):
     - **Momen Klimaks:** Pop-up **Modal Perayaan "Selamat, Anda Match!"** muncul menampilkan nama kandidat, skor kecocokan beku, dan tombol langsung **"Lihat Detail Lamaran"**!
  5. Klik **"Lihat Detail Lamaran"** → tunjukkan lamaran otomatis berstatus **Baru** dengan *Progress Bar & Vertical Stepper*.
- **Narasi:**
  > "Sekarang di sisi Rekruter (`PT Nusantara Digital Solusi`), HRD menyaring kandidat pada Deck Kandidat dengan mesin skor yang sama. Ketika rekruter juga menyapu kanan pelamar yang tadi menyukai lowongan ini, transaksi anti *race condition* `MatchService` langsung membentuk tepat satu Match dan satu Lamaran, disambut modal perayaan Mutual Match."

---

### Segmen 5 — Siklus Lamaran, Keamanan & Laporan Corong CSV (`05:55 – 07:25`, 90 detik)
- **Aksi:**
  1. Pada halaman Detail Lamaran Rekruter (`/rekruter/lamaran/{id}`):
     - Pindahkan tahap dari `Baru` → `Penyaringan` sambil mengisi catatan rekruter (mis. *"Skor kebiasaan cocok, lanjut review portofolio"*), klik **Simpan** → tunjukkan *Vertical Stepper* bergerak maju dan catatan muncul pada **Riwayat Status Lamaran** (SP-13).
     - Jelaskan pula bahwa lompatan tahap langsung (mis. `Baru → Diterima`) ditolak oleh mesin status `LamaranService` (SP-14).
  2. Buka **Laporan Corong Rekrutmen** (`/rekruter/laporan`):
     - Tunjukkan angka `Tayangan`, `Minat`, `Match`, `Lamaran`, dan `Diterima` per lowongan.
     - Terapkan filter rentang tanggal, lalu klik **Ekspor CSV** dan buka sekilas berkas CSV hasil unduhan (SP-17).
  3. Kembali ke jendela `pelamar1`, muat ulang `/pelamar/lamaran` → tunjukkan lamaran baru tadi sudah muncul dengan status **Penyaringan** dan catatan rekruter terbaca langsung oleh pelamar!
  4. Tunjukkan proteksi akses singkat: saat masih masuk sebagai `pelamar1`, ketik `/admin/dashboard` di address bar → otomatis ditolak dan diarahkan kembali oleh `RoleFilter` (SP-15).
- **Narasi:**
  > "Setiap perpindahan tahap seleksi dicatat atomik bersama riwayat dan catatan rekruter, dan langsung terlihat di halaman pelamar. Rekruter juga mendapatkan laporan corong konversi yang bisa disaring per tanggal dan diekspor ke CSV. Seluruh rute dilindungi `RoleFilter`, CSRF global, dan verifikasi kepemilikan di sisi server."

---

### Segmen 6 — Bukti Mode Offline, Responsif 390px & Penutup (`07:25 – 08:20`, 55 detik)
- **Aksi:**
  1. Buka Chrome DevTools (F12) pada halaman `/pelamar/deck` dan `/pelamar/dashboard`:
     - Aktifkan **Device Toolbar → 390 × 844 px (Mobile)** → gulir ke bawah, tunjukkan 0 gulir mendatar, top navbar pill rapi, dan kartu swipe + tombol aksi tetap nyaman ditekan (SP-19).
     - Buka tab **Network**, tunjukkan seluruh aset CSS, Bootstrap, font `Inter-Variable.woff2`, dan `swipe.js` dimuat dari `localhost:8080` (0 permintaan ke domain luar / CDN).
     - *(Opsional untuk SP-20)* Centang **Offline** di DevTools Network lalu coba klik **Suka** → tunjukkan kartu kembali ke posisi semula dengan pesan kesalahan, tidak hilang diam-diam.
  2. Tutup dengan ringkasan singkat.
- **Narasi:**
  > "Terakhir, seluruh aset aplikasi termasuk Bootstrap 5.3.3 dan font Inter dimuat 100% lokal tanpa koneksi internet, dan tampilan responsif tanpa gulir mendatar pada lebar 390 piksel. Jika jaringan lokal terganggu saat swipe, kartu dikembalikan otomatis disertai pesan error. Demikian demonstrasi JobConnect—terima kasih!"
