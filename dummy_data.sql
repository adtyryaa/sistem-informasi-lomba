-- ============================================================================
-- DATA DUMMY LENGKAP 35 TABEL (MINIMAL 5 DATA PER TABEL)
-- Sistem Informasi Lomba Pendidikan Ilmu Komputer UPI Bandung (db_lomba_pikom)
-- ============================================================================
-- Petunjuk Import:
-- 1. Pastikan database `db_lomba_pikom` dan struktur tabel dari `database.sql`
--    sudah di-import terlebih dahulu di phpMyAdmin.
-- 2. Buka phpMyAdmin -> pilih database `db_lomba_pikom` -> tab Import ->
--    pilih file `dummy_data.sql` ini -> klik Import / Go.
--
-- Akun Login Dummy yang Tersedia setelah Import:
-- - Admin     : admin@pikom.upi.edu          | Password: Admin123!
-- - Mahasiswa : rizky.pratama@upi.edu        | Password: Password123!
--               nadia.putri@upi.edu          | Password: Password123!
--               farhan.akbar@upi.edu         | Password: Password123!
--               siti.nurhaliza@upi.edu       | Password: Password123!
--               bagas.saputra@upi.edu        | Password: Password123!
--               auliani.rahma@upi.edu        | Password: Password123!
-- - Dosen     : budi.santoso@upi.edu         | Password: Password123!
--               rina.marlina@upi.edu         | Password: Password123!
--               hendra.wijaya@upi.edu        | Password: Password123!
--               dewi.kartika@upi.edu         | Password: Password123!
--               arif.rahman@upi.edu          | Password: Password123!
-- ============================================================================

SET NAMES utf8mb4;
USE db_lomba_pikom;

-- 1. Tabel fakultas (6 data)
INSERT IGNORE INTO fakultas (id_fakultas, nama_fakultas, singkatan) VALUES
(1, 'Fakultas Pendidikan Matematika dan Ilmu Pengetahuan Alam', 'FPMIPA'),
(2, 'Fakultas Pendidikan Teknologi dan Kejuruan', 'FPTK'),
(3, 'Fakultas Pendidikan Ekonomi dan Bisnis', 'FPEB'),
(4, 'Fakultas Ilmu Pendidikan', 'FIP'),
(5, 'Fakultas Pendidikan Bahasa dan Sastra', 'FPBS'),
(6, 'Fakultas Pendidikan Seni dan Desain', 'FPSD');

-- 2. Tabel program_studi (6 data)
INSERT IGNORE INTO program_studi (id_prodi, id_fakultas, nama_prodi, jenjang) VALUES
(1, 1, 'Pendidikan Ilmu Komputer', 'S1'),
(2, 1, 'Ilmu Komputer', 'S1'),
(3, 1, 'Pendidikan Matematika', 'S1'),
(4, 2, 'Pendidikan Teknologi Informasi', 'S1'),
(5, 3, 'Bisnis Digital', 'S1'),
(6, 4, 'Teknologi Pendidikan', 'S1');

-- 3. Tabel peran (5 data)
INSERT IGNORE INTO peran (id_peran, nama_peran, keterangan) VALUES
(1, 'admin', 'Pengelola sistem'),
(2, 'mahasiswa', 'Pencari dan peserta lomba'),
(3, 'dosen', 'Dosen pembimbing'),
(4, 'pembina', 'Pembina kemahasiswaan program studi'),
(5, 'panitia', 'Panitia seleksi internal kampus');

-- 4. Tabel pengguna (13 data: 1 admin utama + 6 mahasiswa + 5 dosen + 1 pembina)
INSERT IGNORE INTO pengguna (id_peran, username, email, password_hash, status_aktif) VALUES
(1, 'admin', 'admin@pikom.upi.edu', '$2y$10$QlEyWjzvPOiBQrhexufzMeI8BP9nQRCQ5Kk4yQXpmHFKVSOY4lnXW', 1);

