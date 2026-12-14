-- JobConnect Database Dump (T105)
-- Server version: 10.4.32-MariaDB
-- Exported at: 2026-12-14 12:10:13

SET NAMES utf8mb4;
SET time_zone = '+07:00';
SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE IF NOT EXISTS `jobconnect_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `jobconnect_db`;

-- --------------------------------------------------------
-- Table structure for `application_status_logs`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `application_status_logs`;
CREATE TABLE `application_status_logs` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `application_id` int(10) unsigned NOT NULL,
  `from_status` enum('baru','penyaringan','wawancara','penawaran','diterima','ditolak','dibatalkan') DEFAULT NULL,
  `to_status` enum('baru','penyaringan','wawancara','penawaran','diterima','ditolak','dibatalkan') NOT NULL,
  `changed_by` int(10) unsigned DEFAULT NULL,
  `note` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_app_status_logs_app_id` (`application_id`),
  KEY `idx_app_status_logs_changed_by` (`changed_by`),
  CONSTRAINT `fk_app_status_logs_application_id` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_app_status_logs_changed_by` FOREIGN KEY (`changed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table `application_status_logs`
INSERT INTO `application_status_logs` (`id`, `application_id`, `from_status`, `to_status`, `changed_by`, `note`, `created_at`) VALUES ('1', '1', NULL, 'baru', '2', 'Lamaran otomatis terbentuk dari mutual match.', '2026-12-03 15:00:00');
INSERT INTO `application_status_logs` (`id`, `application_id`, `from_status`, `to_status`, `changed_by`, `note`, `created_at`) VALUES ('2', '2', NULL, 'baru', '3', 'Lamaran otomatis terbentuk dari mutual match.', '2026-12-04 15:00:00');
INSERT INTO `application_status_logs` (`id`, `application_id`, `from_status`, `to_status`, `changed_by`, `note`, `created_at`) VALUES ('3', '3', NULL, 'baru', '4', 'Lamaran otomatis terbentuk dari mutual match.', '2026-12-05 15:00:00');
INSERT INTO `application_status_logs` (`id`, `application_id`, `from_status`, `to_status`, `changed_by`, `note`, `created_at`) VALUES ('4', '4', NULL, 'baru', '2', 'Lamaran otomatis terbentuk dari mutual match.', '2026-12-06 15:00:00');
INSERT INTO `application_status_logs` (`id`, `application_id`, `from_status`, `to_status`, `changed_by`, `note`, `created_at`) VALUES ('5', '5', NULL, 'baru', '4', 'Lamaran otomatis terbentuk dari mutual match.', '2026-12-07 15:00:00');
INSERT INTO `application_status_logs` (`id`, `application_id`, `from_status`, `to_status`, `changed_by`, `note`, `created_at`) VALUES ('6', '6', NULL, 'baru', '2', 'Lamaran otomatis terbentuk dari mutual match.', '2026-12-08 15:00:00');
INSERT INTO `application_status_logs` (`id`, `application_id`, `from_status`, `to_status`, `changed_by`, `note`, `created_at`) VALUES ('7', '7', NULL, 'baru', '2', 'Lamaran otomatis terbentuk dari mutual match.', '2026-12-09 15:00:00');
INSERT INTO `application_status_logs` (`id`, `application_id`, `from_status`, `to_status`, `changed_by`, `note`, `created_at`) VALUES ('8', '8', NULL, 'baru', '2', 'Lamaran otomatis terbentuk dari mutual match.', '2026-12-11 16:00:00');
INSERT INTO `application_status_logs` (`id`, `application_id`, `from_status`, `to_status`, `changed_by`, `note`, `created_at`) VALUES ('9', '1', 'baru', 'penyaringan', '2', 'Skor kecocokan kebiasaan kerja sangat tinggi; lanjut penyaringan berkas.', '2026-12-04 09:00:00');
INSERT INTO `application_status_logs` (`id`, `application_id`, `from_status`, `to_status`, `changed_by`, `note`, `created_at`) VALUES ('10', '1', 'penyaringan', 'wawancara', '2', 'Undangan wawancara teknis daring bersama Tech Lead.', '2026-12-06 10:00:00');
INSERT INTO `application_status_logs` (`id`, `application_id`, `from_status`, `to_status`, `changed_by`, `note`, `created_at`) VALUES ('11', '1', 'wawancara', 'penawaran', '2', 'Hasil wawancara sangat baik; surat penawaran kerja telah dikirim.', '2026-12-08 14:00:00');
INSERT INTO `application_status_logs` (`id`, `application_id`, `from_status`, `to_status`, `changed_by`, `note`, `created_at`) VALUES ('12', '1', 'penawaran', 'diterima', '2', 'Kandidat menyetujui penawaran dan resmi bergabung bulan depan.', '2026-12-10 11:00:00');
INSERT INTO `application_status_logs` (`id`, `application_id`, `from_status`, `to_status`, `changed_by`, `note`, `created_at`) VALUES ('13', '2', 'baru', 'penyaringan', '3', 'Portofolio SQL Analitik & Power BI sangat relevan.', '2026-12-05 10:00:00');
INSERT INTO `application_status_logs` (`id`, `application_id`, `from_status`, `to_status`, `changed_by`, `note`, `created_at`) VALUES ('14', '2', 'penyaringan', 'wawancara', '3', 'Wawancara studi kasus analitik bersama manajer data.', '2026-12-08 13:00:00');
INSERT INTO `application_status_logs` (`id`, `application_id`, `from_status`, `to_status`, `changed_by`, `note`, `created_at`) VALUES ('15', '2', 'wawancara', 'penawaran', '3', 'Surat penawaran kompensasi & jadwal hybrid dikirim untuk ditinjau.', '2026-12-11 10:00:00');
INSERT INTO `application_status_logs` (`id`, `application_id`, `from_status`, `to_status`, `changed_by`, `note`, `created_at`) VALUES ('16', '3', 'baru', 'penyaringan', '4', 'Pengalaman kerja WFH dan stack TypeScript/React sangat sesuai.', '2026-12-06 11:00:00');
INSERT INTO `application_status_logs` (`id`, `application_id`, `from_status`, `to_status`, `changed_by`, `note`, `created_at`) VALUES ('17', '3', 'penyaringan', 'wawancara', '4', 'Dijadwalkan sesi wawancara arsitektur & live coding.', '2026-12-09 14:00:00');
INSERT INTO `application_status_logs` (`id`, `application_id`, `from_status`, `to_status`, `changed_by`, `note`, `created_at`) VALUES ('18', '4', 'baru', 'penyaringan', '2', 'Portofolio desain UI/UX sedang ditinjau oleh Lead Designer.', '2026-12-07 10:30:00');
INSERT INTO `application_status_logs` (`id`, `application_id`, `from_status`, `to_status`, `changed_by`, `note`, `created_at`) VALUES ('19', '5', 'baru', 'penyaringan', '4', 'Kualifikasi Docker, CI/CD, dan Linux memenuhi seluruh kriteria.', '2026-12-08 09:30:00');
INSERT INTO `application_status_logs` (`id`, `application_id`, `from_status`, `to_status`, `changed_by`, `note`, `created_at`) VALUES ('20', '5', 'penyaringan', 'wawancara', '4', 'Wawancara infrastruktur dengan VP Engineering.', '2026-12-09 15:00:00');
INSERT INTO `application_status_logs` (`id`, `application_id`, `from_status`, `to_status`, `changed_by`, `note`, `created_at`) VALUES ('21', '5', 'wawancara', 'penawaran', '4', 'Penawaran paket kerja jarak jauh penuh dikirimkan.', '2026-12-11 09:00:00');
INSERT INTO `application_status_logs` (`id`, `application_id`, `from_status`, `to_status`, `changed_by`, `note`, `created_at`) VALUES ('22', '5', 'penawaran', 'diterima', '4', 'Kandidat resmi diterima sebagai Cloud & DevOps Engineer.', '2026-12-12 16:00:00');
INSERT INTO `application_status_logs` (`id`, `application_id`, `from_status`, `to_status`, `changed_by`, `note`, `created_at`) VALUES ('23', '6', 'baru', 'penyaringan', '2', 'Masuk tahap penyaringan awal QA Automation.', '2026-12-09 10:00:00');
INSERT INTO `application_status_logs` (`id`, `application_id`, `from_status`, `to_status`, `changed_by`, `note`, `created_at`) VALUES ('24', '6', 'penyaringan', 'ditolak', '2', 'Terima kasih telah berpartisipasi; posisi saat ini telah terisi.', '2026-12-11 17:00:00');
INSERT INTO `application_status_logs` (`id`, `application_id`, `from_status`, `to_status`, `changed_by`, `note`, `created_at`) VALUES ('25', '7', 'baru', 'penyaringan', '2', 'Berkas masuk tahap penyaringan tim Frontend.', '2026-12-10 10:00:00');
INSERT INTO `application_status_logs` (`id`, `application_id`, `from_status`, `to_status`, `changed_by`, `note`, `created_at`) VALUES ('26', '7', 'penyaringan', 'dibatalkan', '12', 'Saya membatalkan lamaran karena jadwal kuliah akhir semester.', '2026-12-11 19:00:00');

-- --------------------------------------------------------
-- Table structure for `applications`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `applications`;
CREATE TABLE `applications` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `match_id` int(10) unsigned NOT NULL,
  `candidate_id` int(10) unsigned NOT NULL,
  `job_id` int(10) unsigned NOT NULL,
  `status` enum('baru','penyaringan','wawancara','penawaran','diterima','ditolak','dibatalkan') NOT NULL DEFAULT 'baru',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_applications_match_id` (`match_id`),
  KEY `idx_applications_candidate_id` (`candidate_id`),
  KEY `idx_applications_job_id` (`job_id`),
  KEY `idx_applications_status` (`status`),
  CONSTRAINT `fk_applications_candidate_id` FOREIGN KEY (`candidate_id`) REFERENCES `candidate_profiles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_applications_job_id` FOREIGN KEY (`job_id`) REFERENCES `jobs` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_applications_match_id` FOREIGN KEY (`match_id`) REFERENCES `matches` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table `applications`
INSERT INTO `applications` (`id`, `match_id`, `candidate_id`, `job_id`, `status`, `created_at`, `updated_at`) VALUES ('1', '1', '1', '1', 'diterima', '2026-12-03 15:00:00', '2026-12-10 11:00:00');
INSERT INTO `applications` (`id`, `match_id`, `candidate_id`, `job_id`, `status`, `created_at`, `updated_at`) VALUES ('2', '2', '2', '6', 'penawaran', '2026-12-04 15:00:00', '2026-12-11 10:00:00');
INSERT INTO `applications` (`id`, `match_id`, `candidate_id`, `job_id`, `status`, `created_at`, `updated_at`) VALUES ('3', '3', '3', '9', 'wawancara', '2026-12-05 15:00:00', '2026-12-09 14:00:00');
INSERT INTO `applications` (`id`, `match_id`, `candidate_id`, `job_id`, `status`, `created_at`, `updated_at`) VALUES ('4', '4', '4', '2', 'penyaringan', '2026-12-06 15:00:00', '2026-12-07 10:30:00');
INSERT INTO `applications` (`id`, `match_id`, `candidate_id`, `job_id`, `status`, `created_at`, `updated_at`) VALUES ('5', '5', '5', '10', 'diterima', '2026-12-07 15:00:00', '2026-12-12 16:00:00');
INSERT INTO `applications` (`id`, `match_id`, `candidate_id`, `job_id`, `status`, `created_at`, `updated_at`) VALUES ('6', '6', '6', '3', 'ditolak', '2026-12-08 15:00:00', '2026-12-11 17:00:00');
INSERT INTO `applications` (`id`, `match_id`, `candidate_id`, `job_id`, `status`, `created_at`, `updated_at`) VALUES ('7', '7', '7', '4', 'dibatalkan', '2026-12-09 15:00:00', '2026-12-11 19:00:00');
INSERT INTO `applications` (`id`, `match_id`, `candidate_id`, `job_id`, `status`, `created_at`, `updated_at`) VALUES ('8', '8', '9', '1', 'baru', '2026-12-11 16:00:00', '2026-12-11 16:00:00');

