CREATE DATABASE IF NOT EXISTS db_lomba_pikom CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_lomba_pikom;

CREATE TABLE fakultas (
 id_fakultas INT AUTO_INCREMENT PRIMARY KEY, nama_fakultas VARCHAR(120) NOT NULL, singkatan VARCHAR(20)
);
CREATE TABLE program_studi (
 id_prodi INT AUTO_INCREMENT PRIMARY KEY, id_fakultas INT NOT NULL, nama_prodi VARCHAR(150) NOT NULL, jenjang VARCHAR(20),
 FOREIGN KEY (id_fakultas) REFERENCES fakultas(id_fakultas)
);
CREATE TABLE peran (
 id_peran INT AUTO_INCREMENT PRIMARY KEY, nama_peran VARCHAR(30) NOT NULL UNIQUE, keterangan VARCHAR(255)
);
CREATE TABLE pengguna (
 id_pengguna INT AUTO_INCREMENT PRIMARY KEY, id_peran INT NOT NULL, username VARCHAR(50) NOT NULL UNIQUE,
 email VARCHAR(120) NOT NULL UNIQUE, password_hash VARCHAR(255) NOT NULL, status_aktif TINYINT(1) DEFAULT 1,
 FOREIGN KEY (id_peran) REFERENCES peran(id_peran)
);
CREATE TABLE mahasiswa (
 nim VARCHAR(25) PRIMARY KEY, id_pengguna INT UNIQUE, id_prodi INT, nama_lengkap VARCHAR(120) NOT NULL,
 angkatan YEAR, email VARCHAR(120), no_hp VARCHAR(25),
 FOREIGN KEY (id_pengguna) REFERENCES pengguna(id_pengguna) ON DELETE SET NULL,
 FOREIGN KEY (id_prodi) REFERENCES program_studi(id_prodi)
);
CREATE TABLE dosen (
 nip VARCHAR(30) PRIMARY KEY, id_pengguna INT UNIQUE, id_prodi INT, nama_lengkap VARCHAR(120) NOT NULL,
 email VARCHAR(120), bidang_keahlian VARCHAR(150),
 FOREIGN KEY (id_pengguna) REFERENCES pengguna(id_pengguna) ON DELETE SET NULL,
 FOREIGN KEY (id_prodi) REFERENCES program_studi(id_prodi)
);
CREATE TABLE keahlian (
 id_keahlian INT AUTO_INCREMENT PRIMARY KEY, nama_keahlian VARCHAR(100) NOT NULL, kategori_keahlian VARCHAR(80)
);
CREATE TABLE penyelenggara (
 id_penyelenggara INT AUTO_INCREMENT PRIMARY KEY, nama_penyelenggara VARCHAR(150) NOT NULL,
 jenis_instansi VARCHAR(80), website VARCHAR(255), kontak VARCHAR(100)
);
CREATE TABLE kategori_lomba (
 id_kategori INT AUTO_INCREMENT PRIMARY KEY, nama_kategori VARCHAR(100) NOT NULL
);
CREATE TABLE tingkat_lomba (
 id_tingkat INT AUTO_INCREMENT PRIMARY KEY, nama_tingkat VARCHAR(80) NOT NULL
);
CREATE TABLE bidang_keilmuan (
 id_bidang INT AUTO_INCREMENT PRIMARY KEY, nama_bidang VARCHAR(100) NOT NULL
);
CREATE TABLE lokasi (
 id_lokasi INT AUTO_INCREMENT PRIMARY KEY, nama_tempat VARCHAR(150), kota VARCHAR(100), mode_pelaksanaan ENUM('Online','Offline','Hybrid') DEFAULT 'Online'
);
CREATE TABLE lomba (
 id_lomba INT AUTO_INCREMENT PRIMARY KEY, id_penyelenggara INT, id_kategori INT, id_tingkat INT, id_lokasi INT,
 nama_lomba VARCHAR(180) NOT NULL, deskripsi TEXT, biaya_pendaftaran DECIMAL(12,2) DEFAULT 0,
 jenis_peserta ENUM('Individu','Tim','Individu/Tim') DEFAULT 'Individu/Tim', maks_anggota_tim INT DEFAULT 1,
 status_lomba ENUM('Draft','Dibuka','Ditutup','Selesai') DEFAULT 'Dibuka',
 tanggal_dibuka DATE, tanggal_tutup DATE, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (id_penyelenggara) REFERENCES penyelenggara(id_penyelenggara) ON DELETE SET NULL,
 FOREIGN KEY (id_kategori) REFERENCES kategori_lomba(id_kategori) ON DELETE SET NULL,
 FOREIGN KEY (id_tingkat) REFERENCES tingkat_lomba(id_tingkat) ON DELETE SET NULL,
 FOREIGN KEY (id_lokasi) REFERENCES lokasi(id_lokasi) ON DELETE SET NULL
);
CREATE TABLE tahapan_lomba (
 id_tahapan INT AUTO_INCREMENT PRIMARY KEY, id_lomba INT NOT NULL, nama_tahapan VARCHAR(120) NOT NULL,
 tanggal_mulai DATE, tanggal_selesai DATE, urutan INT DEFAULT 1,
 FOREIGN KEY (id_lomba) REFERENCES lomba(id_lomba) ON DELETE CASCADE
);
CREATE TABLE link_pendaftaran (
 id_link INT AUTO_INCREMENT PRIMARY KEY, id_lomba INT NOT NULL, url VARCHAR(500) NOT NULL,
 jenis_link VARCHAR(60), keterangan VARCHAR(255),
 FOREIGN KEY (id_lomba) REFERENCES lomba(id_lomba) ON DELETE CASCADE
);
CREATE TABLE persyaratan_lomba (
 id_syarat INT AUTO_INCREMENT PRIMARY KEY, id_lomba INT NOT NULL, deskripsi_syarat TEXT NOT NULL,
 FOREIGN KEY (id_lomba) REFERENCES lomba(id_lomba) ON DELETE CASCADE
);
CREATE TABLE hadiah_lomba (
 id_hadiah INT AUTO_INCREMENT PRIMARY KEY, id_lomba INT NOT NULL, peringkat VARCHAR(50),
 bentuk_hadiah VARCHAR(150), nilai_hadiah DECIMAL(14,2),
 FOREIGN KEY (id_lomba) REFERENCES lomba(id_lomba) ON DELETE CASCADE
);
CREATE TABLE juri (
 id_juri INT AUTO_INCREMENT PRIMARY KEY, nama_juri VARCHAR(120) NOT NULL, instansi VARCHAR(120), bidang_keahlian VARCHAR(120)
);
CREATE TABLE pengumuman (
 id_pengumuman INT AUTO_INCREMENT PRIMARY KEY, id_lomba INT, id_pengguna INT, judul VARCHAR(180) NOT NULL,
 isi TEXT NOT NULL, tanggal_terbit DATETIME DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (id_lomba) REFERENCES lomba(id_lomba) ON DELETE SET NULL,
 FOREIGN KEY (id_pengguna) REFERENCES pengguna(id_pengguna) ON DELETE SET NULL
);
CREATE TABLE usulan_lomba (
 id_usulan INT AUTO_INCREMENT PRIMARY KEY, nim VARCHAR(25) NOT NULL, id_verifikator INT,
 nama_lomba_usulan VARCHAR(180) NOT NULL, link_sumber VARCHAR(500), status_usulan ENUM('Menunggu','Disetujui','Ditolak') DEFAULT 'Menunggu',
 tanggal_usulan DATETIME DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (nim) REFERENCES mahasiswa(nim), FOREIGN KEY (id_verifikator) REFERENCES pengguna(id_pengguna) ON DELETE SET NULL
);
CREATE TABLE pengingat (
 id_pengingat INT AUTO_INCREMENT PRIMARY KEY, id_pengguna INT NOT NULL, id_tahapan INT NOT NULL,
 waktu_pengingat DATETIME NOT NULL, status_kirim ENUM('Menunggu','Terkirim') DEFAULT 'Menunggu',
 FOREIGN KEY (id_pengguna) REFERENCES pengguna(id_pengguna) ON DELETE CASCADE,
 FOREIGN KEY (id_tahapan) REFERENCES tahapan_lomba(id_tahapan) ON DELETE CASCADE
);
CREATE TABLE tim (
 id_tim INT AUTO_INCREMENT PRIMARY KEY, nama_tim VARCHAR(120) NOT NULL, tanggal_dibentuk DATE,
 nim_ketua VARCHAR(25) NOT NULL, FOREIGN KEY (nim_ketua) REFERENCES mahasiswa(nim)
);
CREATE TABLE status_pendaftaran (
 id_status INT AUTO_INCREMENT PRIMARY KEY, nama_status VARCHAR(50) NOT NULL UNIQUE
);
CREATE TABLE pendaftaran (
 id_pendaftaran INT AUTO_INCREMENT PRIMARY KEY, id_lomba INT NOT NULL, id_tim INT NULL, nim_pendaftar VARCHAR(25) NOT NULL,
 id_status INT NOT NULL, tanggal_daftar DATETIME DEFAULT CURRENT_TIMESTAMP, catatan TEXT,
 FOREIGN KEY (id_lomba) REFERENCES lomba(id_lomba), FOREIGN KEY (id_tim) REFERENCES tim(id_tim) ON DELETE SET NULL,
 FOREIGN KEY (nim_pendaftar) REFERENCES mahasiswa(nim), FOREIGN KEY (id_status) REFERENCES status_pendaftaran(id_status)
);
CREATE TABLE jenis_dokumen (
 id_jenis_dokumen INT AUTO_INCREMENT PRIMARY KEY, nama_jenis VARCHAR(100) NOT NULL, wajib TINYINT(1) DEFAULT 0
);
CREATE TABLE dokumen_pendaftaran (
 id_dokumen INT AUTO_INCREMENT PRIMARY KEY, id_pendaftaran INT NOT NULL, id_jenis_dokumen INT NOT NULL,
 nama_file VARCHAR(255) NOT NULL, lokasi_file VARCHAR(500) NOT NULL, tanggal_unggah DATETIME DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (id_pendaftaran) REFERENCES pendaftaran(id_pendaftaran) ON DELETE CASCADE,
 FOREIGN KEY (id_jenis_dokumen) REFERENCES jenis_dokumen(id_jenis_dokumen)
);
CREATE TABLE hasil_lomba (
 id_hasil INT AUTO_INCREMENT PRIMARY KEY, id_pendaftaran INT NOT NULL UNIQUE, peringkat VARCHAR(50),
 nilai_akhir DECIMAL(8,2), tanggal_hasil DATE,
 FOREIGN KEY (id_pendaftaran) REFERENCES pendaftaran(id_pendaftaran) ON DELETE CASCADE
);
CREATE TABLE sertifikat (
 id_sertifikat INT AUTO_INCREMENT PRIMARY KEY, id_hasil INT NOT NULL, nomor_sertifikat VARCHAR(100),
 tanggal_terbit DATE, berkas VARCHAR(500),
 FOREIGN KEY (id_hasil) REFERENCES hasil_lomba(id_hasil) ON DELETE CASCADE
);
CREATE TABLE ulasan_lomba (
 id_ulasan INT AUTO_INCREMENT PRIMARY KEY, id_lomba INT NOT NULL, nim VARCHAR(25) NOT NULL,
 rating TINYINT NOT NULL, komentar TEXT, tanggal_ulasan DATETIME DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (id_lomba) REFERENCES lomba(id_lomba) ON DELETE CASCADE,
 FOREIGN KEY (nim) REFERENCES mahasiswa(nim), CHECK (rating BETWEEN 1 AND 5)
);