INSERT IGNORE INTO pengguna (id_pengguna, id_peran, username, email, password_hash, status_aktif) VALUES
(101, 2, 'rizkypratama', 'rizky.pratama@upi.edu', '$2y$10$1Y.GHw7GHAy0sbb16PBhD.5roDacPSd7dYlSLrwn2afw4IYCPdhlq', 1),
(102, 2, 'nadiaputri', 'nadia.putri@upi.edu', '$2y$10$1Y.GHw7GHAy0sbb16PBhD.5roDacPSd7dYlSLrwn2afw4IYCPdhlq', 1),
(103, 2, 'farhanakbar', 'farhan.akbar@upi.edu', '$2y$10$1Y.GHw7GHAy0sbb16PBhD.5roDacPSd7dYlSLrwn2afw4IYCPdhlq', 1),
(104, 2, 'sitinurhaliza', 'siti.nurhaliza@upi.edu', '$2y$10$1Y.GHw7GHAy0sbb16PBhD.5roDacPSd7dYlSLrwn2afw4IYCPdhlq', 1),
(105, 2, 'bagassaputra', 'bagas.saputra@upi.edu', '$2y$10$1Y.GHw7GHAy0sbb16PBhD.5roDacPSd7dYlSLrwn2afw4IYCPdhlq', 1),
(106, 2, 'aulianirahma', 'auliani.rahma@upi.edu', '$2y$10$1Y.GHw7GHAy0sbb16PBhD.5roDacPSd7dYlSLrwn2afw4IYCPdhlq', 1),
(107, 3, 'budisantoso', 'budi.santoso@upi.edu', '$2y$10$1Y.GHw7GHAy0sbb16PBhD.5roDacPSd7dYlSLrwn2afw4IYCPdhlq', 1),
(108, 3, 'rinamarlina', 'rina.marlina@upi.edu', '$2y$10$1Y.GHw7GHAy0sbb16PBhD.5roDacPSd7dYlSLrwn2afw4IYCPdhlq', 1),
(109, 3, 'hendrawijaya', 'hendra.wijaya@upi.edu', '$2y$10$1Y.GHw7GHAy0sbb16PBhD.5roDacPSd7dYlSLrwn2afw4IYCPdhlq', 1),
(110, 3, 'dewikartika', 'dewi.kartika@upi.edu', '$2y$10$1Y.GHw7GHAy0sbb16PBhD.5roDacPSd7dYlSLrwn2afw4IYCPdhlq', 1),
(111, 3, 'arifrahman', 'arif.rahman@upi.edu', '$2y$10$1Y.GHw7GHAy0sbb16PBhD.5roDacPSd7dYlSLrwn2afw4IYCPdhlq', 1),
(112, 1, 'adminprodi', 'admin.prodi@pikom.upi.edu', '$2y$10$QlEyWjzvPOiBQrhexufzMeI8BP9nQRCQ5Kk4yQXpmHFKVSOY4lnXW', 1);

-- 5. Tabel mahasiswa (6 data)
INSERT IGNORE INTO mahasiswa (nim, id_pengguna, id_prodi, nama_lengkap, angkatan, email, no_hp) VALUES
('2201101', 101, 1, 'Rizky Pratama Putra', 2022, 'rizky.pratama@upi.edu', '081223344501'),
('2201102', 102, 1, 'Nadia Putri Maharani', 2022, 'nadia.putri@upi.edu', '081223344502'),
('2301103', 103, 1, 'Farhan Akbar Nugraha', 2023, 'farhan.akbar@upi.edu', '081223344503'),
('2301104', 104, 1, 'Siti Nurhaliza Zahra', 2023, 'siti.nurhaliza@upi.edu', '081223344504'),
('2401105', 105, 1, 'Bagas Saputra Ramadhan', 2024, 'bagas.saputra@upi.edu', '081223344505'),
('2401106', 106, 2, 'Auliani Rahma Fauziah', 2024, 'auliani.rahma@upi.edu', '081223344506');

-- 6. Tabel dosen (5 data)
INSERT IGNORE INTO dosen (nip, id_pengguna, id_prodi, nama_lengkap, email, bidang_keahlian) VALUES
('198501102010121001', 107, 1, 'Dr. Budi Santoso, M.Kom.', 'budi.santoso@upi.edu', 'Algoritma & Pemrograman Kompetitif'),
('198704152012122002', 108, 1, 'Rina Marlina, S.Kom., M.T.', 'rina.marlina@upi.edu', 'Interaksi Manusia dan Komputer (UI/UX)'),
('198907202015041003', 109, 1, 'Hendra Wijaya, M.Cs.', 'hendra.wijaya@upi.edu', 'Kecerdasan Buatan & Sains Data'),
('199011052018032004', 110, 1, 'Dewi Kartika Sari, M.Pd., M.Kom.', 'dewi.kartika@upi.edu', 'Media Pembelajaran & Game Edukasi'),
('199208252019031005', 111, 1, 'Arif Rahman Hakim, S.T., M.Kom.', 'arif.rahman@upi.edu', 'Keamanan Jaringan & Sistem Terdistribusi');