-- --------------------------------------------------------
-- Table structure for `candidate_interests`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `candidate_interests`;
CREATE TABLE `candidate_interests` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `candidate_id` int(10) unsigned NOT NULL,
  `category_id` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_candidate_interests_pair` (`candidate_id`,`category_id`),
  KEY `idx_candidate_interests_category_id` (`category_id`),
  CONSTRAINT `fk_candidate_interests_candidate_id` FOREIGN KEY (`candidate_id`) REFERENCES `candidate_profiles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_candidate_interests_category_id` FOREIGN KEY (`category_id`) REFERENCES `job_categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table `candidate_interests`
INSERT INTO `candidate_interests` (`id`, `candidate_id`, `category_id`) VALUES ('1', '2', '2');
INSERT INTO `candidate_interests` (`id`, `candidate_id`, `category_id`) VALUES ('2', '2', '4');
INSERT INTO `candidate_interests` (`id`, `candidate_id`, `category_id`) VALUES ('3', '3', '1');
INSERT INTO `candidate_interests` (`id`, `candidate_id`, `category_id`) VALUES ('4', '3', '5');
INSERT INTO `candidate_interests` (`id`, `candidate_id`, `category_id`) VALUES ('5', '4', '3');
INSERT INTO `candidate_interests` (`id`, `candidate_id`, `category_id`) VALUES ('6', '4', '4');
INSERT INTO `candidate_interests` (`id`, `candidate_id`, `category_id`) VALUES ('7', '5', '5');
INSERT INTO `candidate_interests` (`id`, `candidate_id`, `category_id`) VALUES ('8', '5', '6');
INSERT INTO `candidate_interests` (`id`, `candidate_id`, `category_id`) VALUES ('10', '6', '1');
INSERT INTO `candidate_interests` (`id`, `candidate_id`, `category_id`) VALUES ('9', '6', '7');
INSERT INTO `candidate_interests` (`id`, `candidate_id`, `category_id`) VALUES ('11', '7', '1');
INSERT INTO `candidate_interests` (`id`, `candidate_id`, `category_id`) VALUES ('12', '7', '3');
INSERT INTO `candidate_interests` (`id`, `candidate_id`, `category_id`) VALUES ('13', '8', '4');
INSERT INTO `candidate_interests` (`id`, `candidate_id`, `category_id`) VALUES ('14', '9', '1');
INSERT INTO `candidate_interests` (`id`, `candidate_id`, `category_id`) VALUES ('15', '10', '8');
INSERT INTO `candidate_interests` (`id`, `candidate_id`, `category_id`) VALUES ('17', '11', '5');
INSERT INTO `candidate_interests` (`id`, `candidate_id`, `category_id`) VALUES ('16', '11', '6');
INSERT INTO `candidate_interests` (`id`, `candidate_id`, `category_id`) VALUES ('18', '12', '2');

-- --------------------------------------------------------
-- Table structure for `candidate_profiles`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `candidate_profiles`;
CREATE TABLE `candidate_profiles` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned NOT NULL,
  `headline` varchar(150) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `photo_path` varchar(255) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `district` varchar(100) DEFAULT NULL,
  `education_level` enum('sma','d3','s1','s2','s3') DEFAULT NULL,
  `experience_years` tinyint(3) unsigned NOT NULL DEFAULT 0,
  `productive_hours` enum('pagi','siang','malam','fleksibel') DEFAULT NULL,
  `work_mode` enum('wfo','hybrid','wfh') DEFAULT NULL,
  `work_style` enum('mandiri','campuran','kolaboratif') DEFAULT NULL,
  `env_pace` enum('tenang','seimbang','dinamis') DEFAULT NULL,
  `overtime_tolerance` enum('jarang','sesekali','sering') DEFAULT NULL,
  `comm_style` enum('tertulis','campuran','lisan') DEFAULT NULL,
  `max_commute_minutes` smallint(5) unsigned DEFAULT NULL,
  `is_complete` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_candidate_profiles_user_id` (`user_id`),
  KEY `idx_candidate_profiles_is_complete` (`is_complete`),
  CONSTRAINT `fk_candidate_profiles_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table `candidate_profiles`
