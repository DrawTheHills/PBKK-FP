# LAPORAN FINAL PROJECT

## JOBCONNECT: APLIKASI WEB PENCOCOKAN LOWONGAN KERJA BERBASIS KEBIASAAN KERJA DENGAN MEKANISME SWIPE DUA ARAH

**Mata Kuliah:** Pemrograman Berbasis Kerangka Kerja (PBKK)  
**Jenis Proyek:** Final Project *Project Based Learning*  
**Kerangka Kerja:** CodeIgniter 4.7.7 · MySQL/MariaDB · Bootstrap 5.3.3 Lokal

---

### Identitas Penyusun

| No | Nama Lengkap | NRP |
|---|---|---|
| 1 | Malvin Jonathan | 5025241238 |
| 2 | `[Nama Anggota 2]` | `[NRP Anggota 2]` |

**Departemen Teknik Informatika**  
**Desember 2026**

---

## DAFTAR ISI

- [BAB I PENDAHULUAN](#bab-i-pendahuluan)
- [BAB II TINJAUAN PUSTAKA DAN ANALISIS KEBUTUHAN](#bab-ii-tinjauan-pustaka-dan-analisis-kebutuhan)
- [BAB III PERANCANGAN SISTEM](#bab-iii-perancangan-sistem)
- [BAB IV IMPLEMENTASI](#bab-iv-implementasi)
- [BAB V PENGUJIAN](#bab-v-pengujian)
- [BAB VI PENUTUP](#bab-vi-penutup)
- [DAFTAR PUSTAKA](#daftar-pustaka)
- [TABEL KONTRIBUSI ANGGOTA TIM](#tabel-kontribusi-anggota-tim)

---

## BAB I PENDAHULUAN

### 1.1 Latar Belakang Masalah

Portal lowongan kerja arus utama hingga saat ini masih berfokus pada pencocokan antara kandidat dan jabatan berdasarkan atribut administratif di atas kertas, seperti kata kunci keterampilan, jenjang pendidikan, dan lama pengalaman kerja. Padahal, kesesuaian seseorang untuk bertahan dan berkembang di sebuah tempat kerja jauh lebih ditentukan oleh kecocokan ritme, kebiasaan, dan lingkungan kerja antara pekerja dan perusahaan.

Ketidakselarasan tersebut terjadi di tengah tekanan pasar tenaga kerja Indonesia yang nyata. Berdasarkan data Survei Angkatan Kerja Nasional (Sakernas) Badan Pusat Statistik (BPS), jumlah pengangguran tercatat mencapai **7,38 juta orang pada Agustus 2026**, sementara Tingkat Pengangguran Terbuka (TPT) kelompok usia muda **15 hingga 24 tahun meningkat menjadi 17,37 persen pada Mei 2026**, naik dari **16,36 persen pada Februari 2026** [1]. Kementerian Ketenagakerjaan (Barenbang Kemnaker) pada Agustus 2026 turut menegaskan bahwa ketidaksesuaian kompetensi (*skill mismatch*) merupakan salah satu penyebab utama tingginya pengangguran terdidik [2].

Di sisi lain, perusahaan juga menanggung biaya penyaringan dan biaya salah rekrut yang tinggi. Rangkuman riset Talenta menunjukkan bahwa **32,4 persen karyawan menyebut lingkungan kerja yang toksik sebagai alasan terbesar mereka mengundurkan diri (*resign*)**, sedangkan hanya **15,3 persen pemberi kerja yang menyadari hal tersebut sebagai faktor penting**—terdapat jarak persepsi sebesar 17 poin persentase [3]. Riset iHire dalam sumber yang sama juga mencatat bahwa ketiadaan integrasi kerja dan kehidupan (*work-life integration*) merupakan alasan *resign* nomor satu bagi karyawan yang keluar pada tahun pertama [3]. Kondisi ini diperkuat oleh laporan Good News From Indonesia (GNFI) yang mencatat bahwa **70 persen profesional di Indonesia aktif mencari pekerjaan baru pada awal 2025** (jauh melampaui rata-rata global 58 persen), dengan tingkat *turnover* tahunan di sejumlah *startup* teknologi Indonesia mencapai **20 hingga 25 persen**, melampaui angka ideal 10 persen per tahun [4]. Rangkuman riset SHRM dan Gallup juga menegaskan kuatnya hubungan antara kesesuaian budaya kerja dengan retensi jangka panjang karyawan [5].

Pada sisi pelamar, mekanisme lamaran satu arah yang asimetris menyebabkan pelamar mengirim puluhan lamaran tanpa kepastian apakah lamarannya ditinjau. Pada sisi perusahaan, HRD tenggelam dalam tumpukan lamaran yang tidak relevan. Oleh karena itu, diperlukan sebuah sistem web pencocokan lowongan kerja bernama **JobConnect** yang memindahkan pertanyaan kebiasaan dan budaya kerja ke tahap awal, menghitung skor kecocokan secara transparan (40% kualifikasi dan 60% kebiasaan kerja), serta mewajibkan kesepakatan dua arah (*mutual match*) sebelum lamaran terbentuk.

### 1.2 Rumusan Masalah

1. Bagaimana merancang sistem pencocokan lowongan kerja yang memperhitungkan kebiasaan kerja dan budaya lingkungan secara terukur, bukan hanya kualifikasi di atas CV?
2. Bagaimana mengurangi beban penyaringan kandidat oleh HRD tanpa menurunkan kualitas kandidat yang masuk ke antrean seleksi?
3. Bagaimana memberikan kepastian kepada pelamar bahwa minatnya dilihat dan ditanggapi, bukan hilang dalam antrean lamaran satu arah?
4. Bagaimana membangun proses menyatakan minat yang ringan bagi kedua pihak melalui interaksi *swipe* yang aksesibel, responsif, aman, dan tetap berjalan penuh secara lokal tanpa ketergantungan jaringan?

### 1.3 Tujuan Proyek

1. Membangun aplikasi web **JobConnect** menggunakan kerangka kerja **CodeIgniter 4.7.7**, basis data relasional **MySQL/MariaDB** (13 tabel berelasi), dan antarmuka responsif **Bootstrap 5.3.3 lokal** beserta font **Inter lokal**.
2. Mengimplementasikan mesin skor kecocokan deterministik tunggal (`MatchScoreService`) dengan komposisi bobot 40% kualifikasi dan 60% kebiasaan kerja (7 dimensi) lengkap dengan penjelasan alasan per dimensi.
3. Menerapkan mekanisme *deck & swipe* dua arah (*Pointer Events*, tombol, dan papan ketik) dengan gerbang penyaringan keras (*hard gates*) dan pembentukan *mutual match* yang aman terhadap kondisi balapan (*race condition*).
4. Menyediakan manajemen siklus lamaran berurutan beserta riwayat status transaksional, dashboard per peran, dan laporan corong rekrutmen yang dapat disaring menurut tanggal serta diekspor ke format CSV.

### 1.4 Batasan Masalah

Mengacu pada spesifikasi lingkup produk (*PRD* bagian 6.1–6.2), aplikasi JobConnect mencakup autentikasi tiga peran (`Pelamar`, `Rekruter`, `Admin`), CRUD penuh entitas inti, kuesioner kebiasaan 7 dimensi, mesin skor berbobot transparan, *deck swipe* dua arah, pembentukan *mutual match*, siklus lamaran dengan jejak status, dashboard per peran, dan laporan corong ekspor CSV. Fitur di luar lingkup proyek ini adalah pesan langsung (*chat*) antar pengguna, unggah dan *parsing* CV otomatis, pembayaran/langganan, rekomendasi berbasis *machine learning*, aplikasi mobile *native*, notifikasi surel/*push*, serta integrasi API peta eksternal.

---

## BAB II TINJAUAN PUSTAKA DAN ANALISIS KEBUTUHAN

### 2.1 Landasan Teori dan Teknologi

1. **CodeIgniter 4 (Versi 4.7.7):** Kerangka kerja web PHP modern berbasis arsitektur *Model-View-Controller* (MVC) yang mendukung PHP 8.2+, *Query Builder* berparameter untuk mencegah *SQL Injection*, migrasi dan *seeder* basis data, perlindungan *Cross-Site Request Forgery* (CSRF) global, serta sistem *HTTP Filter* untuk otorisasi peran di sisi server [6].
2. **MySQL / MariaDB dan Integritas Relasional:** Sistem manajemen basis data relasional dengan mesin penyimpanan InnoDB yang mendukung transaksi ACID (`transBegin`, `transCommit`, `transRollback`), tipe kolom `JSON` untuk penyimpanan rincian skor beku, kunci asing (*Foreign Key*) dengan aturan `ON DELETE` eksplisit (`CASCADE`, `RESTRICT`, `SET NULL`), dan indeks unik gabungan (*composite unique index*) untuk mencegah duplikasi data pada tingkat basis data.
3. **Bootstrap 5.3.3 Lokal & Web Accessibility (WCAG 2.1 AA):** Seluruh aset antarmuka—termasuk CSS/JS Bootstrap 5.3.3, ikon SVG *inline*, dan font *variable* Inter `.woff2`—disimpan secara lokal di `public/assets/` sehingga aplikasi berjalan 100% *offline* tanpa ketergantungan CDN. Desain mematuhi rasio kontras teks minimal `4,5:1` dan ukuran target sentuh minimal `44×44 px` [7].
4. **Pointer Events (Vanilla JavaScript):** Antarmuka geser kartu pada `public/assets/js/swipe.js` dibangun memakai standar *Pointer Events* (`pointerdown`, `pointermove`, `pointerup`, `pointercancel`) agar perangkat tetikus dan layar sentuh dilayani oleh satu jalur kode, dilengkapi jalur setara berupa tombol aksi dan tombol panah papan ketik (`ArrowLeft`/`ArrowRight`).

### 2.2 Spesifikasi Aktor Sistem

| Aktor | Deskripsi & Tanggung Jawab |
|---|---|
| **Pelamar (`candidate`)** | Lulusan baru atau profesional yang mengisi biodata, keterampilan, kategori minat, dan kuesioner 7 dimensi kebiasaan kerja; menyapu kartu lowongan pada deck; melihat daftar *match*; memantau status & riwayat lamaran; serta membatalkan lamaran sebelum status akhir. |
| **Rekruter / HRD (`recruiter`)** | Perwakilan perusahaan yang mengelola profil & logo perusahaan; melakukan CRUD dan pengarsipan lowongan lengkap dengan 6 dimensi budaya kerja; menyapu deck kandidat per lowongan; menggerakkan tahap seleksi lamaran disertai catatan; serta memantau dashboard dan mengekspor laporan corong CSV. |
| **Admin (`admin`)** | Pengelola platform yang memantau dashboard agregat; mengaktifkan/menonaktifkan akun pengguna; memverifikasi atau mencabut verifikasi perusahaan; mengelola data master kategori lowongan dan keterampilan; serta mengakses halaman uji internal mesin skor (`/uji-skor`). |

### 2.3 Kebutuhan Fungsional (`FR-001` s/d `FR-058`)

#### A. Akun dan Peran (`FR-001` – `FR-008`)
- **FR-001:** Sistem menyediakan pendaftaran untuk peran pelamar dan peran rekruter.
- **FR-002:** Sistem menolak pendaftaran dengan surel yang sudah terdaftar.
- **FR-003:** Sistem menyimpan kata sandi dalam bentuk teracak satu arah (`password_hash`).
- **FR-004:** Sistem menyediakan masuk, keluar, dan sesi yang bertahan sampai pengguna keluar.
- **FR-005:** Sistem mengenali tiga peran: pelamar, rekruter, dan admin.
- **FR-006:** Sistem menolak akses ke halaman bukan milik peran/kepemilikan pengguna di sisi server.
- **FR-007:** Sistem mengarahkan pengguna ke beranda sesuai perannya setelah berhasil masuk.
- **FR-008:** Admin dapat menonaktifkan dan mengaktifkan kembali akun mana pun.

#### B. Profil Pelamar (`FR-009` – `FR-015`)
- **FR-009:** Pelamar dapat mengisi dan mengubah biodata (nama, judul profil, ringkasan diri, foto, kota, kecamatan, pendidikan, lama pengalaman).
- **FR-010:** Pelamar dapat memilih keterampilan dari daftar yang dikelola admin.
- **FR-011:** Pelamar dapat memilih kategori pekerjaan yang diminati.
- **FR-012:** Pelamar mengisi kuesioner kebiasaan kerja yang terdiri atas tujuh dimensi.
- **FR-013:** Tujuh dimensi mencakup jam produktif, mode kerja, gaya kerja, tempo lingkungan, toleransi lembur, gaya komunikasi, dan batas komute.
- **FR-014:** Sistem menahan akses ke deck sampai biodata dan kuesioner kebiasaan lengkap (`is_complete = 1`).
- **FR-015:** Pelamar dapat mengubah jawaban kuesioner kapan saja dan langsung memengaruhi skor deck berikutnya.

#### C. Perusahaan dan Lowongan (`FR-016` – `FR-025`)
- **FR-016:** Rekruter dapat membuat dan mengubah satu profil perusahaan (nama, industri, ukuran, kota, kecamatan, logo, deskripsi).
- **FR-017:** Admin dapat memverifikasi dan mencabut verifikasi perusahaan.
- **FR-018:** Rekruter dapat membuat, membaca, mengubah, dan mengarsipkan lowongan.
- **FR-019:** Setiap lowongan memuat judul, deskripsi, kategori, lokasi, rentang imbalan, pendidikan minimum, pengalaman minimum, dan status tayang.
- **FR-020:** Setiap lowongan mendeklarasikan budaya kerja yang sepadan dengan kuesioner kebiasaan pelamar.
- **FR-021:** Setiap lowongan dapat menautkan keterampilan yang disyaratkan.
- **FR-022:** Lowongan milik perusahaan yang belum terverifikasi tidak boleh masuk deck pelamar.
- **FR-023:** Lowongan yang diarsipkan tidak masuk deck, tetapi *match* dan lamarannya tetap utuh.
- **FR-024:** Admin dapat mengelola kategori lowongan dan daftar keterampilan secara penuh (CRUD).
- **FR-025:** Kategori yang sedang dipakai lowongan tidak boleh dihapus.

#### D. Mesin Skor Kecocokan (`FR-026` – `FR-033`)
- **FR-026:** Sistem menghitung skor kecocokan bilangan bulat `0` sampai `100` untuk setiap pasangan pelamar dan lowongan.
- **FR-027:** Skor terdiri atas komponen kualifikasi berbobot `40` dan komponen kebiasaan berbobot `60`.
- **FR-028:** Komponen kualifikasi terdiri atas keterampilan, pengalaman, dan pendidikan.
- **FR-029:** Komponen kebiasaan terdiri atas 7 dimensi kebiasaan kerja dengan bobot berbeda-beda.
- **FR-030:** Sistem menghasilkan rincian per dimensi berisi nilai diperoleh, nilai maksimum, dan kalimat alasan berbahasa manusia.
- **FR-031:** Perhitungan bersifat deterministik tanpa unsur acak.
- **FR-032:** Perubahan bobot cukup dilakukan di satu tempat (konstanta kelas tunggal).
- **FR-033:** Sistem menerapkan gerbang keras untuk mengeluarkan lowongan tidak tayang, perusahaan belum terverifikasi, pasangan sudah disapu, dan estimasi komute WFO yang melampaui batas.

#### E. Deck dan Swipe (`FR-034` – `FR-042`)
- **FR-034:** Pelamar melihat deck kartu lowongan terurut dari skor tertinggi.
- **FR-035:** Rekruter melihat deck kartu kandidat per lowongan terurut dari skor tertinggi dengan mesin skor yang sama.
- **FR-036:** Setiap kartu menampilkan identitas, skor, dan rincian alasan.
- **FR-037:** Pengguna dapat menyatakan minat atau melewati melalui geser, tombol, dan tombol panah papan ketik.
- **FR-038:** Setiap keputusan swipe tersimpan beserta arah, pelaku, sasaran, cuplikan skor, dan waktu.
- **FR-039:** Satu pasangan hanya boleh memiliki satu catatan swipe per arah pelaku, dijaga indeks unik basis data.
- **FR-040:** Kartu yang sudah disapu tidak muncul lagi.
- **FR-041:** Kegagalan penyimpanan swipe mengembalikan kartu ke posisi semula dan menampilkan pesan kesalahan.
- **FR-042:** Deck kosong menampilkan keadaan kosong beserta saran langkah berikutnya.

#### F. Match dan Lamaran (`FR-043` – `FR-052`)
- **FR-043:** Sistem membentuk *match* ketika pelamar dan rekruter sama-sama menyapu kanan atas pasangan yang sama.
- **FR-044:** Pembentukan *match* menghasilkan tepat satu *match* dan tepat satu lamaran, aman terhadap permintaan bersamaan.
- **FR-045:** *Match* membekukan skor dan rincian kecocokan saat terbentuk.
- **FR-046:** Kedua pihak dapat melihat daftar *match* miliknya.
- **FR-047:** Lamaran memiliki status berurutan: `baru`, `penyaringan`, `wawancara`, `penawaran`, `diterima`, `ditolak` (dan `dibatalkan`).
- **FR-048:** Perpindahan status mengikuti urutan sah dan menolak lompatan tahap.
- **FR-049:** Setiap perpindahan status tercatat pada riwayat berisi status lama, status baru, pelaku, catatan, dan waktu.
- **FR-050:** Rekruter dapat menambahkan catatan pada setiap perpindahan status.
- **FR-051:** Pelamar dapat melihat status lamarannya beserta seluruh riwayatnya.
- **FR-052:** Pelamar dapat membatalkan lamarannya sendiri selama belum berstatus akhir.

#### G. Dashboard dan Laporan (`FR-053` – `FR-058`)
- **FR-053:** Dashboard pelamar menampilkan jumlah swipe, match, lamaran berjalan, dan rata-rata skor match.
- **FR-054:** Dashboard rekruter menampilkan jumlah lowongan tayang, kandidat tersaring, match, dan sebaran lamaran per tahap.
- **FR-055:** Dashboard admin menampilkan jumlah pengguna per peran, perusahaan terverifikasi, lowongan per kategori, dan jumlah match.
- **FR-056:** Sistem menyediakan laporan corong per lowongan: tayangan (`view_count`), minat, match, lamaran, dan diterima.
- **FR-057:** Laporan dapat disaring menurut rentang tanggal.
- **FR-058:** Laporan dapat diekspor sebagai berkas pemisah koma (CSV).

### 2.4 Kebutuhan Nonfungsional (`NFR-001` s/d `NFR-010`)

| Kode | Spesifikasi Kebutuhan Nonfungsional |
|---|---|
| **NFR-001** | Waktu muat deck untuk data benih berada di bawah `2000 ms` pada mesin pengembang. |
| **NFR-002** | Antarmuka responsif tanpa gulir mendatar pada lebar layar `390 px`, `768 px`, dan `1440 px`. |
| **NFR-003** | Seluruh aksi swipe memiliki jalur masukan setara: geser, tombol, dan papan ketik. |
| **NFR-004** | Kontras teks memenuhi rasio minimal `4,5:1` (WCAG 2.1 AA) dan target sentuh minimal `44×44 px`. |
| **NFR-005** | Seluruh masukan divalidasi di sisi server dengan pesan berbahasa Indonesia. |
| **NFR-006** | Aplikasi berjalan penuh tanpa koneksi internet (100% aset lokal, tanpa CDN/API luar). |
| **NFR-007** | Seluruh permintaan pengubah data terlindung filter CSRF global (termasuk AJAX swipe). |
| **NFR-008** | Operasi lintas tabel dibungkus transaksi basis data atomik. |
| **NFR-009** | Aplikasi dapat dipasang dari nol mengikuti berkas `README.md` tanpa pengetahuan tersembunyi. |
| **NFR-010** | Data benih (`DatabaseSeeder`) langsung menghasilkan keadaan siap didemokan. |

---

## BAB III PERANCANGAN SISTEM

### 3.1 Arsitektur MVC + Service Layer

JobConnect memisahkan tanggung jawab menjadi empat lapisan bersih di atas CodeIgniter 4:

1. **HTTP Filter Layer (`app/Filters/`):** `CSRF` global, `RoleFilter` (memverifikasi sesi, status aktif `is_active = 1`, dan otorisasi peran), serta `ProfilLengkapFilter` (menahan akses deck pelamar apabila `is_complete = 0`).
2. **Controller Layer (`app/Controllers/`):** Dikelompokkan berdasarkan peran (`Pelamar/`, `Rekruter/`, `Admin/`, plus `AuthController`, `Home`, `MediaController`, `UjiSkorController`). Controller hanya memvalidasi input, memverifikasi kepemilikan data, memanggil layanan/model, dan mengembalikan view atau respons JSON.
3. **Service Layer (`app/Services/`):** Menampung seluruh aturan bisnis inti:
   - `MatchScoreService` — satu-satunya pemilik konstanta bobot dan rumus skor 10 dimensi.
   - `KomuteEstimator` — estimasi waktu tempuh lokal tanpa API peta.
   - `DeckService` — 5 gerbang keras dan pengurutan deck dua arah.
   - `MatchService` — pencatatan swipe & pembentukan *mutual match* transaksional anti *race condition*.
   - `LamaranService` — mesin status lamaran berurutan & penulisan log atomik.
   - `LaporanService` — agregasi laporan corong rekrutmen & penyaringan rentang tanggal.
4. **Model & View Layer (`app/Models/`, `app/Views/`):** 13 model (satu per tabel) dengan `allowedFields` eksplisit, serta view modular berbasis tata letak induk `layouts/app.php` dan komponen *reusable* (`swipe_deck`, `score_breakdown`, `application_stepper`, `status_timeline`).

### 3.2 Diagram Alur dan Use Case

Diagram sistem lengkap tersedia pada berkas dokumentasi terpisah:
- **Use Case Diagram (3 Aktor):** Lihat `03_DOKUMENTASI/UseCase.png` (sumber: `03_DOKUMENTASI/UseCase.mmd`).
- **Activity Diagram (Alur Profil → Swipe Dua Arah → Mutual Match → Siklus Lamaran):** Lihat `03_DOKUMENTASI/ActivityDiagram.png` (sumber: `03_DOKUMENTASI/ActivityDiagram.mmd`).

### 3.3 Perancangan Basis Data (13 Tabel & 19 Kunci Asing)

Skema basis data `jobconnect_db` terdiri atas **10 tabel entitas** dan **3 tabel pivot** (total **13 tabel aplikasi** ditambah tabel internal `migrations`), dilengkapi **19 relasi kunci asing** (`2026-12-13-000014_AddForeignKeys.php`). Diagram ERD lengkap tersedia di `02_DATABASE/ERD.png` (sumber: `02_DATABASE/ERD.mmd`).

| No | Nama Tabel | Jenis | Kunci Utama & Indeks Unik Kunci | Relasi Kunci Asing (`ON DELETE`) |
|---|---|---|---|---|
| 1 | `users` | Entitas | `PK(id)`, `UQ(email)` | `company_id → companies.id` (`SET NULL`) |
| 2 | `companies` | Entitas | `PK(id)`, `UQ(slug)` | — |
| 3 | `candidate_profiles` | Entitas | `PK(id)`, `UQ(user_id)` | `user_id → users.id` (`CASCADE`) |
| 4 | `job_categories` | Entitas | `PK(id)`, `UQ(name)`, `UQ(slug)` | — |
| 5 | `skills` | Entitas | `PK(id)`, `UQ(name)`, `UQ(slug)` | — |
| 6 | `jobs` | Entitas | `PK(id)`, `UQ(slug)` | `company_id → companies.id` (`CASCADE`), `category_id → job_categories.id` (`RESTRICT`) |
| 7 | `candidate_skills` | Pivot | `PK(id)`, `UQ(candidate_id, skill_id)` | `candidate_id`, `skill_id` (`CASCADE`) |
| 8 | `job_skills` | Pivot | `PK(id)`, `UQ(job_id, skill_id)` | `job_id`, `skill_id` (`CASCADE`) |
| 9 | `candidate_interests` | Pivot | `PK(id)`, `UQ(candidate_id, category_id)` | `candidate_id`, `category_id` (`CASCADE`) |
| 10 | `swipes` | Entitas | `PK(id)`, `UQ(actor_role, candidate_id, job_id)` | `candidate_id`, `job_id` (`CASCADE`) |
| 11 | `matches` | Entitas | `PK(id)`, `UQ(candidate_id, job_id)` | `candidate_id`, `job_id` (`CASCADE`) |
| 12 | `applications` | Entitas | `PK(id)`, `UQ(match_id)` | `match_id`, `candidate_id`, `job_id` (`CASCADE`) |
| 13 | `application_status_logs` | Entitas | `PK(id)` | `application_id → applications.id` (`CASCADE`), `changed_by → users.id` (`SET NULL`) |

### 3.4 Perancangan Mesin Skor Kecocokan (`MatchScoreService`)

Skor total $S \in [0, 100]$ dihitung secara deterministik dari 10 dimensi berbobot tetap ($\sum w_i = 100$), dengan pembulatan tunggal `(int) round()` pada skor total akhir agar rincian per dimensi konsisten dengan skor yang tampil:

$$S = \operatorname{round}\!\left(\sum_{i=1}^{10} w_i \cdot f_i\right), \quad f_i \in [0, 1]$$

| Kelompok | Dimensi | Bobot ($w_i$) | Aturan Faktor ($f_i$) |
|---|---|---:|---|
| **Kualifikasi (40)** | Keterampilan | 25 | $\frac{|\text{skill cocok}|}{|\text{skill syarat}|}$; jika lowongan tanpa syarat keterampilan, $f = 1{,}0$ (KT-03) |
| **Kualifikasi (40)** | Pengalaman | 10 | Memenuhi/lebih: `1,0`; kurang 1 tahun: `0,6`; lainnya: `0,0` |
| **Kualifikasi (40)** | Pendidikan | 5 | Memenuhi/lebih: `1,0`; 1 tingkat di bawah: `0,5`; lainnya: `0,0` |
| **Kebiasaan (60)** | Mode kerja | 14 | Sama persis: `1,0`; salah satu `hybrid`: `0,6`; `wfo` vs `wfh`: `0,0` |
| **Kebiasaan (60)** | Batas komute | 12 | Lowongan `wfh` atau estimasi $\le$ batas: `1,0`; $\le 1{,}25 \times$ batas: `0,5`; lainnya: `0,0` |
| **Kebiasaan (60)** | Jam produktif | 10 | Sama persis: `1,0`; salah satu `fleksibel`: `0,8`; lainnya: `0,2` |
| **Kebiasaan (60)** | Tempo lingkungan | 9 | Jarak ordinal 0: `1,0`; jarak 1: `0,5`; jarak 2: `0,0` |
| **Kebiasaan (60)** | Toleransi lembur | 8 | Toleransi $\ge$ harapan: `1,0`; selisih 1 tingkat: `0,5`; selisih 2: `0,0` |
| **Kebiasaan (60)** | Gaya kerja | 4 | Jarak ordinal 0: `1,0`; jarak 1: `0,5`; jarak 2: `0,0` |
| **Kebiasaan (60)** | Gaya komunikasi | 3 | Jarak ordinal 0: `1,0`; jarak 1: `0,5`; jarak 2: `0,0` |
| **Total** | **10 Dimensi** | **100** | **40% Kualifikasi + 60% Kebiasaan Kerja** |

Estimasi waktu tempuh lokal (`KomuteEstimator`) memakai tiga aturan tetap tanpa panggilan API eksternal: kota & kecamatan sama = **20 menit**, kota sama & kecamatan berbeda = **45 menit**, kota berbeda = **120 menit**.

Sebelum perhitungan skor dijalankan, `DeckService` menerapkan **lima gerbang keras**: (1) `jobs.status = 'published'`, (2) `companies.verified_at IS NOT NULL`, (3) pasangan belum pernah disapu oleh pelaku tersebut, (4) untuk lowongan `wfo`, estimasi komute tidak melebihi $1{,}5 \times \text{max\_commute\_minutes}$, dan (5) bila pelamar memilih kategori minat, hanya kategori tersebut yang lolos.

### 3.5 Perancangan UI/UX dan Responsivitas

Antarmuka JobConnect dibangun menggunakan **Bootstrap 5.3.3 lokal** dan **font variable Inter lokal** (`public/assets/fonts/Inter-Variable.woff2`) dengan palet warna ramah dan kontras tinggi: latar `#F8FAFC`, kartu putih bersudut bulat `20px`, aksen *Vibrant Indigo* (`#4F46E5`), *Emerald* (`#10B981`/`#047857`) untuk Suka/Match, *Coral Rose* (`#F43F5E`/`#BE123C`) untuk Lewati, serta *Warm Amber* (`#F59E0B`/`#92400E`) untuk sorotan skor. Halaman Deck dilengkapi efek tumpukan kartu (*card stack*), header pastel, stempel overlay `SUKA`/`LEWATI` dinamis, tombol aksi besar (`56 px`), modal rincian 10 dimensi, dan modal perayaan *Mutual Match*.

---

## BAB IV IMPLEMENTASI

### 4.1 Struktur Direktori Aplikasi

```text
01_SOURCE_CODE/
├── app/
│   ├── Config/         (Routes.php, Filters.php, Database.php)
│   ├── Controllers/    (AuthController, Home, MediaController, UjiSkorController, Pelamar/, Rekruter/, Admin/)
│   ├── Database/
│   │   ├── Migrations/ (14 berkas migrasi: 13 tabel + 1 berkas 19 kunci asing)
│   │   └── Seeds/      (DatabaseSeeder + 8 seeder terurut)
│   ├── Filters/        (RoleFilter.php, ProfilLengkapFilter.php)
│   ├── Helpers/        (jobconnect_helper.php)
│   ├── Models/         (13 kelas Model, satu per tabel)
│   ├── Services/       (MatchScoreService, KomuteEstimator, DeckService, MatchService, LamaranService, LaporanService)
│   └── Views/          (layouts/, components/, auth/, pelamar/, rekruter/, admin/, uji_skor/, errors/)
├── public/assets/
│   ├── bootstrap/      (Bootstrap 5.3.3 lokal, tanpa CDN)
│   ├── fonts/          (Inter-Variable.woff2 lokal)
│   ├── css/app.css     (Sistem desain, tipografi Inter, responsif)
│   └── js/swipe.js     (Mesin swipe Vanilla JS Pointer Events + Modal Match)
└── tests/unit/         (MatchScoreServiceTest.php)
```

### 4.2 Cuplikan Implementasi Kunci

#### 1. Konstanta Bobot Tunggal & Estimator Komute Offline
File `app/Services/MatchScoreService.php` menyimpan seluruh bobot pada satu konstanta kelas sehingga perubahan bobot tidak menyentuh berkas lain (Pasal III):

```php
public const BOBOT = [
    'keterampilan'  => 25,
    'pengalaman'    => 10,
    'pendidikan'    => 5,
    'mode_kerja'    => 14,
    'komute'        => 12,
    'jam_produktif' => 10,
    'tempo'         => 9,
    'lembur'        => 8,
    'gaya_kerja'    => 4,
    'komunikasi'    => 3,
];
```

#### 2. Lima Gerbang Keras pada Penyusunan Deck (`app/Services/DeckService.php`)
```php
$builder = (new JobModel())
    ->select('jobs.*, companies.name AS company_name, job_categories.name AS category_name')
    ->join('companies', 'companies.id = jobs.company_id')
    ->join('job_categories', 'job_categories.id = jobs.category_id')
    ->where('jobs.status', 'published')                  // Gerbang 1
    ->where('companies.verified_at IS NOT NULL', null, false); // Gerbang 2

if (! empty($excludedIds)) {
    $builder->whereNotIn('jobs.id', $excludedIds);     // Gerbang 3 (sudah disapu)
}
if (! empty($candInterestIds)) {
    $builder->whereIn('jobs.category_id', $candInterestIds);   // Gerbang 5 (minat)
}
// Gerbang 4: WFO dengan estimasi komute > 1.5 * max_commute_minutes dikeluarkan sebelum skor dihitung
if ($job['work_mode'] === 'wfo' && ($maxCommute <= 0 || $estimated > ($maxCommute * 1.5))) {
    continue;
}
```

#### 3. Transaksi Pembentukan Match Anti *Race Condition* (`app/Services/MatchService.php`)
Basis data dijadikan wasit atomik melalui `INSERT IGNORE` pada indeks unik gabungan `(candidate_id, job_id)` sehingga dua permintaan swipe bersamaan tidak pernah menghasilkan *match* atau lamaran kembar:

```php
$db->transBegin();
// 1. INSERT swipes (indeks unik menolak swipe ganda dengan error 1062 -> HTTP 409)
// 2. Cek swipe kanan dari peran lawan
// 3. INSERT IGNORE ke matches (indeks unik candidate_id + job_id)
$db->query(
    'INSERT IGNORE INTO `matches` (`candidate_id`, `job_id`, `match_score`, `score_breakdown`, `matched_at`) VALUES (?, ?, ?, ?, ?)',
    [$candidateId, $jobId, $scoreValue, $breakdownJson, $now]
);
if ($db->affectedRows() !== 1) {
    // Pihak lawan sudah membentuk match lebih dulu; commit tanpa membuat lamaran duplikat
    $db->transCommit();
    return ['ok' => true, 'matched' => true, ...];
}
// 4. Buat tepat 1 baris applications (status='baru') + 1 baris log awal dalam transaksi yang sama
$db->transCommit();
```

#### 4. Mesin Status Lamaran Berurutan (`app/Services/LamaranService.php`)
```php
public const RECRUITER_TRANSITIONS = [
    'baru'        => ['penyaringan', 'ditolak'],
    'penyaringan' => ['wawancara', 'ditolak'],
    'wawancara'   => ['penawaran', 'ditolak'],
    'penawaran'   => ['diterima', 'ditolak'],
    'diterima'    => [],
    'ditolak'     => [],
    'dibatalkan'  => [],
];
```
Setiap perpindahan yang melanggar peta transisi ditolak dengan pesan Bahasa Indonesia yang menyebut tahap sah berikutnya. Perpindahan yang sah memperbarui `applications.status` sekaligus menyisipkan baris ke `application_status_logs` di dalam satu transaksi basis data.

#### 5. Filter Keamanan Sisi Server (`app/Config/Filters.php` & `app/Filters/`)
- Filter `csrf` diaktifkan global pada `$globals['before']` di `app/Config/Filters.php`, dengan token dikirim pula melalui header `X-CSRF-TOKEN` pada permintaan `fetch` AJAX di `swipe.js` dan diperbarui otomatis dari respons JSON server.
- `RoleFilter` memeriksa sesi aktif, menyinkronkan status `is_active` dari tabel `users`, serta menolak akses lintas peran di sisi server.
- `ProfilLengkapFilter` menahan akses pelamar ke `/pelamar/deck` dan `/pelamar/deck/*` selama `candidate_profiles.is_complete !== 1`.

---

## BAB V PENGUJIAN

### 5.1 Lingkungan dan Data Benih Pengujian

Pengujian dilaksanakan pada lingkungan **PHP 8.2.12**, **MariaDB 10.4.32 (XAMPP)**, **Windows 11**, dan **Google Chrome (DevTools Protocol)** menggunakan data benih penuh `php spark migrate:refresh` dan `php spark db:seed DatabaseSeeder`:

| Entitas / Metrik Data Benih | Jumlah / Nilai | Target Referensi | Status |
|---|---:|---|---|
| Kategori lowongan & Keterampilan | 8 kategori & 40 keterampilan | 8 & 40 (`plan.md` 8) | **LULUS** |
| Perusahaan | 4 (3 terverifikasi, 1 belum) | Min. 3 + 1 belum (SP-18) | **LULUS** |
| Pengguna | 20 (1 admin, 4 rekruter, 15 pelamar) | 1 + 4 + 15 (`plan.md` 8) | **LULUS** |
| Lowongan | 15 (12 tayang, 2 draf, 1 arsip) | 12 + 2 + 1 (`plan.md` 8) | **LULUS** |
| Swipe, Match & Lamaran | 26 swipe, 8 match, 8 lamaran (2 `diterima`), 26 log | Min. 6 match & 1 `diterima` | **LULUS** |
| Rasio match dari swipe kanan pelamar | **57,1%** (8 dari 14) | Minimal 20% (`PRD.md` 7.1) | **LULUS** |
| Rata-rata skor kecocokan match | **98,6 / 100** (min 89, maks 100) | Minimal 70 / 100 (`PRD.md` 7.1) | **LULUS** |

### 5.2 Pengujian Unit Mesin Skor (`MatchScoreServiceTest`)

Eksekusi PHPUnit (`php vendor/phpunit/phpunit/phpunit --no-coverage tests/unit/MatchScoreServiceTest.php`) menghasilkan **`OK (12 tests, 94 assertions)` dalam `34 ms`**, memverifikasi jumlah bobot `= 100`, tiga aturan `KomuteEstimator`, kasus sempurna (`100`), ketidakcocokan ekstrem (`2`), pembulatan total, kasus tepi `KT-02`/`KT-03`/`KT-04`, dan determinisme pada 20 pemanggilan beruntun.

### 5.3 Pengukuran Performa Deck (`NFR-001`) & Audit Mode Offline (`NFR-006`)

| Pengujian Nonfungsional | Metode & Metrik | Hasil Aktual | Batas Syarat | Status |
|---|---|---|---|---|
| Performa `GET /pelamar/deck/cards` | 5 kali uji berturut-turut (`pelamar1`, 8 kartu) | Rata-rata **89,40 ms** (maks **93,26 ms**) | < 2000 ms | **LULUS** |
| Performa `GET /rekruter/deck/1/cards` | 5 kali uji berturut-turut (`rekruter1`) | Rata-rata **95,01 ms** (maks **100,99 ms**) | < 2000 ms | **LULUS** |
| Audit Mode Offline (`NFR-006`) | Pemindaian URL eksternal pada Views, CSS, JS | **0 pelanggaran CDN** (Bootstrap & Inter 100% lokal) | 0 CDN | **LULUS** |
| Audit Responsif (`NFR-002`) | Chrome DevTools pada `390 px`, `768 px`, `1440 px` | `0 px` gulir mendatar (`scrollWidth <= innerWidth`) | 0 px overflow | **LULUS** |
| Audit Kontras & Target Sentuh (`NFR-004`) | Perhitungan rasio WCAG 2.1 AA & tinggi tombol | 16/16 pasangan warna ≥ `4,55:1`; tombol ≥ `44 px` (swipe `56 px`) | ≥ 4,5:1 & ≥ 44 px | **LULUS** |

### 5.4 Rekap Hasil Pengujian 20 Skenario Penerimaan (`SP-01` s/d `SP-20`)

| ID | Skenario Uji | Hasil Aktual | Status | Lokasi Tangkapan Layar |
|---|---|---|---|---|
| **SP-01** | Pendaftaran pelamar baru (`POST /daftar`) | Akun & profil terbentuk (`password_hash`), diarahkan ke `/pelamar/profil` | **LULUS** | `03_DOKUMENTASI/Screenshot/SP-01.png` |
| **SP-02** | Surel ganda ditolak | Ditolak dengan pesan `"Surel tersebut sudah terpakai"`, jumlah akun tetap | **LULUS** | `03_DOKUMENTASI/Screenshot/SP-02.png` |
| **SP-03** | Deck terkunci tanpa profil kebiasaan (`pelamar14`) | `ProfilLengkapFilter` mengarahkan ke `/pelamar/profil` dengan peringatan | **LULUS** | `03_DOKUMENTASI/Screenshot/SP-03.png` |
| **SP-04** | Kartu membawa skor & alasan (`pelamar1`) | 8 kartu tampil (`47..100`), tiap kartu punya 3 alasan utama & modal 10 dimensi | **LULUS** | `03_DOKUMENTASI/Screenshot/SP-04.png` |
| **SP-05** | Urutan deck menurun | Urutan skor monoton turun: `100, 75, 62, 57, 57, 51, 49, 47` | **LULUS** | `03_DOKUMENTASI/Screenshot/SP-05.png` |
| **SP-06** | Gerbang keras menyaring deck | Lowongan WFO Jakarta & draf/belum terverifikasi tidak muncul sama sekali | **LULUS** | `03_DOKUMENTASI/Screenshot/SP-06.png` |
| **SP-07** | Swipe kanan tercatat | HTTP 200, tersimpan di `swipes` + `score_snapshot`, kartu hilang permanen | **LULUS** | `03_DOKUMENTASI/Screenshot/SP-07.png` |
| **SP-08** | Swipe tidak bisa ganda | HTTP 409 ditolak indeks unik DB, jumlah baris `swipes` tetap 1 | **LULUS** | `03_DOKUMENTASI/Screenshot/SP-08.png` |
| **SP-09** | Match terbentuk dua arah | `matched=true`, 1 baris `matches` + 1 `applications` (`baru`) + log awal + Modal Match | **LULUS** | `03_DOKUMENTASI/Screenshot/SP-09.png` |
| **SP-10** | Satu arah belum cukup | 0 baris match sebelum kedua pihak sama-sama menyapu kanan | **LULUS** | `03_DOKUMENTASI/Screenshot/SP-10.png` |
| **SP-11** | Match tidak kembar (anti balapan) | Simulasi `INSERT IGNORE` ganda menghasilkan `affected_rows = 0`, 0 duplikat | **LULUS** | `03_DOKUMENTASI/Screenshot/SP-11.png` |
| **SP-12** | Lowongan diarsipkan menghentikan deck | Hilang dari deck pelamar lain, sementara match & lamaran lama tetap utuh | **LULUS** | `03_DOKUMENTASI/Screenshot/SP-12.png` |
| **SP-13** | Status lamaran bergerak maju | `baru → penyaringan` tersimpan beserta catatan log dalam 1 transaksi DB | **LULUS** | `03_DOKUMENTASI/Screenshot/SP-13.png` |
| **SP-14** | Lompatan status ditolak (`baru → diterima`) | Ditolak dengan pesan menyebut tahap sah (`"Penyaringan"` atau `"Ditolak"`) | **LULUS** | `03_DOKUMENTASI/Screenshot/SP-14.png` |
| **SP-15** | Akses lintas peran ditolak | `pelamar1` membuka `/admin/dashboard` & `/rekruter/laporan` dialihkan oleh `RoleFilter` | **LULUS** | `03_DOKUMENTASI/Screenshot/SP-15.png` |
| **SP-16** | Data milik perusahaan lain tidak terbaca | `rekruter2` membuka lamaran `rekruter1` mendapat HTTP 403 (`errors/forbidden`) | **LULUS** | `03_DOKUMENTASI/Screenshot/SP-16.png` |
| **SP-17** | Laporan corong & ekspor CSV | Angka 100% cocok kueri SQL manual; ekspor CSV sah (`Content-Type: text/csv`) | **LULUS** | `03_DOKUMENTASI/Screenshot/SP-17.png` |
| **SP-18** | Perusahaan belum terverifikasi (`rekruter4`) | Lowongan dipaksa tersimpan sebagai `draft` & tidak masuk deck pelamar | **LULUS** | `03_DOKUMENTASI/Screenshot/SP-18.png` |
| **SP-19** | Antarmuka responsif `390 px` | `innerWidth = 390`, `scrollWidth = 390`, target sentuh ≥ `44 px` | **LULUS** | `03_DOKUMENTASI/Screenshot/SP-19.png` |
| **SP-20** | Kegagalan jaringan tidak menelan aksi | Blok `catch` `kirimSwipe()` memanggil `resetCardPosition(true)` + tampil pesan error | **LULUS** | `03_DOKUMENTASI/Screenshot/SP-20.png` |

### 5.5 Rekap Hasil Pengujian 8 Kasus Tepi (`KT-01` s/d `KT-08`) & Jalur Gagal

| Kode | Skenario Kasus Tepi | Hasil Aktual | Status |
|---|---|---|---|
| **KT-01** | Deck habis | Tampil `#deck-empty-state` dengan saran pelonggaran komute/minat & tautan aksi | **LULUS** |
| **KT-02** | Pelamar tanpa keterampilan (`pelamar13`) | Komponen keterampilan `0/25`, skor tetap keluar disertai saran melengkapi | **LULUS** |
| **KT-03** | Lowongan tanpa syarat keterampilan | Komponen keterampilan bernilai penuh `25/25` | **LULUS** |
| **KT-04** | Pelamar Surabaya × Lowongan WFH Jakarta | Lolos gerbang komute dan mendapat nilai komute penuh `12/12` | **LULUS** |
| **KT-05** | Pengarsipan lowongan bermatch | Status berubah `archived` (tidak dihapus permanen), lamaran tetap utuh | **LULUS** |
| **KT-06** | Pelamar menonaktifkan akun (`pelamar2`) | `is_active = 0` dan seluruh lamaran aktif otomatis diubah `dibatalkan` + log | **LULUS** |
| **KT-07** | Dua rekruter pada satu perusahaan | Keduanya dapat mengelola seluruh lowongan & lamaran perusahaan terkait | **LULUS** |
| **KT-08** | Skor seri pada deck | Diurutkan berdasarkan `published_at` terbaru lebih dulu | **LULUS** |

Seluruh **10 skenario jalur gagal** (kata sandi salah, akun nonaktif, akses lintas peran, akses ID perusahaan lain, `POST` tanpa CSRF, manipulasi peran `admin` saat daftar, unggah berkas non-gambar, hapus kategori terpakai, lompatan status, dan swipe ganda) seluruhnya dinyatakan **LULUS**.

---

## BAB VI PENUTUP

### 6.1 Kesimpulan

1. Aplikasi web **JobConnect** berhasil dibangun di atas **CodeIgniter 4.7.7**, **MySQL/MariaDB** (13 tabel berelasi dan 19 kunci asing), **Bootstrap 5.3.3 lokal**, dan **font Inter lokal**, memenuhi seluruh 58 kebutuhan fungsional (`FR-001` s/d `FR-058`) serta 10 kebutuhan nonfungsional (`NFR-001` s/d `NFR-010`).
2. Mesin skor deterministik `MatchScoreService` (40% kualifikasi + 60% kebiasaan kerja) bersama 5 gerbang keras `DeckService` berhasil menyajikan rekomendasi lowongan dan kandidat yang transparan dengan waktu muat di bawah `105 ms` (jauh di bawah target `2000 ms`).
3. Mekanisme *swipe* dua arah dengan tiga jalur masukan setara dan transaksi `INSERT IGNORE` pada `MatchService` menjamin keutuhan data terhadap kondisi balapan, sedangkan `LamaranService` menegakkan tahapan seleksi berurutan beserta rekam jejak riwayat atomik.
4. Pengujian menyeluruh menunjukkan hasil **LULUS 100%** pada 12 unit test PHPUnit, 20 skenario penerimaan (`SP-01`–`SP-20`), 8 kasus tepi (`KT-01`–`KT-08`), 10 jalur gagal, audit 0 CDN eksternal, responsivitas `390/768/1440 px`, serta kontras WCAG 2.1 AA.

### 6.2 Saran Pengembangan Lanjutan

Mengacu pada catatan pelacakan kompleksitas arsitektur (`plan.md` bagian 11), pengembangan JobConnect di masa mendatang dapat diarahkan pada:

1. **Integrasi Estimasi Jarak Riil:** Mengganti implementasi internal `KomuteEstimator` dengan layanan matriks jarak (*routing/geocoding*) tanpa mengubah tanda tangan metodenya.
2. **Bobot Skor Kustom per Lowongan:** Menambahkan tabel `job_score_weights` agar perusahaan dengan kebutuhan khusus dapat menyesuaikan bobot per posisi yang dibaca oleh `MatchScoreService`.
3. **Modul Pesan Langsung Terintegrasi:** Menambahkan tabel `conversations` dan `messages` yang terikat pada entitas `matches` agar koordinasi jadwal wawancara berlangsung langsung di dalam aplikasi.
4. **Singgahan (*Caching*) Skor Skala Besar:** Menambahkan tabel singgahan skor untuk ribuan lowongan aktif guna mempertahankan latensi rendah pada skala produksi.
5. **Tahapan Seleksi Kustom per Perusahaan:** Mengganti `ENUM` status lamaran menjadi tabel `stages` yang dapat dikonfigurasi oleh masing-masing perusahaan.

---

## DAFTAR PUSTAKA

1. Badan Pusat Statistik (BPS). (2026). *Survei Angkatan Kerja Nasional (Sakernas): Keadaan Ketenagakerjaan Indonesia Mei & Agustus 2026*. Jakarta: BPS RI.
2. Kementerian Ketenagakerjaan RI (Barenbang Kemnaker). (2026). *Pernyataan Resmi Mengenai Skill Mismatch dan Pengangguran Terdidik di Indonesia*, Agustus 2026.
3. Talenta (Mekari). *Rangkuman Riset Penyebab Turnover Karyawan dan Temuan Survei iHire tentang Work-Life Integration*.
4. Good News From Indonesia (GNFI). (2025). *Laporan Tren Pencarian Kerja Profesional Indonesia (70%) dan Tingkat Turnover Startup Teknologi*.
5. Rework. *Rangkuman Riset SHRM dan Gallup Mengenai Budaya Perusahaan dan Retensi Karyawan*.
6. CodeIgniter Foundation. (2026). *CodeIgniter 4.7 User Guide*. Tersedia secara dokumentasi resmi CodeIgniter 4.
7. World Wide Web Consortium (W3C). *Web Content Accessibility Guidelines (WCAG) 2.1 Level AA*.

---

## TABEL KONTRIBUSI ANGGOTA TIM

> **Catatan sebelum konversi ke PDF:** Lengkapi baris Anggota 2 (Nama, NRP, rincian kontribusi, dan persentase) sesuai pembagian kerja aktual dan riwayat commit Git tim Anda (Pasal X.3 `constitution.md`).

| No | Nama Anggota | NRP | Peran Utama | Cakupan Tugas (`tasks.md`) | Persentase Kontribusi |
|---|---|---|---|---|---|
| 1 | Malvin Jonathan | 5025241238 | Arsitektur Backend, Mesin Skor, Deck/Match & Pengujian | `[Isi rentang tugas & bukti commit]` | `[Isi %]` |
| 2 | `[Nama Anggota 2]` | `[NRP Anggota 2]` | `[Isi peran & modul]` | `[Isi rentang tugas & bukti commit]` | `[Isi %]` |