-- 7. Tabel keahlian (6 data)
INSERT IGNORE INTO keahlian (id_keahlian, nama_keahlian, kategori_keahlian) VALUES
(101, 'Competitive Programming (C++/Python)', 'Pemrograman'),
(102, 'UI/UX Research & Figma Prototyping', 'Desain Produk'),
(103, 'Full-Stack Web Development', 'Rekayasa Perangkat Lunak'),
(104, 'Machine Learning & Data Analytics', 'Sains Data'),
(105, 'Unity / Godot Game Development', 'Pengembangan Game'),
(106, 'Penulisan Karya Tulis Ilmiah & Riset', 'Akademik');

-- 8. Tabel penyelenggara (6 data)
INSERT IGNORE INTO penyelenggara (id_penyelenggara, nama_penyelenggara, jenis_instansi, website, kontak) VALUES
(101, 'Balai Pengembangan Talenta Indonesia (BPTI) Kemendikbudristek', 'Kementerian / Pemerintah', 'https://pusatprestasinasional.kemdikbud.go.id', 'puspresnas@kemdikbud.go.id'),
(102, 'Kementerian Komunikasi dan Digital (Komdigi)', 'Kementerian / Pemerintah', 'https://digitalent.komdigi.go.id', 'humas@komdigi.go.id'),
(103, 'Keluarga Mahasiswa Komputer (KEMAKOM) FPMIPA UPI', 'Organisasi Kemahasiswaan', 'https://kemakom.org', 'dinamik@kemakom.org'),
(104, 'IEEE Indonesia Section Student Activities', 'Asosiasi Internasional', 'https://ieee.id', 'sac@ieee.id'),
(105, 'Asosiasi Pendidikan Tinggi Informatika dan Komputer (APTIKOM)', 'Asosiasi Profesi', 'https://aptikom.org', 'sekretariat@aptikom.org'),
(106, 'Badan Siber dan Sandi Negara (BSSN)', 'Lembaga Pemerintah', 'https://bssn.go.id', 'cyberjawara@bssn.go.id');

-- 9. Tabel kategori_lomba (6 data)
INSERT IGNORE INTO kategori_lomba (id_kategori, nama_kategori) VALUES
(1, 'Pemrograman'),
(2, 'UI/UX Design'),
(3, 'Game Development'),
(4, 'Karya Tulis Ilmiah'),
(5, 'Data Science'),
(6, 'Keamanan Siber (CTF)');

-- 10. Tabel tingkat_lomba (5 data)
INSERT IGNORE INTO tingkat_lomba (id_tingkat, nama_tingkat) VALUES
(1, 'Internal'),
(2, 'Regional'),
(3, 'Nasional'),
(4, 'Internasional'),
(5, 'Antar Universitas');

-- 11. Tabel bidang_keilmuan (6 data)
INSERT IGNORE INTO bidang_keilmuan (id_bidang, nama_bidang) VALUES
(101, 'Algoritma dan Struktur Data'),
(102, 'Rekayasa Perangkat Lunak'),
(103, 'Kecerdasan Buatan dan Pembelajaran Mesin'),
(104, 'Interaksi Manusia dan Komputer'),
(105, 'Keamanan Informasi dan Jaringan'),
(106, 'Teknologi dan Media Pembelajaran Komputer');

-- 12. Tabel lokasi (6 data)
INSERT IGNORE INTO lokasi (id_lokasi, nama_tempat, kota, mode_pelaksanaan) VALUES
(101, 'Portal Kompetisi Puspresnas & Zoom Cloud', 'Jakarta', 'Online'),
(102, 'Auditorium FPMIPA JICA Universitas Pendidikan Indonesia', 'Bandung', 'Offline'),
(103, 'Gedung Achmad Sanusi UPI & Platform Daring', 'Bandung', 'Hybrid'),
(104, 'Graha Sabha Pramana Universitas Gadjah Mada', 'Yogyakarta', 'Hybrid'),
(105, 'Convention Hall Kampus ITS Sukolilo', 'Surabaya', 'Offline'),
(106, 'Arena Lab Siber BSSN Sawangan', 'Depok', 'Hybrid');