INSERT INTO `candidate_profiles` (`id`, `user_id`, `headline`, `bio`, `photo_path`, `city`, `district`, `education_level`, `experience_years`, `productive_hours`, `work_mode`, `work_style`, `env_pace`, `overtime_tolerance`, `comm_style`, `max_commute_minutes`, `is_complete`, `created_at`, `updated_at`) VALUES ('1', '6', 'Backend Developer PHP & CodeIgniter 4', 'Lulusan Teknik Informatika dengan pengalaman membangun sistem backend, integrasi MySQL, dan arsitektur REST API.', NULL, 'Surabaya', 'Sukolilo', 's1', '2', 'siang', 'hybrid', 'kolaboratif', 'seimbang', 'sesekali', 'campuran', '45', '1', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `candidate_profiles` (`id`, `user_id`, `headline`, `bio`, `photo_path`, `city`, `district`, `education_level`, `experience_years`, `productive_hours`, `work_mode`, `work_style`, `env_pace`, `overtime_tolerance`, `comm_style`, `max_commute_minutes`, `is_complete`, `created_at`, `updated_at`) VALUES ('2', '7', 'Analis Data & Business Intelligence', 'Berfokus pada pengolahan data bisnis menggunakan SQL Analitik, Python, dan visualisasi dasbor interaktif.', NULL, 'Surabaya', 'Gubeng', 's1', '2', 'pagi', 'hybrid', 'mandiri', 'tenang', 'jarang', 'tertulis', '45', '1', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `candidate_profiles` (`id`, `user_id`, `headline`, `bio`, `photo_path`, `city`, `district`, `education_level`, `experience_years`, `productive_hours`, `work_mode`, `work_style`, `env_pace`, `overtime_tolerance`, `comm_style`, `max_commute_minutes`, `is_complete`, `created_at`, `updated_at`) VALUES ('3', '8', 'Fullstack JavaScript & Cloud Engineer', 'Senang bekerja jarak jauh penuh bersama tim produk lintas kota membangun aplikasi web modern dan skalabel.', NULL, 'Bandung', 'Coblong', 's1', '3', 'fleksibel', 'wfh', 'mandiri', 'dinamis', 'sesekali', 'tertulis', '20', '1', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `candidate_profiles` (`id`, `user_id`, `headline`, `bio`, `photo_path`, `city`, `district`, `education_level`, `experience_years`, `productive_hours`, `work_mode`, `work_style`, `env_pace`, `overtime_tolerance`, `comm_style`, `max_commute_minutes`, `is_complete`, `created_at`, `updated_at`) VALUES ('4', '9', 'Desainer UI/UX & Peneliti Pengguna', 'Merancang antarmuka web dan aplikasi yang mudah digunakan, aksesibel, dan berbasis hasil wawancara pengguna.', NULL, 'Surabaya', 'Sukolilo', 's1', '2', 'siang', 'hybrid', 'kolaboratif', 'seimbang', 'jarang', 'campuran', '45', '1', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `candidate_profiles` (`id`, `user_id`, `headline`, `bio`, `photo_path`, `city`, `district`, `education_level`, `experience_years`, `productive_hours`, `work_mode`, `work_style`, `env_pace`, `overtime_tolerance`, `comm_style`, `max_commute_minutes`, `is_complete`, `created_at`, `updated_at`) VALUES ('5', '10', 'DevOps & Linux System Engineer', 'Mengelola kontainer Docker, otomasi CI/CD, pemantauan server Linux, dan keandalan layanan produksi.', NULL, 'Jakarta', 'Setiabudi', 's1', '4', 'fleksibel', 'wfh', 'mandiri', 'dinamis', 'sering', 'tertulis', '60', '1', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `candidate_profiles` (`id`, `user_id`, `headline`, `bio`, `photo_path`, `city`, `district`, `education_level`, `experience_years`, `productive_hours`, `work_mode`, `work_style`, `env_pace`, `overtime_tolerance`, `comm_style`, `max_commute_minutes`, `is_complete`, `created_at`, `updated_at`) VALUES ('6', '11', 'Quality Assurance Automation Engineer', 'Menjaga kualitas rilis aplikasi web melalui pengujian unit, pengujian integrasi, dan skrip otomasi Selenium.', NULL, 'Surabaya', 'Rungkut', 's1', '2', 'siang', 'hybrid', 'campuran', 'seimbang', 'jarang', 'campuran', '45', '1', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `candidate_profiles` (`id`, `user_id`, `headline`, `bio`, `photo_path`, `city`, `district`, `education_level`, `experience_years`, `productive_hours`, `work_mode`, `work_style`, `env_pace`, `overtime_tolerance`, `comm_style`, `max_commute_minutes`, `is_complete`, `created_at`, `updated_at`) VALUES ('7', '12', 'Frontend Developer Bootstrap & Vue.js', 'Membangun antarmuka responsif dan cepat dengan perhatian khusus pada aksesibilitas dan pengalaman pengguna.', NULL, 'Surabaya', 'Sukolilo', 'd3', '1', 'pagi', 'wfo', 'kolaboratif', 'dinamis', 'sesekali', 'lisan', '30', '1', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `candidate_profiles` (`id`, `user_id`, `headline`, `bio`, `photo_path`, `city`, `district`, `education_level`, `experience_years`, `productive_hours`, `work_mode`, `work_style`, `env_pace`, `overtime_tolerance`, `comm_style`, `max_commute_minutes`, `is_complete`, `created_at`, `updated_at`) VALUES ('8', '13', 'Product Manager Digital', 'Menjembatani kebutuhan bisnis, riset pengguna, dan tim rekayasa dengan metode Scrum dan Agile.', NULL, 'Jakarta', 'Kebayoran Baru', 's2', '5', 'siang', 'hybrid', 'kolaboratif', 'dinamis', 'sesekali', 'lisan', '45', '1', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `candidate_profiles` (`id`, `user_id`, `headline`, `bio`, `photo_path`, `city`, `district`, `education_level`, `experience_years`, `productive_hours`, `work_mode`, `work_style`, `env_pace`, `overtime_tolerance`, `comm_style`, `max_commute_minutes`, `is_complete`, `created_at`, `updated_at`) VALUES ('9', '14', 'Junior Web Developer PHP & MySQL', 'Lulusan baru bersemangat tinggi di bidang pengembangan web PHP, CodeIgniter 4, dan desain basis data relasional.', NULL, 'Surabaya', 'Mulyorejo', 's1', '0', 'siang', 'hybrid', 'campuran', 'seimbang', 'sesekali', 'campuran', '45', '1', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `candidate_profiles` (`id`, `user_id`, `headline`, `bio`, `photo_path`, `city`, `district`, `education_level`, `experience_years`, `productive_hours`, `work_mode`, `work_style`, `env_pace`, `overtime_tolerance`, `comm_style`, `max_commute_minutes`, `is_complete`, `created_at`, `updated_at`) VALUES ('10', '15', 'Spesialis Pemasaran Digital & SEO', 'Mengelola strategi pertumbuhan organik, penulisan konten, dan kampanye kinerja digital berbasis data.', NULL, 'Yogyakarta', 'Depok', 's1', '2', 'fleksibel', 'wfh', 'campuran', 'dinamis', 'jarang', 'campuran', '30', '1', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `candidate_profiles` (`id`, `user_id`, `headline`, `bio`, `photo_path`, `city`, `district`, `education_level`, `experience_years`, `productive_hours`, `work_mode`, `work_style`, `env_pace`, `overtime_tolerance`, `comm_style`, `max_commute_minutes`, `is_complete`, `created_at`, `updated_at`) VALUES ('11', '16', 'Analis Keamanan Siber', 'Berpengalaman melakukan audit kerentanan aplikasi web, penguatan server Linux, dan pemantauan insiden keamanan.', NULL, 'Surabaya', 'Gubeng', 's1', '3', 'malam', 'wfo', 'mandiri', 'tenang', 'sering', 'tertulis', '60', '1', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `candidate_profiles` (`id`, `user_id`, `headline`, `bio`, `photo_path`, `city`, `district`, `education_level`, `experience_years`, `productive_hours`, `work_mode`, `work_style`, `env_pace`, `overtime_tolerance`, `comm_style`, `max_commute_minutes`, `is_complete`, `created_at`, `updated_at`) VALUES ('12', '17', 'Data Scientist Junior', 'Tertarik pada pemodelan prediktif, pembersihan data, dan penyajian insight untuk keputusan manajemen.', NULL, 'Malang', 'Lowokwaru', 's2', '1', 'pagi', 'wfh', 'mandiri', 'tenang', 'jarang', 'tertulis', '30', '1', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `candidate_profiles` (`id`, `user_id`, `headline`, `bio`, `photo_path`, `city`, `district`, `education_level`, `experience_years`, `productive_hours`, `work_mode`, `work_style`, `env_pace`, `overtime_tolerance`, `comm_style`, `max_commute_minutes`, `is_complete`, `created_at`, `updated_at`) VALUES ('13', '18', 'Lulusan Baru Siap Belajar (Tanpa Skill Tercatat)', 'Lulusan baru yang ingin mencoba peluang karier di berbagai bidang teknologi dan produk digital.', NULL, 'Surabaya', 'Sukolilo', 's1', '0', 'siang', 'hybrid', 'kolaboratif', 'seimbang', 'sesekali', 'campuran', '45', '1', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `candidate_profiles` (`id`, `user_id`, `headline`, `bio`, `photo_path`, `city`, `district`, `education_level`, `experience_years`, `productive_hours`, `work_mode`, `work_style`, `env_pace`, `overtime_tolerance`, `comm_style`, `max_commute_minutes`, `is_complete`, `created_at`, `updated_at`) VALUES ('14', '19', NULL, NULL, NULL, NULL, NULL, NULL, '0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '0', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `candidate_profiles` (`id`, `user_id`, `headline`, `bio`, `photo_path`, `city`, `district`, `education_level`, `experience_years`, `productive_hours`, `work_mode`, `work_style`, `env_pace`, `overtime_tolerance`, `comm_style`, `max_commute_minutes`, `is_complete`, `created_at`, `updated_at`) VALUES ('15', '20', 'Calon Analis Bisnis', 'Sedang melengkapi profil dan belum mengisi kuesioner kebiasaan kerja.', NULL, 'Surabaya', 'Tegalsari', 's1', '1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '0', '2026-12-13 23:44:20', '2026-12-13 23:44:20');

-- --------------------------------------------------------
-- Table structure for `candidate_skills`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `candidate_skills`;
CREATE TABLE `candidate_skills` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `candidate_id` int(10) unsigned NOT NULL,
  `skill_id` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_candidate_skills_pair` (`candidate_id`,`skill_id`),
  KEY `idx_candidate_skills_skill_id` (`skill_id`),
  CONSTRAINT `fk_candidate_skills_candidate_id` FOREIGN KEY (`candidate_id`) REFERENCES `candidate_profiles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_candidate_skills_skill_id` FOREIGN KEY (`skill_id`) REFERENCES `skills` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=65 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table `candidate_skills`
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('1', '1', '1');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('2', '1', '2');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('3', '1', '4');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('6', '1', '9');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('4', '1', '17');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('5', '1', '18');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('7', '2', '13');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('8', '2', '27');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('10', '2', '28');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('9', '2', '29');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('11', '2', '30');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('16', '3', '5');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('12', '3', '6');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('13', '3', '7');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('14', '3', '10');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('15', '3', '12');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('18', '3', '18');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('17', '3', '19');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('24', '4', '8');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('19', '4', '32');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('20', '4', '33');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('21', '4', '34');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('22', '4', '35');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('23', '4', '36');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('31', '5', '13');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('30', '5', '18');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('26', '5', '19');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('25', '5', '20');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('27', '5', '21');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('28', '5', '22');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('29', '5', '23');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('35', '6', '18');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('32', '6', '24');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('33', '6', '25');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('34', '6', '26');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('36', '6', '27');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('39', '7', '6');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('37', '7', '8');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('38', '7', '9');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('40', '7', '11');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('41', '7', '18');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('45', '8', '27');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('44', '8', '35');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('42', '8', '37');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('43', '8', '38');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('46', '9', '1');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('47', '9', '2');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('48', '9', '4');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('49', '9', '8');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('50', '9', '9');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('51', '9', '18');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('54', '10', '30');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('52', '10', '39');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('53', '10', '40');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('57', '11', '13');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('58', '11', '19');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('55', '11', '20');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('56', '11', '22');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('59', '11', '23');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('60', '12', '13');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('62', '12', '27');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('63', '12', '29');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('61', '12', '31');
INSERT INTO `candidate_skills` (`id`, `candidate_id`, `skill_id`) VALUES ('64', '15', '30');

-- --------------------------------------------------------
-- Table structure for `companies`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `companies`;
CREATE TABLE `companies` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `slug` varchar(170) NOT NULL,
  `industry` varchar(100) NOT NULL,
  `size` enum('1-10','11-50','51-200','200+') NOT NULL,
  `city` varchar(100) NOT NULL,
  `district` varchar(100) NOT NULL,
  `logo_path` varchar(255) DEFAULT NULL,
  `description` text NOT NULL,
  `verified_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_companies_slug` (`slug`),
  KEY `idx_companies_verified_at` (`verified_at`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table `companies`
INSERT INTO `companies` (`id`, `name`, `slug`, `industry`, `size`, `city`, `district`, `logo_path`, `description`, `verified_at`, `created_at`, `updated_at`) VALUES ('1', 'PT Nusantara Digital Solusi', 'pt-nusantara-digital-solusi', 'Teknologi Informasi', '51-200', 'Surabaya', 'Sukolilo', NULL, 'Perusahaan pengembang perangkat lunak dan layanan cloud untuk sektor pendidikan serta UMKM di Indonesia dengan budaya kerja hybrid dan kolaboratif.', '2026-11-20 09:00:00', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `companies` (`id`, `name`, `slug`, `industry`, `size`, `city`, `district`, `logo_path`, `description`, `verified_at`, `created_at`, `updated_at`) VALUES ('2', 'CV Kreasi Analitika Mandiri', 'cv-kreasi-analitika-mandiri', 'Data dan Konsultansi', '11-50', 'Surabaya', 'Gubeng', NULL, 'Studio analitik data dan produk digital dengan ritme kerja tenang, komunikasi tertulis terstruktur, dan fokus pada ketepatan riset.', '2026-11-22 10:30:00', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `companies` (`id`, `name`, `slug`, `industry`, `size`, `city`, `district`, `logo_path`, `description`, `verified_at`, `created_at`, `updated_at`) VALUES ('3', 'PT Awan Karya Nusantara', 'pt-awan-karya-nusantara', 'SaaS & Produk Digital', '200+', 'Jakarta', 'Setiabudi', NULL, 'Perusahaan produk perangkat lunak berbasis jarak jauh (WFH) dan hibrida dengan tim lintas kota di seluruh Indonesia.', '2026-11-25 14:15:00', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `companies` (`id`, `name`, `slug`, `industry`, `size`, `city`, `district`, `logo_path`, `description`, `verified_at`, `created_at`, `updated_at`) VALUES ('4', 'PT Rintisan Baru Sejahtera', 'pt-rintisan-baru-sejahtera', 'Perdagangan Elektronik', '1-10', 'Bandung', 'Coblong', NULL, 'Perusahaan rintisan perdagangan daring yang baru bergabung di JobConnect dan sedang menunggu proses verifikasi admin (skenario SP-18).', NULL, '2026-12-13 23:44:20', '2026-12-13 23:44:20');

-- --------------------------------------------------------
-- Table structure for `job_categories`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `job_categories`;
CREATE TABLE `job_categories` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `slug` varchar(120) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_job_categories_name` (`name`),
  UNIQUE KEY `uq_job_categories_slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table `job_categories`
INSERT INTO `job_categories` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES ('1', 'Pengembangan Perangkat Lunak', 'pengembangan-perangkat-lunak', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `job_categories` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES ('2', 'Data dan Analitik', 'data-dan-analitik', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `job_categories` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES ('3', 'Desain UI/UX', 'desain-uiux', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `job_categories` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES ('4', 'Manajemen Produk', 'manajemen-produk', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `job_categories` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES ('5', 'Infrastruktur dan DevOps', 'infrastruktur-dan-devops', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `job_categories` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES ('6', 'Keamanan Siber', 'keamanan-siber', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `job_categories` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES ('7', 'Jaminan Mutu (QA)', 'jaminan-mutu-qa', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `job_categories` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES ('8', 'Pemasaran Digital', 'pemasaran-digital', '2026-12-13 23:44:20', '2026-12-13 23:44:20');

-- --------------------------------------------------------
-- Table structure for `job_skills`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `job_skills`;
CREATE TABLE `job_skills` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `job_id` int(10) unsigned NOT NULL,
  `skill_id` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_job_skills_pair` (`job_id`,`skill_id`),
  KEY `idx_job_skills_skill_id` (`skill_id`),
  CONSTRAINT `fk_job_skills_job_id` FOREIGN KEY (`job_id`) REFERENCES `jobs` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_job_skills_skill_id` FOREIGN KEY (`skill_id`) REFERENCES `skills` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=56 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table `job_skills`
INSERT INTO `job_skills` (`id`, `job_id`, `skill_id`) VALUES ('1', '1', '1');
INSERT INTO `job_skills` (`id`, `job_id`, `skill_id`) VALUES ('2', '1', '2');
INSERT INTO `job_skills` (`id`, `job_id`, `skill_id`) VALUES ('3', '1', '4');
INSERT INTO `job_skills` (`id`, `job_id`, `skill_id`) VALUES ('4', '1', '17');
INSERT INTO `job_skills` (`id`, `job_id`, `skill_id`) VALUES ('5', '1', '18');
INSERT INTO `job_skills` (`id`, `job_id`, `skill_id`) VALUES ('6', '2', '32');
INSERT INTO `job_skills` (`id`, `job_id`, `skill_id`) VALUES ('7', '2', '33');
INSERT INTO `job_skills` (`id`, `job_id`, `skill_id`) VALUES ('8', '2', '34');
INSERT INTO `job_skills` (`id`, `job_id`, `skill_id`) VALUES ('9', '2', '35');
INSERT INTO `job_skills` (`id`, `job_id`, `skill_id`) VALUES ('10', '2', '36');
INSERT INTO `job_skills` (`id`, `job_id`, `skill_id`) VALUES ('14', '3', '18');
INSERT INTO `job_skills` (`id`, `job_id`, `skill_id`) VALUES ('11', '3', '24');
INSERT INTO `job_skills` (`id`, `job_id`, `skill_id`) VALUES ('12', '3', '25');
INSERT INTO `job_skills` (`id`, `job_id`, `skill_id`) VALUES ('13', '3', '26');
INSERT INTO `job_skills` (`id`, `job_id`, `skill_id`) VALUES ('17', '4', '6');
INSERT INTO `job_skills` (`id`, `job_id`, `skill_id`) VALUES ('15', '4', '8');
INSERT INTO `job_skills` (`id`, `job_id`, `skill_id`) VALUES ('16', '4', '9');
INSERT INTO `job_skills` (`id`, `job_id`, `skill_id`) VALUES ('18', '4', '11');
INSERT INTO `job_skills` (`id`, `job_id`, `skill_id`) VALUES ('19', '6', '13');
INSERT INTO `job_skills` (`id`, `job_id`, `skill_id`) VALUES ('20', '6', '27');
INSERT INTO `job_skills` (`id`, `job_id`, `skill_id`) VALUES ('22', '6', '28');
INSERT INTO `job_skills` (`id`, `job_id`, `skill_id`) VALUES ('21', '6', '29');
INSERT INTO `job_skills` (`id`, `job_id`, `skill_id`) VALUES ('23', '7', '13');
INSERT INTO `job_skills` (`id`, `job_id`, `skill_id`) VALUES ('25', '7', '27');
INSERT INTO `job_skills` (`id`, `job_id`, `skill_id`) VALUES ('24', '7', '31');
INSERT INTO `job_skills` (`id`, `job_id`, `skill_id`) VALUES ('28', '8', '13');
INSERT INTO `job_skills` (`id`, `job_id`, `skill_id`) VALUES ('29', '8', '19');
INSERT INTO `job_skills` (`id`, `job_id`, `skill_id`) VALUES ('26', '8', '20');
INSERT INTO `job_skills` (`id`, `job_id`, `skill_id`) VALUES ('27', '8', '22');
INSERT INTO `job_skills` (`id`, `job_id`, `skill_id`) VALUES ('34', '9', '5');
INSERT INTO `job_skills` (`id`, `job_id`, `skill_id`) VALUES ('30', '9', '6');
INSERT INTO `job_skills` (`id`, `job_id`, `skill_id`) VALUES ('31', '9', '7');
INSERT INTO `job_skills` (`id`, `job_id`, `skill_id`) VALUES ('32', '9', '10');
INSERT INTO `job_skills` (`id`, `job_id`, `skill_id`) VALUES ('33', '9', '12');
INSERT INTO `job_skills` (`id`, `job_id`, `skill_id`) VALUES ('35', '9', '19');
INSERT INTO `job_skills` (`id`, `job_id`, `skill_id`) VALUES ('37', '10', '19');
INSERT INTO `job_skills` (`id`, `job_id`, `skill_id`) VALUES ('36', '10', '20');
INSERT INTO `job_skills` (`id`, `job_id`, `skill_id`) VALUES ('38', '10', '21');
INSERT INTO `job_skills` (`id`, `job_id`, `skill_id`) VALUES ('39', '10', '22');
INSERT INTO `job_skills` (`id`, `job_id`, `skill_id`) VALUES ('40', '10', '23');
INSERT INTO `job_skills` (`id`, `job_id`, `skill_id`) VALUES ('43', '11', '35');
INSERT INTO `job_skills` (`id`, `job_id`, `skill_id`) VALUES ('41', '11', '37');
INSERT INTO `job_skills` (`id`, `job_id`, `skill_id`) VALUES ('42', '11', '38');
INSERT INTO `job_skills` (`id`, `job_id`, `skill_id`) VALUES ('46', '12', '30');
INSERT INTO `job_skills` (`id`, `job_id`, `skill_id`) VALUES ('44', '12', '39');
INSERT INTO `job_skills` (`id`, `job_id`, `skill_id`) VALUES ('45', '12', '40');
INSERT INTO `job_skills` (`id`, `job_id`, `skill_id`) VALUES ('47', '13', '1');
INSERT INTO `job_skills` (`id`, `job_id`, `skill_id`) VALUES ('48', '13', '4');
INSERT INTO `job_skills` (`id`, `job_id`, `skill_id`) VALUES ('49', '13', '6');
INSERT INTO `job_skills` (`id`, `job_id`, `skill_id`) VALUES ('51', '14', '5');
INSERT INTO `job_skills` (`id`, `job_id`, `skill_id`) VALUES ('50', '14', '15');
INSERT INTO `job_skills` (`id`, `job_id`, `skill_id`) VALUES ('53', '14', '17');
INSERT INTO `job_skills` (`id`, `job_id`, `skill_id`) VALUES ('52', '14', '19');
INSERT INTO `job_skills` (`id`, `job_id`, `skill_id`) VALUES ('54', '15', '1');
INSERT INTO `job_skills` (`id`, `job_id`, `skill_id`) VALUES ('55', '15', '4');

-- --------------------------------------------------------
-- Table structure for `jobs`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `jobs`;
CREATE TABLE `jobs` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `company_id` int(10) unsigned NOT NULL,
  `category_id` int(10) unsigned NOT NULL,
  `title` varchar(150) NOT NULL,
  `slug` varchar(170) NOT NULL,
  `description` text NOT NULL,
  `city` varchar(100) NOT NULL,
  `district` varchar(100) NOT NULL,
  `salary_min` int(10) unsigned DEFAULT NULL,
  `salary_max` int(10) unsigned DEFAULT NULL,
  `min_education` enum('sma','d3','s1','s2','s3') NOT NULL DEFAULT 'sma',
  `min_experience_years` tinyint(3) unsigned NOT NULL DEFAULT 0,
  `work_hours` enum('pagi','siang','malam','fleksibel') NOT NULL,
  `work_mode` enum('wfo','hybrid','wfh') NOT NULL,
  `work_style` enum('mandiri','campuran','kolaboratif') NOT NULL,
  `env_pace` enum('tenang','seimbang','dinamis') NOT NULL,
  `overtime_expectation` enum('jarang','sesekali','sering') NOT NULL,
  `comm_style` enum('tertulis','campuran','lisan') NOT NULL,
  `status` enum('draft','published','archived') NOT NULL DEFAULT 'draft',
  `view_count` int(10) unsigned NOT NULL DEFAULT 0,
  `published_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_jobs_slug` (`slug`),
  KEY `idx_jobs_company_id` (`company_id`),
  KEY `idx_jobs_category_id` (`category_id`),
  KEY `idx_jobs_status` (`status`),
  KEY `idx_jobs_published_at` (`published_at`),
  CONSTRAINT `fk_jobs_category_id` FOREIGN KEY (`category_id`) REFERENCES `job_categories` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_jobs_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table `jobs`
INSERT INTO `jobs` (`id`, `company_id`, `category_id`, `title`, `slug`, `description`, `city`, `district`, `salary_min`, `salary_max`, `min_education`, `min_experience_years`, `work_hours`, `work_mode`, `work_style`, `env_pace`, `overtime_expectation`, `comm_style`, `status`, `view_count`, `published_at`, `created_at`, `updated_at`) VALUES ('1', '1', '1', 'Backend Developer CodeIgniter 4', 'backend-developer-codeigniter-4', 'Mengembangkan aplikasi web berskala produksi berbasis CodeIgniter 4 dan MySQL bersama tim lintas fungsi.', 'Surabaya', 'Sukolilo', '8000000', '12000000', 's1', '1', 'siang', 'hybrid', 'kolaboratif', 'seimbang', 'jarang', 'campuran', 'published', '24', '2026-12-01 09:00:00', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `jobs` (`id`, `company_id`, `category_id`, `title`, `slug`, `description`, `city`, `district`, `salary_min`, `salary_max`, `min_education`, `min_experience_years`, `work_hours`, `work_mode`, `work_style`, `env_pace`, `overtime_expectation`, `comm_style`, `status`, `view_count`, `published_at`, `created_at`, `updated_at`) VALUES ('2', '1', '3', 'Product Designer UI/UX', 'product-designer-ui-ux', 'Merancang alur antarmuka responsif, prototipe Figma, serta riset kegunaan untuk produk web Nusantara Digital.', 'Surabaya', 'Sukolilo', '7500000', '11000000', 's1', '1', 'siang', 'hybrid', 'kolaboratif', 'seimbang', 'jarang', 'campuran', 'published', '20', '2026-12-02 10:00:00', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `jobs` (`id`, `company_id`, `category_id`, `title`, `slug`, `description`, `city`, `district`, `salary_min`, `salary_max`, `min_education`, `min_experience_years`, `work_hours`, `work_mode`, `work_style`, `env_pace`, `overtime_expectation`, `comm_style`, `status`, `view_count`, `published_at`, `created_at`, `updated_at`) VALUES ('3', '1', '7', 'QA Engineer Otomatisasi Web', 'qa-engineer-otomatisasi-web', 'Menyusun rencana pengujian fungsional dan menjalankan skrip pengujian otomatis sebelum setiap rilis.', 'Surabaya', 'Sukolilo', '7000000', '10000000', 's1', '1', 'siang', 'hybrid', 'campuran', 'seimbang', 'jarang', 'campuran', 'published', '15', '2026-12-03 11:00:00', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `jobs` (`id`, `company_id`, `category_id`, `title`, `slug`, `description`, `city`, `district`, `salary_min`, `salary_max`, `min_education`, `min_experience_years`, `work_hours`, `work_mode`, `work_style`, `env_pace`, `overtime_expectation`, `comm_style`, `status`, `view_count`, `published_at`, `created_at`, `updated_at`) VALUES ('4', '1', '1', 'Frontend Web Developer (WFO)', 'frontend-web-developer-wfo', 'Membangun tampilan web Bootstrap 5 dan Vue.js secara intensif langsung bersama tim desain di kantor Surabaya.', 'Surabaya', 'Sukolilo', '6500000', '9500000', 'd3', '1', 'pagi', 'wfo', 'kolaboratif', 'dinamis', 'sesekali', 'lisan', 'published', '16', '2026-12-04 08:30:00', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `jobs` (`id`, `company_id`, `category_id`, `title`, `slug`, `description`, `city`, `district`, `salary_min`, `salary_max`, `min_education`, `min_experience_years`, `work_hours`, `work_mode`, `work_style`, `env_pace`, `overtime_expectation`, `comm_style`, `status`, `view_count`, `published_at`, `created_at`, `updated_at`) VALUES ('5', '1', '1', 'Management Trainee Teknologi (Terbuka Semua Skill)', 'management-trainee-teknologi', 'Program akselerasi karier bagi lulusan baru dengan pelatihan intensif tanpa syarat keterampilan teknis awal.', 'Surabaya', 'Sukolilo', '6000000', '7500000', 's1', '0', 'siang', 'hybrid', 'kolaboratif', 'seimbang', 'sesekali', 'campuran', 'published', '22', '2026-12-05 09:00:00', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `jobs` (`id`, `company_id`, `category_id`, `title`, `slug`, `description`, `city`, `district`, `salary_min`, `salary_max`, `min_education`, `min_experience_years`, `work_hours`, `work_mode`, `work_style`, `env_pace`, `overtime_expectation`, `comm_style`, `status`, `view_count`, `published_at`, `created_at`, `updated_at`) VALUES ('6', '2', '2', 'Data Analyst Bisnis & SQL', 'data-analyst-bisnis-sql', 'Mengolah data transaksi klien, membuat laporan berkala Power BI/Tableau, dan memberikan rekomendasi strategis.', 'Surabaya', 'Gubeng', '8000000', '11500000', 's1', '1', 'pagi', 'hybrid', 'mandiri', 'tenang', 'jarang', 'tertulis', 'published', '21', '2026-12-06 09:00:00', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `jobs` (`id`, `company_id`, `category_id`, `title`, `slug`, `description`, `city`, `district`, `salary_min`, `salary_max`, `min_education`, `min_experience_years`, `work_hours`, `work_mode`, `work_style`, `env_pace`, `overtime_expectation`, `comm_style`, `status`, `view_count`, `published_at`, `created_at`, `updated_at`) VALUES ('7', '2', '2', 'Junior Data Scientist (WFH)', 'junior-data-scientist-wfh', 'Membangun prototipe model prediktif dan otomasi pipeline analitik dengan Python secara jarak jauh penuh.', 'Surabaya', 'Gubeng', '9000000', '13000000', 's1', '1', 'pagi', 'wfh', 'mandiri', 'tenang', 'jarang', 'tertulis', 'published', '23', '2026-12-07 10:00:00', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `jobs` (`id`, `company_id`, `category_id`, `title`, `slug`, `description`, `city`, `district`, `salary_min`, `salary_max`, `min_education`, `min_experience_years`, `work_hours`, `work_mode`, `work_style`, `env_pace`, `overtime_expectation`, `comm_style`, `status`, `view_count`, `published_at`, `created_at`, `updated_at`) VALUES ('8', '2', '6', 'Security Operations Analyst (Shift Malam WFO)', 'security-operations-analyst-malam', 'Memantau keamanan infrastruktur jaringan dan respons insiden pada shift malam di pusat operasi Gubeng.', 'Surabaya', 'Gubeng', '9500000', '14000000', 's1', '2', 'malam', 'wfo', 'mandiri', 'tenang', 'sering', 'tertulis', 'published', '13', '2026-12-08 13:00:00', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `jobs` (`id`, `company_id`, `category_id`, `title`, `slug`, `description`, `city`, `district`, `salary_min`, `salary_max`, `min_education`, `min_experience_years`, `work_hours`, `work_mode`, `work_style`, `env_pace`, `overtime_expectation`, `comm_style`, `status`, `view_count`, `published_at`, `created_at`, `updated_at`) VALUES ('9', '3', '1', 'Senior Fullstack Engineer (Full WFH)', 'senior-fullstack-engineer-wfh', 'Merancang fitur inti platform SaaS dengan TypeScript, React, dan Node.js dalam tim kerja jarak jauh penuh.', 'Jakarta', 'Setiabudi', '14000000', '20000000', 's1', '2', 'fleksibel', 'wfh', 'mandiri', 'dinamis', 'sesekali', 'tertulis', 'published', '30', '2026-12-09 09:00:00', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `jobs` (`id`, `company_id`, `category_id`, `title`, `slug`, `description`, `city`, `district`, `salary_min`, `salary_max`, `min_education`, `min_experience_years`, `work_hours`, `work_mode`, `work_style`, `env_pace`, `overtime_expectation`, `comm_style`, `status`, `view_count`, `published_at`, `created_at`, `updated_at`) VALUES ('10', '3', '5', 'Cloud & DevOps Engineer (WFH)', 'cloud-devops-engineer-wfh', 'Mengotomasi deployment CI/CD, orkestrasi kontainer Docker, dan keandalan layanan cloud.', 'Jakarta', 'Setiabudi', '13000000', '18000000', 's1', '3', 'fleksibel', 'wfh', 'mandiri', 'dinamis', 'sering', 'tertulis', 'published', '19', '2026-12-10 10:00:00', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `jobs` (`id`, `company_id`, `category_id`, `title`, `slug`, `description`, `city`, `district`, `salary_min`, `salary_max`, `min_education`, `min_experience_years`, `work_hours`, `work_mode`, `work_style`, `env_pace`, `overtime_expectation`, `comm_style`, `status`, `view_count`, `published_at`, `created_at`, `updated_at`) VALUES ('11', '3', '4', 'Senior Product Manager (WFO Jakarta)', 'senior-product-manager-wfo-jakarta', 'Memimpin peta jalan produk utama secara tatap muka bersama jajaran manajemen di kantor Jakarta Selatan.', 'Jakarta', 'Setiabudi', '16000000', '24000000', 's1', '4', 'siang', 'wfo', 'kolaboratif', 'dinamis', 'sesekali', 'lisan', 'published', '12', '2026-12-11 11:00:00', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `jobs` (`id`, `company_id`, `category_id`, `title`, `slug`, `description`, `city`, `district`, `salary_min`, `salary_max`, `min_education`, `min_experience_years`, `work_hours`, `work_mode`, `work_style`, `env_pace`, `overtime_expectation`, `comm_style`, `status`, `view_count`, `published_at`, `created_at`, `updated_at`) VALUES ('12', '3', '8', 'Digital Growth & SEO Specialist (WFH)', 'digital-growth-seo-specialist-wfh', 'Mengembangkan trafik organik, strategi konten, dan analisis kampanye pemasaran produk SaaS.', 'Jakarta', 'Setiabudi', '7500000', '11000000', 's1', '1', 'fleksibel', 'wfh', 'campuran', 'dinamis', 'jarang', 'campuran', 'published', '13', '2026-12-12 09:00:00', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `jobs` (`id`, `company_id`, `category_id`, `title`, `slug`, `description`, `city`, `district`, `salary_min`, `salary_max`, `min_education`, `min_experience_years`, `work_hours`, `work_mode`, `work_style`, `env_pace`, `overtime_expectation`, `comm_style`, `status`, `view_count`, `published_at`, `created_at`, `updated_at`) VALUES ('13', '4', '1', 'Web Developer E-Commerce (Menunggu Verifikasi)', 'web-developer-ecommerce-draft', 'Lowongan draf milik perusahaan belum terverifikasi admin (SP-18). Tidak boleh masuk deck pelamar.', 'Bandung', 'Coblong', '6500000', '9000000', 's1', '1', 'siang', 'hybrid', 'kolaboratif', 'dinamis', 'sesekali', 'campuran', 'draft', '0', NULL, '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `jobs` (`id`, `company_id`, `category_id`, `title`, `slug`, `description`, `city`, `district`, `salary_min`, `salary_max`, `min_education`, `min_experience_years`, `work_hours`, `work_mode`, `work_style`, `env_pace`, `overtime_expectation`, `comm_style`, `status`, `view_count`, `published_at`, `created_at`, `updated_at`) VALUES ('14', '1', '1', 'Golang Microservices Engineer (Draf Internal)', 'golang-microservices-draft', 'Lowongan masih berstatus draf dan belum diterbitkan oleh rekruter.', 'Surabaya', 'Sukolilo', '11000000', '16000000', 's1', '2', 'siang', 'hybrid', 'campuran', 'seimbang', 'jarang', 'campuran', 'draft', '0', NULL, '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `jobs` (`id`, `company_id`, `category_id`, `title`, `slug`, `description`, `city`, `district`, `salary_min`, `salary_max`, `min_education`, `min_experience_years`, `work_hours`, `work_mode`, `work_style`, `env_pace`, `overtime_expectation`, `comm_style`, `status`, `view_count`, `published_at`, `created_at`, `updated_at`) VALUES ('15', '2', '1', 'Backend PHP Legacy Maintainer (Diarsipkan)', 'backend-php-legacy-archived', 'Lowongan yang telah diarsipkan oleh perusahaan (FR-023 & KT-05). Tidak masuk deck pelamar.', 'Surabaya', 'Gubeng', '7000000', '9000000', 'd3', '1', 'pagi', 'wfo', 'mandiri', 'tenang', 'jarang', 'tertulis', 'archived', '10', '2026-11-15 09:00:00', '2026-12-13 23:44:20', '2026-12-13 23:44:20');

-- --------------------------------------------------------
-- Table structure for `matches`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `matches`;
CREATE TABLE `matches` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `candidate_id` int(10) unsigned NOT NULL,
  `job_id` int(10) unsigned NOT NULL,
  `match_score` tinyint(3) unsigned NOT NULL,
  `score_breakdown` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`score_breakdown`)),
  `matched_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_matches_candidate_job` (`candidate_id`,`job_id`),
  KEY `idx_matches_job_id` (`job_id`),
  KEY `idx_matches_matched_at` (`matched_at`),
  CONSTRAINT `fk_matches_candidate_id` FOREIGN KEY (`candidate_id`) REFERENCES `candidate_profiles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_matches_job_id` FOREIGN KEY (`job_id`) REFERENCES `jobs` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table `matches`
INSERT INTO `matches` (`id`, `candidate_id`, `job_id`, `match_score`, `score_breakdown`, `matched_at`) VALUES ('1', '1', '1', '100', '[{\"dimensi\":\"Keterampilan\",\"diperoleh\":25,\"maksimum\":25,\"alasan\":\"Memenuhi seluruh 5 keterampilan yang disyaratkan lowongan.\"},{\"dimensi\":\"Pengalaman\",\"diperoleh\":10,\"maksimum\":10,\"alasan\":\"Pengalaman 2 tahun memenuhi syarat minimum 1 tahun.\"},{\"dimensi\":\"Pendidikan\",\"diperoleh\":5,\"maksimum\":5,\"alasan\":\"Pendidikan S1 memenuhi syarat minimum S1.\"},{\"dimensi\":\"Mode kerja\",\"diperoleh\":14,\"maksimum\":14,\"alasan\":\"Pelamar dan lowongan sama-sama memilih mode hybrid.\"},{\"dimensi\":\"Batas komute\",\"diperoleh\":12,\"maksimum\":12,\"alasan\":\"Estimasi komute 20 menit, masih di bawah atau sama dengan batas 45 menit.\"},{\"dimensi\":\"Jam produktif\",\"diperoleh\":10,\"maksimum\":10,\"alasan\":\"Jam produktif pelamar dan jam kerja lowongan sama-sama siang.\"},{\"dimensi\":\"Tempo lingkungan\",\"diperoleh\":9,\"maksimum\":9,\"alasan\":\"Tempo lingkungan cocok penuh: kedua pihak sama-sama seimbang.\"},{\"dimensi\":\"Toleransi lembur\",\"diperoleh\":8,\"maksimum\":8,\"alasan\":\"Toleransi lembur pelamar (sesekali lembur) memenuhi atau melampaui harapan lowongan (jarang lembur).\"},{\"dimensi\":\"Gaya kerja\",\"diperoleh\":4,\"maksimum\":4,\"alasan\":\"Gaya kerja cocok penuh: kedua pihak sama-sama kolaboratif.\"},{\"dimensi\":\"Gaya komunikasi\",\"diperoleh\":3,\"maksimum\":3,\"alasan\":\"Gaya komunikasi cocok penuh: kedua pihak sama-sama campuran.\"}]', '2026-12-03 15:00:00');
INSERT INTO `matches` (`id`, `candidate_id`, `job_id`, `match_score`, `score_breakdown`, `matched_at`) VALUES ('2', '2', '6', '100', '[{\"dimensi\":\"Keterampilan\",\"diperoleh\":25,\"maksimum\":25,\"alasan\":\"Memenuhi seluruh 4 keterampilan yang disyaratkan lowongan.\"},{\"dimensi\":\"Pengalaman\",\"diperoleh\":10,\"maksimum\":10,\"alasan\":\"Pengalaman 2 tahun memenuhi syarat minimum 1 tahun.\"},{\"dimensi\":\"Pendidikan\",\"diperoleh\":5,\"maksimum\":5,\"alasan\":\"Pendidikan S1 memenuhi syarat minimum S1.\"},{\"dimensi\":\"Mode kerja\",\"diperoleh\":14,\"maksimum\":14,\"alasan\":\"Pelamar dan lowongan sama-sama memilih mode hybrid.\"},{\"dimensi\":\"Batas komute\",\"diperoleh\":12,\"maksimum\":12,\"alasan\":\"Estimasi komute 20 menit, masih di bawah atau sama dengan batas 45 menit.\"},{\"dimensi\":\"Jam produktif\",\"diperoleh\":10,\"maksimum\":10,\"alasan\":\"Jam produktif pelamar dan jam kerja lowongan sama-sama pagi.\"},{\"dimensi\":\"Tempo lingkungan\",\"diperoleh\":9,\"maksimum\":9,\"alasan\":\"Tempo lingkungan cocok penuh: kedua pihak sama-sama tenang.\"},{\"dimensi\":\"Toleransi lembur\",\"diperoleh\":8,\"maksimum\":8,\"alasan\":\"Toleransi lembur pelamar (jarang lembur) memenuhi atau melampaui harapan lowongan (jarang lembur).\"},{\"dimensi\":\"Gaya kerja\",\"diperoleh\":4,\"maksimum\":4,\"alasan\":\"Gaya kerja cocok penuh: kedua pihak sama-sama mandiri.\"},{\"dimensi\":\"Gaya komunikasi\",\"diperoleh\":3,\"maksimum\":3,\"alasan\":\"Gaya komunikasi cocok penuh: kedua pihak sama-sama tertulis.\"}]', '2026-12-04 15:00:00');
INSERT INTO `matches` (`id`, `candidate_id`, `job_id`, `match_score`, `score_breakdown`, `matched_at`) VALUES ('3', '3', '9', '100', '[{\"dimensi\":\"Keterampilan\",\"diperoleh\":25,\"maksimum\":25,\"alasan\":\"Memenuhi seluruh 6 keterampilan yang disyaratkan lowongan.\"},{\"dimensi\":\"Pengalaman\",\"diperoleh\":10,\"maksimum\":10,\"alasan\":\"Pengalaman 3 tahun memenuhi syarat minimum 2 tahun.\"},{\"dimensi\":\"Pendidikan\",\"diperoleh\":5,\"maksimum\":5,\"alasan\":\"Pendidikan S1 memenuhi syarat minimum S1.\"},{\"dimensi\":\"Mode kerja\",\"diperoleh\":14,\"maksimum\":14,\"alasan\":\"Pelamar dan lowongan sama-sama memilih mode WFH (jarak jauh penuh).\"},{\"dimensi\":\"Batas komute\",\"diperoleh\":12,\"maksimum\":12,\"alasan\":\"Lowongan sepenuhnya jarak jauh (WFH), sehingga waktu tempuh mendapat nilai penuh.\"},{\"dimensi\":\"Jam produktif\",\"diperoleh\":10,\"maksimum\":10,\"alasan\":\"Jam produktif pelamar dan jam kerja lowongan sama-sama fleksibel.\"},{\"dimensi\":\"Tempo lingkungan\",\"diperoleh\":9,\"maksimum\":9,\"alasan\":\"Tempo lingkungan cocok penuh: kedua pihak sama-sama dinamis.\"},{\"dimensi\":\"Toleransi lembur\",\"diperoleh\":8,\"maksimum\":8,\"alasan\":\"Toleransi lembur pelamar (sesekali lembur) memenuhi atau melampaui harapan lowongan (sesekali lembur).\"},{\"dimensi\":\"Gaya kerja\",\"diperoleh\":4,\"maksimum\":4,\"alasan\":\"Gaya kerja cocok penuh: kedua pihak sama-sama mandiri.\"},{\"dimensi\":\"Gaya komunikasi\",\"diperoleh\":3,\"maksimum\":3,\"alasan\":\"Gaya komunikasi cocok penuh: kedua pihak sama-sama tertulis.\"}]', '2026-12-05 15:00:00');
INSERT INTO `matches` (`id`, `candidate_id`, `job_id`, `match_score`, `score_breakdown`, `matched_at`) VALUES ('4', '4', '2', '100', '[{\"dimensi\":\"Keterampilan\",\"diperoleh\":25,\"maksimum\":25,\"alasan\":\"Memenuhi seluruh 5 keterampilan yang disyaratkan lowongan.\"},{\"dimensi\":\"Pengalaman\",\"diperoleh\":10,\"maksimum\":10,\"alasan\":\"Pengalaman 2 tahun memenuhi syarat minimum 1 tahun.\"},{\"dimensi\":\"Pendidikan\",\"diperoleh\":5,\"maksimum\":5,\"alasan\":\"Pendidikan S1 memenuhi syarat minimum S1.\"},{\"dimensi\":\"Mode kerja\",\"diperoleh\":14,\"maksimum\":14,\"alasan\":\"Pelamar dan lowongan sama-sama memilih mode hybrid.\"},{\"dimensi\":\"Batas komute\",\"diperoleh\":12,\"maksimum\":12,\"alasan\":\"Estimasi komute 20 menit, masih di bawah atau sama dengan batas 45 menit.\"},{\"dimensi\":\"Jam produktif\",\"diperoleh\":10,\"maksimum\":10,\"alasan\":\"Jam produktif pelamar dan jam kerja lowongan sama-sama siang.\"},{\"dimensi\":\"Tempo lingkungan\",\"diperoleh\":9,\"maksimum\":9,\"alasan\":\"Tempo lingkungan cocok penuh: kedua pihak sama-sama seimbang.\"},{\"dimensi\":\"Toleransi lembur\",\"diperoleh\":8,\"maksimum\":8,\"alasan\":\"Toleransi lembur pelamar (jarang lembur) memenuhi atau melampaui harapan lowongan (jarang lembur).\"},{\"dimensi\":\"Gaya kerja\",\"diperoleh\":4,\"maksimum\":4,\"alasan\":\"Gaya kerja cocok penuh: kedua pihak sama-sama kolaboratif.\"},{\"dimensi\":\"Gaya komunikasi\",\"diperoleh\":3,\"maksimum\":3,\"alasan\":\"Gaya komunikasi cocok penuh: kedua pihak sama-sama campuran.\"}]', '2026-12-06 15:00:00');
INSERT INTO `matches` (`id`, `candidate_id`, `job_id`, `match_score`, `score_breakdown`, `matched_at`) VALUES ('5', '5', '10', '100', '[{\"dimensi\":\"Keterampilan\",\"diperoleh\":25,\"maksimum\":25,\"alasan\":\"Memenuhi seluruh 5 keterampilan yang disyaratkan lowongan.\"},{\"dimensi\":\"Pengalaman\",\"diperoleh\":10,\"maksimum\":10,\"alasan\":\"Pengalaman 4 tahun memenuhi syarat minimum 3 tahun.\"},{\"dimensi\":\"Pendidikan\",\"diperoleh\":5,\"maksimum\":5,\"alasan\":\"Pendidikan S1 memenuhi syarat minimum S1.\"},{\"dimensi\":\"Mode kerja\",\"diperoleh\":14,\"maksimum\":14,\"alasan\":\"Pelamar dan lowongan sama-sama memilih mode WFH (jarak jauh penuh).\"},{\"dimensi\":\"Batas komute\",\"diperoleh\":12,\"maksimum\":12,\"alasan\":\"Lowongan sepenuhnya jarak jauh (WFH), sehingga waktu tempuh mendapat nilai penuh.\"},{\"dimensi\":\"Jam produktif\",\"diperoleh\":10,\"maksimum\":10,\"alasan\":\"Jam produktif pelamar dan jam kerja lowongan sama-sama fleksibel.\"},{\"dimensi\":\"Tempo lingkungan\",\"diperoleh\":9,\"maksimum\":9,\"alasan\":\"Tempo lingkungan cocok penuh: kedua pihak sama-sama dinamis.\"},{\"dimensi\":\"Toleransi lembur\",\"diperoleh\":8,\"maksimum\":8,\"alasan\":\"Toleransi lembur pelamar (sering lembur) memenuhi atau melampaui harapan lowongan (sering lembur).\"},{\"dimensi\":\"Gaya kerja\",\"diperoleh\":4,\"maksimum\":4,\"alasan\":\"Gaya kerja cocok penuh: kedua pihak sama-sama mandiri.\"},{\"dimensi\":\"Gaya komunikasi\",\"diperoleh\":3,\"maksimum\":3,\"alasan\":\"Gaya komunikasi cocok penuh: kedua pihak sama-sama tertulis.\"}]', '2026-12-07 15:00:00');
INSERT INTO `matches` (`id`, `candidate_id`, `job_id`, `match_score`, `score_breakdown`, `matched_at`) VALUES ('6', '6', '3', '100', '[{\"dimensi\":\"Keterampilan\",\"diperoleh\":25,\"maksimum\":25,\"alasan\":\"Memenuhi seluruh 4 keterampilan yang disyaratkan lowongan.\"},{\"dimensi\":\"Pengalaman\",\"diperoleh\":10,\"maksimum\":10,\"alasan\":\"Pengalaman 2 tahun memenuhi syarat minimum 1 tahun.\"},{\"dimensi\":\"Pendidikan\",\"diperoleh\":5,\"maksimum\":5,\"alasan\":\"Pendidikan S1 memenuhi syarat minimum S1.\"},{\"dimensi\":\"Mode kerja\",\"diperoleh\":14,\"maksimum\":14,\"alasan\":\"Pelamar dan lowongan sama-sama memilih mode hybrid.\"},{\"dimensi\":\"Batas komute\",\"diperoleh\":12,\"maksimum\":12,\"alasan\":\"Estimasi komute 45 menit, masih di bawah atau sama dengan batas 45 menit.\"},{\"dimensi\":\"Jam produktif\",\"diperoleh\":10,\"maksimum\":10,\"alasan\":\"Jam produktif pelamar dan jam kerja lowongan sama-sama siang.\"},{\"dimensi\":\"Tempo lingkungan\",\"diperoleh\":9,\"maksimum\":9,\"alasan\":\"Tempo lingkungan cocok penuh: kedua pihak sama-sama seimbang.\"},{\"dimensi\":\"Toleransi lembur\",\"diperoleh\":8,\"maksimum\":8,\"alasan\":\"Toleransi lembur pelamar (jarang lembur) memenuhi atau melampaui harapan lowongan (jarang lembur).\"},{\"dimensi\":\"Gaya kerja\",\"diperoleh\":4,\"maksimum\":4,\"alasan\":\"Gaya kerja cocok penuh: kedua pihak sama-sama campuran.\"},{\"dimensi\":\"Gaya komunikasi\",\"diperoleh\":3,\"maksimum\":3,\"alasan\":\"Gaya komunikasi cocok penuh: kedua pihak sama-sama campuran.\"}]', '2026-12-08 15:00:00');
INSERT INTO `matches` (`id`, `candidate_id`, `job_id`, `match_score`, `score_breakdown`, `matched_at`) VALUES ('7', '7', '4', '100', '[{\"dimensi\":\"Keterampilan\",\"diperoleh\":25,\"maksimum\":25,\"alasan\":\"Memenuhi seluruh 4 keterampilan yang disyaratkan lowongan.\"},{\"dimensi\":\"Pengalaman\",\"diperoleh\":10,\"maksimum\":10,\"alasan\":\"Pengalaman 1 tahun memenuhi syarat minimum 1 tahun.\"},{\"dimensi\":\"Pendidikan\",\"diperoleh\":5,\"maksimum\":5,\"alasan\":\"Pendidikan D3 memenuhi syarat minimum D3.\"},{\"dimensi\":\"Mode kerja\",\"diperoleh\":14,\"maksimum\":14,\"alasan\":\"Pelamar dan lowongan sama-sama memilih mode WFO (kantor penuh).\"},{\"dimensi\":\"Batas komute\",\"diperoleh\":12,\"maksimum\":12,\"alasan\":\"Estimasi komute 20 menit, masih di bawah atau sama dengan batas 30 menit.\"},{\"dimensi\":\"Jam produktif\",\"diperoleh\":10,\"maksimum\":10,\"alasan\":\"Jam produktif pelamar dan jam kerja lowongan sama-sama pagi.\"},{\"dimensi\":\"Tempo lingkungan\",\"diperoleh\":9,\"maksimum\":9,\"alasan\":\"Tempo lingkungan cocok penuh: kedua pihak sama-sama dinamis.\"},{\"dimensi\":\"Toleransi lembur\",\"diperoleh\":8,\"maksimum\":8,\"alasan\":\"Toleransi lembur pelamar (sesekali lembur) memenuhi atau melampaui harapan lowongan (sesekali lembur).\"},{\"dimensi\":\"Gaya kerja\",\"diperoleh\":4,\"maksimum\":4,\"alasan\":\"Gaya kerja cocok penuh: kedua pihak sama-sama kolaboratif.\"},{\"dimensi\":\"Gaya komunikasi\",\"diperoleh\":3,\"maksimum\":3,\"alasan\":\"Gaya komunikasi cocok penuh: kedua pihak sama-sama lisan.\"}]', '2026-12-09 15:00:00');
INSERT INTO `matches` (`id`, `candidate_id`, `job_id`, `match_score`, `score_breakdown`, `matched_at`) VALUES ('8', '9', '1', '89', '[{\"dimensi\":\"Keterampilan\",\"diperoleh\":20,\"maksimum\":25,\"alasan\":\"Memiliki 4 dari 5 keterampilan yang disyaratkan lowongan.\"},{\"dimensi\":\"Pengalaman\",\"diperoleh\":6,\"maksimum\":10,\"alasan\":\"Pengalaman 0 tahun hanya kurang 1 tahun dari syarat minimum 1 tahun.\"},{\"dimensi\":\"Pendidikan\",\"diperoleh\":5,\"maksimum\":5,\"alasan\":\"Pendidikan S1 memenuhi syarat minimum S1.\"},{\"dimensi\":\"Mode kerja\",\"diperoleh\":14,\"maksimum\":14,\"alasan\":\"Pelamar dan lowongan sama-sama memilih mode hybrid.\"},{\"dimensi\":\"Batas komute\",\"diperoleh\":12,\"maksimum\":12,\"alasan\":\"Estimasi komute 45 menit, masih di bawah atau sama dengan batas 45 menit.\"},{\"dimensi\":\"Jam produktif\",\"diperoleh\":10,\"maksimum\":10,\"alasan\":\"Jam produktif pelamar dan jam kerja lowongan sama-sama siang.\"},{\"dimensi\":\"Tempo lingkungan\",\"diperoleh\":9,\"maksimum\":9,\"alasan\":\"Tempo lingkungan cocok penuh: kedua pihak sama-sama seimbang.\"},{\"dimensi\":\"Toleransi lembur\",\"diperoleh\":8,\"maksimum\":8,\"alasan\":\"Toleransi lembur pelamar (sesekali lembur) memenuhi atau melampaui harapan lowongan (jarang lembur).\"},{\"dimensi\":\"Gaya kerja\",\"diperoleh\":2,\"maksimum\":4,\"alasan\":\"Gaya kerja cocok sebagian: pelamar campuran, sedangkan lowongan kolaboratif.\"},{\"dimensi\":\"Gaya komunikasi\",\"diperoleh\":3,\"maksimum\":3,\"alasan\":\"Gaya komunikasi cocok penuh: kedua pihak sama-sama campuran.\"}]', '2026-12-11 16:00:00');

-- --------------------------------------------------------
-- Table structure for `migrations`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) unsigned NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=71 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table `migrations`
INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES ('57', '2026-12-13-000001', 'App\\Database\\Migrations\\CreateUsersTable', 'default', 'App', '1797180259', '1');
INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES ('58', '2026-12-13-000002', 'App\\Database\\Migrations\\CreateCompaniesTable', 'default', 'App', '1797180259', '1');
INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES ('59', '2026-12-13-000003', 'App\\Database\\Migrations\\CreateCandidateProfilesTable', 'default', 'App', '1797180259', '1');
INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES ('60', '2026-12-13-000004', 'App\\Database\\Migrations\\CreateJobCategoriesTable', 'default', 'App', '1797180259', '1');
INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES ('61', '2026-12-13-000005', 'App\\Database\\Migrations\\CreateSkillsTable', 'default', 'App', '1797180259', '1');
INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES ('62', '2026-12-13-000006', 'App\\Database\\Migrations\\CreateJobsTable', 'default', 'App', '1797180259', '1');
INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES ('63', '2026-12-13-000007', 'App\\Database\\Migrations\\CreateCandidateSkillsTable', 'default', 'App', '1797180259', '1');
INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES ('64', '2026-12-13-000008', 'App\\Database\\Migrations\\CreateJobSkillsTable', 'default', 'App', '1797180259', '1');
INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES ('65', '2026-12-13-000009', 'App\\Database\\Migrations\\CreateCandidateInterestsTable', 'default', 'App', '1797180259', '1');
INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES ('66', '2026-12-13-000010', 'App\\Database\\Migrations\\CreateSwipesTable', 'default', 'App', '1797180259', '1');
INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES ('67', '2026-12-13-000011', 'App\\Database\\Migrations\\CreateMatchesTable', 'default', 'App', '1797180259', '1');
INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES ('68', '2026-12-13-000012', 'App\\Database\\Migrations\\CreateApplicationsTable', 'default', 'App', '1797180259', '1');
INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES ('69', '2026-12-13-000013', 'App\\Database\\Migrations\\CreateApplicationStatusLogsTable', 'default', 'App', '1797180259', '1');
INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES ('70', '2026-12-13-000014', 'App\\Database\\Migrations\\AddForeignKeys', 'default', 'App', '1797180260', '1');

-- --------------------------------------------------------
-- Table structure for `skills`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `skills`;
CREATE TABLE `skills` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(80) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_skills_name` (`name`),
  UNIQUE KEY `uq_skills_slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=41 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table `skills`
INSERT INTO `skills` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES ('1', 'PHP', 'php', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `skills` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES ('2', 'CodeIgniter 4', 'codeigniter-4', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `skills` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES ('3', 'Laravel', 'laravel', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `skills` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES ('4', 'MySQL', 'mysql', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `skills` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES ('5', 'PostgreSQL', 'postgresql', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `skills` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES ('6', 'JavaScript', 'javascript', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `skills` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES ('7', 'TypeScript', 'typescript', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `skills` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES ('8', 'HTML & CSS', 'html-css', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `skills` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES ('9', 'Bootstrap 5', 'bootstrap-5', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `skills` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES ('10', 'React', 'react', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `skills` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES ('11', 'Vue.js', 'vuejs', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `skills` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES ('12', 'Node.js', 'nodejs', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `skills` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES ('13', 'Python', 'python', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `skills` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES ('14', 'Django', 'django', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `skills` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES ('15', 'Go', 'go', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `skills` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES ('16', 'Java', 'java', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `skills` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES ('17', 'REST API', 'rest-api', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `skills` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES ('18', 'Git', 'git', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `skills` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES ('19', 'Docker', 'docker', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `skills` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES ('20', 'Linux', 'linux', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `skills` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES ('21', 'CI/CD', 'cicd', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `skills` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES ('22', 'Nginx', 'nginx', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `skills` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES ('23', 'AWS Dasar', 'aws-dasar', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `skills` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES ('24', 'Pengujian Unit', 'pengujian-unit', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `skills` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES ('25', 'Pengujian Otomatis', 'pengujian-otomatis', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `skills` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES ('26', 'Selenium', 'selenium', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `skills` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES ('27', 'SQL Analitik', 'sql-analitik', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `skills` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES ('28', 'Tableau', 'tableau', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `skills` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES ('29', 'Power BI', 'power-bi', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `skills` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES ('30', 'Excel Lanjutan', 'excel-lanjutan', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `skills` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES ('31', 'Machine Learning Dasar', 'machine-learning-dasar', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `skills` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES ('32', 'Figma', 'figma', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `skills` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES ('33', 'Wireframing', 'wireframing', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `skills` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES ('34', 'Prototipe UI', 'prototipe-ui', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `skills` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES ('35', 'Riset Pengguna', 'riset-pengguna', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `skills` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES ('36', 'Design System', 'design-system', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `skills` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES ('37', 'Scrum & Agile', 'scrum-agile', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `skills` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES ('38', 'Manajemen Proyek', 'manajemen-proyek', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `skills` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES ('39', 'SEO & SEM', 'seo-sem', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `skills` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES ('40', 'Penulisan Konten', 'penulisan-konten', '2026-12-13 23:44:20', '2026-12-13 23:44:20');

-- --------------------------------------------------------
-- Table structure for `swipes`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `swipes`;
CREATE TABLE `swipes` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `actor_role` enum('candidate','recruiter') NOT NULL,
  `candidate_id` int(10) unsigned NOT NULL,
  `job_id` int(10) unsigned NOT NULL,
  `direction` enum('right','left') NOT NULL,
  `score_snapshot` tinyint(3) unsigned NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_swipes_actor_candidate_job` (`actor_role`,`candidate_id`,`job_id`),
  KEY `idx_swipes_candidate_id` (`candidate_id`),
  KEY `idx_swipes_job_id` (`job_id`),
  KEY `idx_swipes_job_actor_dir` (`job_id`,`actor_role`,`direction`),
  CONSTRAINT `fk_swipes_candidate_id` FOREIGN KEY (`candidate_id`) REFERENCES `candidate_profiles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_swipes_job_id` FOREIGN KEY (`job_id`) REFERENCES `jobs` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table `swipes`
INSERT INTO `swipes` (`id`, `actor_role`, `candidate_id`, `job_id`, `direction`, `score_snapshot`, `created_at`) VALUES ('1', 'candidate', '1', '1', 'right', '100', '2026-12-03 10:00:00');
INSERT INTO `swipes` (`id`, `actor_role`, `candidate_id`, `job_id`, `direction`, `score_snapshot`, `created_at`) VALUES ('2', 'candidate', '2', '6', 'right', '100', '2026-12-04 10:00:00');
INSERT INTO `swipes` (`id`, `actor_role`, `candidate_id`, `job_id`, `direction`, `score_snapshot`, `created_at`) VALUES ('3', 'candidate', '3', '9', 'right', '100', '2026-12-05 10:00:00');
INSERT INTO `swipes` (`id`, `actor_role`, `candidate_id`, `job_id`, `direction`, `score_snapshot`, `created_at`) VALUES ('4', 'candidate', '4', '2', 'right', '100', '2026-12-06 10:00:00');
INSERT INTO `swipes` (`id`, `actor_role`, `candidate_id`, `job_id`, `direction`, `score_snapshot`, `created_at`) VALUES ('5', 'candidate', '5', '10', 'right', '100', '2026-12-07 10:00:00');
INSERT INTO `swipes` (`id`, `actor_role`, `candidate_id`, `job_id`, `direction`, `score_snapshot`, `created_at`) VALUES ('6', 'candidate', '6', '3', 'right', '100', '2026-12-08 10:00:00');
INSERT INTO `swipes` (`id`, `actor_role`, `candidate_id`, `job_id`, `direction`, `score_snapshot`, `created_at`) VALUES ('7', 'candidate', '7', '4', 'right', '100', '2026-12-09 10:00:00');
INSERT INTO `swipes` (`id`, `actor_role`, `candidate_id`, `job_id`, `direction`, `score_snapshot`, `created_at`) VALUES ('8', 'candidate', '9', '1', 'right', '89', '2026-12-11 10:00:00');
INSERT INTO `swipes` (`id`, `actor_role`, `candidate_id`, `job_id`, `direction`, `score_snapshot`, `created_at`) VALUES ('9', 'candidate', '1', '3', 'right', '79', '2026-12-11 14:00:00');
INSERT INTO `swipes` (`id`, `actor_role`, `candidate_id`, `job_id`, `direction`, `score_snapshot`, `created_at`) VALUES ('10', 'candidate', '1', '12', 'left', '61', '2026-12-11 14:10:00');
INSERT INTO `swipes` (`id`, `actor_role`, `candidate_id`, `job_id`, `direction`, `score_snapshot`, `created_at`) VALUES ('11', 'candidate', '8', '11', 'right', '94', '2026-12-11 15:00:00');
INSERT INTO `swipes` (`id`, `actor_role`, `candidate_id`, `job_id`, `direction`, `score_snapshot`, `created_at`) VALUES ('12', 'candidate', '10', '12', 'right', '100', '2026-12-12 09:00:00');
INSERT INTO `swipes` (`id`, `actor_role`, `candidate_id`, `job_id`, `direction`, `score_snapshot`, `created_at`) VALUES ('13', 'candidate', '11', '8', 'right', '100', '2026-12-12 10:00:00');
INSERT INTO `swipes` (`id`, `actor_role`, `candidate_id`, `job_id`, `direction`, `score_snapshot`, `created_at`) VALUES ('14', 'candidate', '12', '7', 'right', '100', '2026-12-12 11:00:00');
INSERT INTO `swipes` (`id`, `actor_role`, `candidate_id`, `job_id`, `direction`, `score_snapshot`, `created_at`) VALUES ('15', 'candidate', '13', '5', 'right', '100', '2026-12-12 12:00:00');
INSERT INTO `swipes` (`id`, `actor_role`, `candidate_id`, `job_id`, `direction`, `score_snapshot`, `created_at`) VALUES ('16', 'candidate', '9', '4', 'left', '62', '2026-12-12 13:00:00');
INSERT INTO `swipes` (`id`, `actor_role`, `candidate_id`, `job_id`, `direction`, `score_snapshot`, `created_at`) VALUES ('17', 'recruiter', '13', '1', 'left', '71', '2026-12-12 14:00:00');
INSERT INTO `swipes` (`id`, `actor_role`, `candidate_id`, `job_id`, `direction`, `score_snapshot`, `created_at`) VALUES ('18', 'recruiter', '1', '8', 'left', '47', '2026-12-12 14:30:00');
INSERT INTO `swipes` (`id`, `actor_role`, `candidate_id`, `job_id`, `direction`, `score_snapshot`, `created_at`) VALUES ('19', 'recruiter', '1', '1', 'right', '100', '2026-12-03 15:00:00');
INSERT INTO `swipes` (`id`, `actor_role`, `candidate_id`, `job_id`, `direction`, `score_snapshot`, `created_at`) VALUES ('20', 'recruiter', '2', '6', 'right', '100', '2026-12-04 15:00:00');
INSERT INTO `swipes` (`id`, `actor_role`, `candidate_id`, `job_id`, `direction`, `score_snapshot`, `created_at`) VALUES ('21', 'recruiter', '3', '9', 'right', '100', '2026-12-05 15:00:00');
INSERT INTO `swipes` (`id`, `actor_role`, `candidate_id`, `job_id`, `direction`, `score_snapshot`, `created_at`) VALUES ('22', 'recruiter', '4', '2', 'right', '100', '2026-12-06 15:00:00');
INSERT INTO `swipes` (`id`, `actor_role`, `candidate_id`, `job_id`, `direction`, `score_snapshot`, `created_at`) VALUES ('23', 'recruiter', '5', '10', 'right', '100', '2026-12-07 15:00:00');
INSERT INTO `swipes` (`id`, `actor_role`, `candidate_id`, `job_id`, `direction`, `score_snapshot`, `created_at`) VALUES ('24', 'recruiter', '6', '3', 'right', '100', '2026-12-08 15:00:00');
INSERT INTO `swipes` (`id`, `actor_role`, `candidate_id`, `job_id`, `direction`, `score_snapshot`, `created_at`) VALUES ('25', 'recruiter', '7', '4', 'right', '100', '2026-12-09 15:00:00');
INSERT INTO `swipes` (`id`, `actor_role`, `candidate_id`, `job_id`, `direction`, `score_snapshot`, `created_at`) VALUES ('26', 'recruiter', '9', '1', 'right', '89', '2026-12-11 16:00:00');

-- --------------------------------------------------------
-- Table structure for `users`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `company_id` int(10) unsigned DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('admin','recruiter','candidate') NOT NULL DEFAULT 'candidate',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_email` (`email`),
  KEY `idx_users_company_id` (`company_id`),
  KEY `idx_users_role` (`role`),
  CONSTRAINT `fk_users_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table `users`
INSERT INTO `users` (`id`, `company_id`, `name`, `email`, `password_hash`, `role`, `is_active`, `created_at`, `updated_at`) VALUES ('1', NULL, 'Admin JobConnect', 'admin@jobconnect.example', '$2y$10$U0iDigoX.1AYU7AL1menUuv1pZSlLEHvMLK5CzTZMkg9n5l0JoCFm', 'admin', '1', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `users` (`id`, `company_id`, `name`, `email`, `password_hash`, `role`, `is_active`, `created_at`, `updated_at`) VALUES ('2', '1', 'Rina Kartika', 'rekruter1@jobconnect.example', '$2y$10$U0iDigoX.1AYU7AL1menUuv1pZSlLEHvMLK5CzTZMkg9n5l0JoCFm', 'recruiter', '1', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `users` (`id`, `company_id`, `name`, `email`, `password_hash`, `role`, `is_active`, `created_at`, `updated_at`) VALUES ('3', '2', 'Budi Santoso', 'rekruter2@jobconnect.example', '$2y$10$U0iDigoX.1AYU7AL1menUuv1pZSlLEHvMLK5CzTZMkg9n5l0JoCFm', 'recruiter', '1', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `users` (`id`, `company_id`, `name`, `email`, `password_hash`, `role`, `is_active`, `created_at`, `updated_at`) VALUES ('4', '3', 'Dina Larasati', 'rekruter3@jobconnect.example', '$2y$10$U0iDigoX.1AYU7AL1menUuv1pZSlLEHvMLK5CzTZMkg9n5l0JoCFm', 'recruiter', '1', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `users` (`id`, `company_id`, `name`, `email`, `password_hash`, `role`, `is_active`, `created_at`, `updated_at`) VALUES ('5', '4', 'Hendra Wijaya', 'rekruter4@jobconnect.example', '$2y$10$U0iDigoX.1AYU7AL1menUuv1pZSlLEHvMLK5CzTZMkg9n5l0JoCFm', 'recruiter', '1', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `users` (`id`, `company_id`, `name`, `email`, `password_hash`, `role`, `is_active`, `created_at`, `updated_at`) VALUES ('6', NULL, 'Andi Pratama', 'pelamar1@jobconnect.example', '$2y$10$U0iDigoX.1AYU7AL1menUuv1pZSlLEHvMLK5CzTZMkg9n5l0JoCFm', 'candidate', '1', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `users` (`id`, `company_id`, `name`, `email`, `password_hash`, `role`, `is_active`, `created_at`, `updated_at`) VALUES ('7', NULL, 'Siti Rahmawati', 'pelamar2@jobconnect.example', '$2y$10$U0iDigoX.1AYU7AL1menUuv1pZSlLEHvMLK5CzTZMkg9n5l0JoCFm', 'candidate', '1', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `users` (`id`, `company_id`, `name`, `email`, `password_hash`, `role`, `is_active`, `created_at`, `updated_at`) VALUES ('8', NULL, 'Dimas Nugroho', 'pelamar3@jobconnect.example', '$2y$10$U0iDigoX.1AYU7AL1menUuv1pZSlLEHvMLK5CzTZMkg9n5l0JoCFm', 'candidate', '1', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `users` (`id`, `company_id`, `name`, `email`, `password_hash`, `role`, `is_active`, `created_at`, `updated_at`) VALUES ('9', NULL, 'Nadia Putri', 'pelamar4@jobconnect.example', '$2y$10$U0iDigoX.1AYU7AL1menUuv1pZSlLEHvMLK5CzTZMkg9n5l0JoCFm', 'candidate', '1', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `users` (`id`, `company_id`, `name`, `email`, `password_hash`, `role`, `is_active`, `created_at`, `updated_at`) VALUES ('10', NULL, 'Rizky Ramadhan', 'pelamar5@jobconnect.example', '$2y$10$U0iDigoX.1AYU7AL1menUuv1pZSlLEHvMLK5CzTZMkg9n5l0JoCFm', 'candidate', '1', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `users` (`id`, `company_id`, `name`, `email`, `password_hash`, `role`, `is_active`, `created_at`, `updated_at`) VALUES ('11', NULL, 'Ayu Wulandari', 'pelamar6@jobconnect.example', '$2y$10$U0iDigoX.1AYU7AL1menUuv1pZSlLEHvMLK5CzTZMkg9n5l0JoCFm', 'candidate', '1', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `users` (`id`, `company_id`, `name`, `email`, `password_hash`, `role`, `is_active`, `created_at`, `updated_at`) VALUES ('12', NULL, 'Fajar Hidayat', 'pelamar7@jobconnect.example', '$2y$10$U0iDigoX.1AYU7AL1menUuv1pZSlLEHvMLK5CzTZMkg9n5l0JoCFm', 'candidate', '1', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `users` (`id`, `company_id`, `name`, `email`, `password_hash`, `role`, `is_active`, `created_at`, `updated_at`) VALUES ('13', NULL, 'Lestari Kusuma', 'pelamar8@jobconnect.example', '$2y$10$U0iDigoX.1AYU7AL1menUuv1pZSlLEHvMLK5CzTZMkg9n5l0JoCFm', 'candidate', '1', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `users` (`id`, `company_id`, `name`, `email`, `password_hash`, `role`, `is_active`, `created_at`, `updated_at`) VALUES ('14', NULL, 'Bagus Setiawan', 'pelamar9@jobconnect.example', '$2y$10$U0iDigoX.1AYU7AL1menUuv1pZSlLEHvMLK5CzTZMkg9n5l0JoCFm', 'candidate', '1', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `users` (`id`, `company_id`, `name`, `email`, `password_hash`, `role`, `is_active`, `created_at`, `updated_at`) VALUES ('15', NULL, 'Clara Wijaya', 'pelamar10@jobconnect.example', '$2y$10$U0iDigoX.1AYU7AL1menUuv1pZSlLEHvMLK5CzTZMkg9n5l0JoCFm', 'candidate', '1', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `users` (`id`, `company_id`, `name`, `email`, `password_hash`, `role`, `is_active`, `created_at`, `updated_at`) VALUES ('16', NULL, 'Eko Prasetyo', 'pelamar11@jobconnect.example', '$2y$10$U0iDigoX.1AYU7AL1menUuv1pZSlLEHvMLK5CzTZMkg9n5l0JoCFm', 'candidate', '1', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `users` (`id`, `company_id`, `name`, `email`, `password_hash`, `role`, `is_active`, `created_at`, `updated_at`) VALUES ('17', NULL, 'Gita Permatasari', 'pelamar12@jobconnect.example', '$2y$10$U0iDigoX.1AYU7AL1menUuv1pZSlLEHvMLK5CzTZMkg9n5l0JoCFm', 'candidate', '1', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `users` (`id`, `company_id`, `name`, `email`, `password_hash`, `role`, `is_active`, `created_at`, `updated_at`) VALUES ('18', NULL, 'Ilham Mahendra', 'pelamar13@jobconnect.example', '$2y$10$U0iDigoX.1AYU7AL1menUuv1pZSlLEHvMLK5CzTZMkg9n5l0JoCFm', 'candidate', '1', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `users` (`id`, `company_id`, `name`, `email`, `password_hash`, `role`, `is_active`, `created_at`, `updated_at`) VALUES ('19', NULL, 'Joko Susilo', 'pelamar14@jobconnect.example', '$2y$10$U0iDigoX.1AYU7AL1menUuv1pZSlLEHvMLK5CzTZMkg9n5l0JoCFm', 'candidate', '1', '2026-12-13 23:44:20', '2026-12-13 23:44:20');
INSERT INTO `users` (`id`, `company_id`, `name`, `email`, `password_hash`, `role`, `is_active`, `created_at`, `updated_at`) VALUES ('20', NULL, 'Kartika Sari', 'pelamar15@jobconnect.example', '$2y$10$U0iDigoX.1AYU7AL1menUuv1pZSlLEHvMLK5CzTZMkg9n5l0JoCFm', 'candidate', '1', '2026-12-13 23:44:20', '2026-12-13 23:44:20');

SET FOREIGN_KEY_CHECKS = 1;