-- Enam tabel penghubung relasi Many-to-Many dari rancangan ERD
CREATE TABLE anggota_tim (
 id_tim INT NOT NULL, nim VARCHAR(25) NOT NULL, peran_tim VARCHAR(50), tanggal_bergabung DATE,
 PRIMARY KEY (id_tim,nim), FOREIGN KEY (id_tim) REFERENCES tim(id_tim) ON DELETE CASCADE,
 FOREIGN KEY (nim) REFERENCES mahasiswa(nim) ON DELETE CASCADE
);
CREATE TABLE dosen_tim (
 nip VARCHAR(30) NOT NULL, id_tim INT NOT NULL, tanggal_mulai DATE,
 PRIMARY KEY (nip,id_tim), FOREIGN KEY (nip) REFERENCES dosen(nip) ON DELETE CASCADE,
 FOREIGN KEY (id_tim) REFERENCES tim(id_tim) ON DELETE CASCADE
);
CREATE TABLE lomba_bidang (
 id_lomba INT NOT NULL, id_bidang INT NOT NULL, PRIMARY KEY (id_lomba,id_bidang),
 FOREIGN KEY (id_lomba) REFERENCES lomba(id_lomba) ON DELETE CASCADE,
 FOREIGN KEY (id_bidang) REFERENCES bidang_keilmuan(id_bidang) ON DELETE CASCADE
);
CREATE TABLE lomba_juri (
 id_lomba INT NOT NULL, id_juri INT NOT NULL, peran_juri VARCHAR(80),
 PRIMARY KEY (id_lomba,id_juri), FOREIGN KEY (id_lomba) REFERENCES lomba(id_lomba) ON DELETE CASCADE,
 FOREIGN KEY (id_juri) REFERENCES juri(id_juri) ON DELETE CASCADE
);
CREATE TABLE mahasiswa_keahlian (
 nim VARCHAR(25) NOT NULL, id_keahlian INT NOT NULL, tingkat_kemahiran VARCHAR(50),
 PRIMARY KEY (nim,id_keahlian), FOREIGN KEY (nim) REFERENCES mahasiswa(nim) ON DELETE CASCADE,
 FOREIGN KEY (id_keahlian) REFERENCES keahlian(id_keahlian) ON DELETE CASCADE
);
CREATE TABLE simpan_lomba (
 id_pengguna INT NOT NULL, id_lomba INT NOT NULL, tanggal_simpan DATETIME DEFAULT CURRENT_TIMESTAMP,
 PRIMARY KEY (id_pengguna,id_lomba), FOREIGN KEY (id_pengguna) REFERENCES pengguna(id_pengguna) ON DELETE CASCADE,
 FOREIGN KEY (id_lomba) REFERENCES lomba(id_lomba) ON DELETE CASCADE
);

INSERT INTO peran(nama_peran,keterangan) VALUES
('admin','Pengelola sistem'),('mahasiswa','Pencari dan peserta lomba'),('dosen','Dosen pembimbing');
INSERT INTO status_pendaftaran(nama_status) VALUES ('Menunggu Verifikasi'),('Diterima'),('Ditolak'),('Selesai');
INSERT INTO jenis_dokumen(nama_jenis,wajib) VALUES ('Kartu Tanda Mahasiswa',1),('Bukti Karya/Portofolio',0),('Surat Pernyataan',0);
INSERT INTO fakultas(nama_fakultas,singkatan) VALUES ('Fakultas Pendidikan Matematika dan Ilmu Pengetahuan Alam','FPMIPA');
INSERT INTO program_studi(id_fakultas,nama_prodi,jenjang) VALUES (1,'Pendidikan Ilmu Komputer','S1');
INSERT INTO kategori_lomba(nama_kategori) VALUES ('Pemrograman'),('UI/UX Design'),('Game Development'),('Karya Tulis Ilmiah'),('Data Science');
INSERT INTO tingkat_lomba(nama_tingkat) VALUES ('Internal'),('Regional'),('Nasional'),('Internasional');