-- 13. Tabel lomba (6 data)
INSERT IGNORE INTO lomba (
    id_lomba, id_penyelenggara, id_kategori, id_tingkat, id_lokasi,
    nama_lomba, deskripsi, biaya_pendaftaran, jenis_peserta, maks_anggota_tim,
    status_lomba, tanggal_dibuka, tanggal_tutup
) VALUES
(
    101, 101, 1, 3, 104,
    'GEMASTIK Divisi Pemrograman (Competitive Programming)',
    'Pagelaran Mahasiswa Nasional Bidang Teknologi Informasi dan Komunikasi divisi Pemrograman menguji kemampuan penyelesaian masalah algoritmik, struktur data, dan efisiensi komputasi secara beregu bagi mahasiswa seluruh Indonesia.',
    0.00, 'Tim', 3, 'Dibuka', '2026-12-01', '2027-01-25'
),
(
    102, 101, 2, 3, 104,
    'GEMASTIK Divisi Desain Pengalaman Pengguna (UX Design)',
    'Kompetisi perancangan solusi produk digital berbasis riset pengguna (User-Centered Design) untuk menjawab permasalahan pendidikan inklusif dan transformasi layanan publik di Indonesia.',
    0.00, 'Tim', 3, 'Dibuka', '2026-12-01', '2027-01-28'
),
(
    103, 103, 3, 3, 103,
    'DINAMIK UPI — Kompetisi Game Edukasi Nusantara',
    'Ajang tahunan Pendidikan Ilmu Komputer UPI untuk merancang dan mengembangkan prototipe game pembelajaran interaktif yang kreatif, edukatif, dan menyenangkan bagi siswa sekolah menengah.',
    75000.00, 'Tim', 4, 'Dibuka', '2026-12-05', '2027-02-10'
),
(
    104, 105, 4, 3, 102,
    'Lomba Karya Tulis Ilmiah Nasional Inovasi EdTech',
    'Kompetisi penulisan gagasan ilmiah dan hasil riset terapan mahasiswa terkait pemanfaatan teknologi informasi dalam meningkatkan mutu pembelajaran di era kecerdasan buatan.',
    50000.00, 'Individu/Tim', 3, 'Dibuka', '2026-12-10', '2027-02-15'
),
(
    105, 104, 5, 4, 101,
    'IEEE International Student Data Science & AI Challenge',
    'Kompetisi analisis big data dan pemodelan prediktif tingkat internasional untuk memprediksi efisiensi energi dan keberlanjutan lingkungan perkotaan berbasis dataset terbuka.',
    100000.00, 'Tim', 3, 'Ditutup', '2026-10-01', '2026-11-30'
),
(
    106, 106, 6, 3, 106,
    'Cyber Jawara University Capture The Flag (CTF)',
    'Kompetisi keamanan siber nasional kategori mahasiswa yang menguji ketangkasan analisis celah keamanan Web Exploitation, Cryptography, Reverse Engineering, dan Digital Forensics.',
    0.00, 'Tim', 3, 'Selesai', '2026-09-01', '2026-10-20'
);

-- 14. Tabel tahapan_lomba (10 data)
INSERT IGNORE INTO tahapan_lomba (id_tahapan, id_lomba, nama_tahapan, tanggal_mulai, tanggal_selesai, urutan) VALUES
(101, 101, 'Pendaftaran & Verifikasi Perguruan Tinggi', '2026-12-01', '2027-01-25', 1),
(102, 101, 'Babak Penyisihan Daring', '2027-02-02', '2027-02-03', 2),
(103, 101, 'Babak Final Luring Nasional', '2027-03-10', '2027-03-12', 3),
(104, 102, 'Pendaftaran & Unggah Proposal UX', '2026-12-01', '2027-01-28', 1),
(105, 102, 'Penilaian Prototipe & Video Demo', '2027-02-05', '2027-02-20', 2),
(106, 103, 'Pendaftaran & Pengumpulan Game Design Document', '2026-12-05', '2027-02-10', 1),
(107, 103, 'Exhibition & Presentasi Finalis di UPI', '2027-03-01', '2027-03-02', 2),
(108, 104, 'Batas Pengumpulan Full Paper KTI', '2026-12-10', '2027-02-15', 1),
(109, 105, 'Babak Leaderboard Model Machine Learning', '2026-12-01', '2026-12-15', 1),
(110, 106, 'Babak Final Jeopardy & Attack-Defense CTF', '2026-11-10', '2026-11-12', 1);

-- 15. Tabel link_pendaftaran (6 data)
INSERT IGNORE INTO link_pendaftaran (id_link, id_lomba, url, jenis_link, keterangan) VALUES
(101, 101, 'https://pusatprestasinasional.kemdikbud.go.id', 'Portal Resmi', 'Portal Pendaftaran Resmi GEMASTIK Puspresnas'),
(102, 102, 'https://pusatprestasinasional.kemdikbud.go.id', 'Buku Panduan', 'Unduh Buku Panduan Divisi UX Design'),
(103, 103, 'https://kemakom.org/dinamik', 'Website Lomba', 'Halaman Resmi Pendaftaran DINAMIK FPMIPA UPI'),
(104, 104, 'https://aptikom.org/lkti-edtech', 'Template Paper', 'Unduh Template Karya Tulis Ilmiah IEEE/APTIKOM'),
(105, 105, 'https://ieee.id/datachallenge', 'Dataset & Portal', 'Halaman Unduh Dataset & Pengumpulan Model'),
(106, 106, 'https://bssn.go.id/cyberjawara', 'Arsip Hasil', 'Pengumuman Resmi Pemenang Cyber Jawara');

-- 16. Tabel persyaratan_lomba (10 data)
INSERT IGNORE INTO persyaratan_lomba (id_syarat, id_lomba, deskripsi_syarat) VALUES
(101, 101, 'Mahasiswa aktif S1/D3/D4 yang terdaftar resmi pada PDDikti.'),
(102, 101, 'Satu tim terdiri dari maksimal 3 mahasiswa dari perguruan tinggi yang sama.'),
(103, 102, 'Karya desain UX bersifat orisinal dan belum pernah memenangkan juara 1 tingkat nasional.'),
(104, 102, 'Menyertakan tautan prototipe interaktif Figma dan laporan riset pengguna (PDF).'),
(105, 103, 'Game wajib memuat unsur edukasi kurikulum sekolah menengah atau literasi digital.'),
(106, 103, 'Melampirkan Kartu Tanda Mahasiswa (KTM) aktif seluruh anggota tim.'),
(107, 104, 'Naskah ditulis sesuai format ilmiah 10-15 halaman dengan tingkat kemiripan maksimal 20%.'),
(108, 105, 'Peserta wajib menyertakan source code notebook (Python/R) yang dapat direproduksi.'),
(109, 106, 'Dilarang melakukan serangan DDoS atau merusak infrastruktur server kompetisi CTF.'),
(110, 106, 'Setiap peserta hanya diperbolehkan bergabung dalam satu tim pada tahun kompetisi yang sama.');

-- 17. Tabel hadiah_lomba (6 data)
INSERT IGNORE INTO hadiah_lomba (id_hadiah, id_lomba, peringkat, bentuk_hadiah, nilai_hadiah) VALUES
(101, 101, 'Juara 1', 'Medali Emas, Sertifikat Nasional & Uang Pembinaan', 12000000.00),
(102, 101, 'Juara 2', 'Medali Perak, Sertifikat Nasional & Uang Pembinaan', 9000000.00),
(103, 102, 'Juara 1', 'Medali Emas, Sertifikat Nasional & Uang Pembinaan', 12000000.00),
(104, 103, 'Juara 1', 'Trofi DINAMIK UPI, Sertifikat & Uang Pembinaan', 5000000.00),
(105, 104, 'Juara 1', 'Piagam Penghargaan, Publikasi Jurnal & Uang Pembinaan', 4000000.00),
(106, 106, 'Juara 1', 'Trofi Cyber Jawara BSSN & Uang Pembinaan', 15000000.00);

-- 18. Tabel juri (5 data)
INSERT IGNORE INTO juri (id_juri, nama_juri, instansi, bidang_keahlian) VALUES
(101, 'Prof. Dr. Ing. Hendro Subagyo', 'BRIN / Komite Nasional GEMASTIK', 'Algoritma & Komputasi Kinerja Tinggi'),
(102, 'Clarissa Widjaja, M.Des.', 'Asosiasi UX Indonesia', 'Product Design & Human-Computer Interaction'),
(103, 'Dimas Prasetyo, S.Kom., M.T.', 'Agate Academy Bandung', 'Game Mechanics & Interactive Media'),
(104, 'Dr. Rahmat Hidayat, M.Sc.', 'IEEE Indonesia Section', 'Artificial Intelligence & Big Data'),
(105, 'Komisaris Siber Pratama Putra, M.T.I.', 'Badan Siber dan Sandi Negara', 'Offensive Security & Digital Forensics');

-- 19. Tabel pengumuman (5 data)
INSERT IGNORE INTO pengumuman (id_pengumuman, id_lomba, id_pengguna, judul, isi, tanggal_terbit) VALUES
(101, 101, 112, 'Pembukaan Seleksi Internal GEMASTIK PIK UPI', 'Mahasiswa yang berminat mengikuti GEMASTIK wajib mendaftar melalui portal ini agar terdata dalam kuota kontingen universitas.', '2026-12-02 09:00:00'),
(102, 102, 112, 'Klinik Pembinaan Proposal UX Design', 'Program studi mengadakan sesi review draf proposal UX bersama dosen pembimbing setiap hari Kamis pukul 15.30 WIB di Lab Komputer.', '2026-12-06 13:30:00'),
(103, 103, 112, 'Diskon Biaya Pendaftaran Tim Internal UPI', 'Khusus mahasiswa FPMIPA UPI tersedia kuota subsidi registrasi untuk 5 tim pertama yang lolos verifikasi berkas.', '2026-12-08 10:15:00'),
(104, 104, 112, 'Sosialisasi Penulisan LKTI EdTech Nasional', 'Silakan unduh template karya tulis terbaru melalui tautan resmi pada halaman detail lomba sebelum menyusun abstrak.', '2026-12-11 14:00:00'),
(105, 106, 112, 'Selamat kepada Tim Siber Siliwangi PIK UPI!', 'Apresiasi setinggi-tingginya kepada tim mahasiswa PIK UPI atas pencapaian membanggakan pada babak final Cyber Jawara.', '2026-11-15 16:00:00');

-- 20. Tabel usulan_lomba (5 data)
INSERT IGNORE INTO usulan_lomba (id_usulan, nim, id_verifikator, nama_lomba_usulan, link_sumber, status_usulan, tanggal_usulan) VALUES
(101, '2201101', 112, 'Compfest UI — Competitive Programming Contest', 'https://compfest.id', 'Disetujui', '2026-12-03 10:20:00'),
(102, '2201102', 112, 'Arkavidia ITB — UXvidia Design Competition', 'https://arkavidia.id', 'Disetujui', '2026-12-05 14:10:00'),
(103, '2301103', NULL, 'Google Solution Challenge Global Student Hackathon', 'https://developers.google.com/community/gdsc-solution-challenge', 'Menunggu', '2026-12-12 19:45:00'),
(104, '2301104', NULL, 'Olivia — Olimpiade Vokasi & Inovasi Web Nasional', 'https://olivia.kemdikbud.go.id', 'Menunggu', '2026-12-14 08:30:00'),
(105, '2401105', 112, 'Turnamen E-Sport Umum Non-Akademik', 'https://example.com/turnamen-umum', 'Ditolak', '2026-12-09 21:00:00');

-- 21. Tabel pengingat (5 data)
INSERT IGNORE INTO pengingat (id_pengingat, id_pengguna, id_tahapan, waktu_pengingat, status_kirim) VALUES
(101, 101, 101, '2027-01-20 08:00:00', 'Menunggu'),
(102, 102, 104, '2027-01-24 08:00:00', 'Menunggu'),
(103, 103, 106, '2027-02-05 09:00:00', 'Menunggu'),
(104, 104, 108, '2027-02-10 07:30:00', 'Menunggu'),
(105, 105, 110, '2026-11-09 08:00:00', 'Terkirim');

-- 22. Tabel tim (6 data)
INSERT IGNORE INTO tim (id_tim, nama_tim, tanggal_dibentuk, nim_ketua) VALUES
(101, 'Garuda Kode UPI', '2026-12-02', '2201101'),
(102, 'Pikom UX Studio', '2026-12-03', '2201102'),
(103, 'EduGame Nusantara', '2026-12-06', '2301103'),
(104, 'Cendekia EdTech Riset', '2026-12-11', '2301104'),
(105, 'DataVision Isola', '2026-10-05', '2401105'),
(106, 'Siber Siliwangi', '2026-09-05', '2401106');

-- 23. Tabel status_pendaftaran (5 data)
INSERT IGNORE INTO status_pendaftaran (id_status, nama_status) VALUES
(1, 'Menunggu Verifikasi'),
(2, 'Diterima'),
(3, 'Ditolak'),
(4, 'Selesai'),
(5, 'Revisi Berkas');

-- 24. Tabel pendaftaran (6 data)
INSERT IGNORE INTO pendaftaran (id_pendaftaran, id_lomba, id_tim, nim_pendaftar, id_status, tanggal_daftar, catatan) VALUES
(101, 101, 101, '2201101', 2, '2026-12-04 11:15:00', 'Berkas KTM lengkap. Tim Garuda Kode siap mengikuti seleksi internal divisi Pemrograman.'),
(102, 102, 102, '2201102', 2, '2026-12-06 15:20:00', 'Proposal awal sudah direview dosen pembimbing UI/UX. Disetujui mewakili prodi.'),
(103, 103, 103, '2301103', 1, '2026-12-15 10:05:00', 'Mengajukan tim EduGame Nusantara beranggotakan 3 mahasiswa angkatan 2023.'),
(104, 104, 104, '2301104', 5, '2026-12-14 16:40:00', 'Mohon perbarui lampiran surat pernyataan orisinalitas karya sebelum tanggal penutupan.'),
(105, 105, 105, '2401105', 4, '2026-10-12 09:30:00', 'Telah menyelesaikan seluruh rangkaian kompetisi Data Science tingkat internasional.'),
(106, 106, 106, '2401106', 4, '2026-09-10 13:50:00', 'Tim Siber Siliwangi telah menuntaskan babak final nasional Cyber Jawara.');

-- 25. Tabel jenis_dokumen (5 data)
INSERT IGNORE INTO jenis_dokumen (id_jenis_dokumen, nama_jenis, wajib) VALUES
(1, 'Kartu Tanda Mahasiswa', 1),
(2, 'Bukti Karya/Portofolio', 0),
(3, 'Surat Pernyataan', 0),
(4, 'Proposal Karya Lomba', 1),
(5, 'Surat Tugas Program Studi', 0);

-- 26. Tabel dokumen_pendaftaran (6 data)
INSERT IGNORE INTO dokumen_pendaftaran (id_dokumen, id_pendaftaran, id_jenis_dokumen, nama_file, lokasi_file, tanggal_unggah) VALUES
(101, 101, 1, 'ktm_tim_garuda_kode.pdf', 'uploads/dokumen/ktm_tim_garuda_kode.pdf', '2026-12-04 11:16:00'),
(102, 102, 4, 'proposal_ux_inklusif_pikom.pdf', 'uploads/dokumen/proposal_ux_inklusif_pikom.pdf', '2026-12-06 15:22:00'),
(103, 103, 4, 'gdd_edugame_nusantara.pdf', 'uploads/dokumen/gdd_edugame_nusantara.pdf', '2026-12-15 10:08:00'),
(104, 104, 3, 'surat_orisinalitas_cendekia.pdf', 'uploads/dokumen/surat_orisinalitas_cendekia.pdf', '2026-12-14 16:42:00'),
(105, 105, 2, 'portofolio_model_datavision.pdf', 'uploads/dokumen/portofolio_model_datavision.pdf', '2026-10-12 09:35:00'),
(106, 106, 5, 'surat_tugas_siber_siliwangi.pdf', 'uploads/dokumen/surat_tugas_siber_siliwangi.pdf', '2026-09-10 13:55:00');

-- 27. Tabel hasil_lomba (5 data — setiap id_pendaftaran unik karena relasi 1:1)
INSERT IGNORE INTO hasil_lomba (id_hasil, id_pendaftaran, peringkat, nilai_akhir, tanggal_hasil) VALUES
(101, 106, 'Juara 2 Nasional', 92.50, '2026-11-14'),
(102, 105, 'Finalis Top 10 Internasional', 88.75, '2026-12-16'),
(103, 101, 'Lolos Seleksi Kontingen Kampus', 90.00, '2026-12-15'),
(104, 102, 'Lolos Seleksi Proposal Internal', 91.20, '2026-12-15'),
(105, 104, 'Tahap Evaluasi Abstrak', 85.40, '2026-12-16');

-- 28. Tabel sertifikat (5 data)
INSERT IGNORE INTO sertifikat (id_sertifikat, id_hasil, nomor_sertifikat, tanggal_terbit, berkas) VALUES
(101, 101, 'SERT/BSSN/CJ-2026/002', '2026-11-20', 'uploads/sertifikat/sertifikat_cyber_jawara_juara2.pdf'),
(102, 102, 'CERT/IEEE-DS/2026/108', '2026-12-17', 'uploads/sertifikat/sertifikat_ieee_finalis.pdf'),
(103, 103, 'SK/UPI-FPMIPA/GEM/2026/011', '2026-12-16', 'uploads/sertifikat/sk_kontingen_garuda_kode.pdf'),
(104, 104, 'SK/UPI-FPMIPA/GEM/2026/012', '2026-12-16', 'uploads/sertifikat/sk_kontingen_pikom_ux.pdf'),
(105, 105, 'SERT/APTIKOM/LKTI/2026/045', '2026-12-17', 'uploads/sertifikat/bukti_peserta_lkti_edtech.pdf');

-- 29. Tabel ulasan_lomba (6 data — rating 1 s.d. 5)
INSERT IGNORE INTO ulasan_lomba (id_ulasan, id_lomba, nim, rating, komentar, tanggal_ulasan) VALUES
(101, 101, '2201101', 5, 'Soal-soal pemrogramannya sangat menantang dan melatih kerja sama strategi algoritma tim.', '2026-12-10 18:00:00'),
(102, 102, '2201102', 5, 'Tema inklusivitas pendidikannya sangat relevan dengan bidang keilmuan kita di Pendidikan Ilmu Komputer.', '2026-12-11 19:20:00'),
(103, 103, '2301103', 5, 'Panduan teknis Game Design Document sangat jelas dan panitia responsif menjawab pertanyaan peserta.', '2026-12-15 20:10:00'),
(104, 104, '2301104', 4, 'Topik karya tulisnya menarik dan memberikan kesempatan publikasi artikel ilmiah mahasiswa.', '2026-12-15 21:00:00'),
(105, 105, '2401105', 4, 'Pengalaman berkompetisi dengan dataset skala besar yang sangat bermanfaat untuk portofolio Data Science.', '2026-12-16 14:30:00'),
(106, 106, '2401106', 5, 'Infrastruktur server CTF stabil dan variasi soal forensik maupun web exploitation sangat berbobot!', '2026-11-18 16:45:00');

-- ============================================================================
-- ENAM TABEL PENGHUBUNG RELASI MANY-TO-MANY (M:N)
-- ============================================================================

-- 30. Tabel anggota_tim (8 data)
INSERT IGNORE INTO anggota_tim (id_tim, nim, peran_tim, tanggal_bergabung) VALUES
(101, '2201101', 'Ketua Tim & Competitive Programmer', '2026-12-02'),
(101, '2301103', 'Algorithmic Solver', '2026-12-02'),
(102, '2201102', 'Ketua Tim & UX Researcher', '2026-12-03'),
(102, '2301104', 'UI Designer & Prototyper', '2026-12-03'),
(103, '2301103', 'Ketua Tim & Lead Game Programmer', '2026-12-06'),
(103, '2401105', 'Game Level & Asset Designer', '2026-12-06'),
(105, '2401105', 'Ketua Tim & Data Engineer', '2026-10-05'),
(106, '2401106', 'Ketua Tim & Security Analyst', '2026-09-05');

-- 31. Tabel dosen_tim (6 data)
INSERT IGNORE INTO dosen_tim (nip, id_tim, tanggal_mulai) VALUES
('198501102010121001', 101, '2026-12-03'),
('198704152012122002', 102, '2026-12-04'),
('199011052018032004', 103, '2026-12-07'),
('199011052018032004', 104, '2026-12-12'),
('198907202015041003', 105, '2026-10-06'),
('199208252019031005', 106, '2026-09-06');

-- 32. Tabel lomba_bidang (6 data)
INSERT IGNORE INTO lomba_bidang (id_lomba, id_bidang) VALUES
(101, 101),
(102, 104),
(103, 106),
(104, 106),
(105, 103),
(106, 105);

-- 33. Tabel lomba_juri (6 data)
INSERT IGNORE INTO lomba_juri (id_lomba, id_juri, peran_juri) VALUES
(101, 101, 'Ketua Dewan Juri Pemrograman'),
(102, 102, 'Juri Utama Riset & Prototipe UX'),
(103, 103, 'Juri Gameplay & Inovasi Edukasi'),
(104, 104, 'Reviewer Naskah Karya Ilmiah'),
(105, 104, 'Evaluator Akurasi Model AI'),
(106, 105, 'Koordinator Juri Keamanan Siber');

-- 34. Tabel mahasiswa_keahlian (6 data)
INSERT IGNORE INTO mahasiswa_keahlian (nim, id_keahlian, tingkat_kemahiran) VALUES
('2201101', 101, 'Mahir'),
('2201102', 102, 'Mahir'),
('2301103', 105, 'Menengah'),
('2301104', 106, 'Mahir'),
('2401105', 104, 'Menengah'),
('2401106', 103, 'Mahir');

-- 35. Tabel simpan_lomba (6 data)
INSERT IGNORE INTO simpan_lomba (id_pengguna, id_lomba, tanggal_simpan) VALUES
(101, 101, '2026-12-02 20:00:00'),
(102, 102, '2026-12-03 21:15:00'),
(103, 103, '2026-12-06 19:30:00'),
(104, 104, '2026-12-11 08:45:00'),
(105, 101, '2026-12-12 10:00:00'),
(106, 102, '2026-12-13 16:20:00');
