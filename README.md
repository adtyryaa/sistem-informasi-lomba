# Sistem Informasi Lomba PIK UPI

Aplikasi PHP Native + MySQL berdasarkan proposal Sistem Informasi Lomba Program Studi Pendidikan Ilmu Komputer UPI Bandung.

## Kebutuhan
- XAMPP (Apache dan MySQL)
- PHP 8.0+ dengan PDO MySQL
- Browser

## Instalasi
1. Ekstrak folder `sistem_informasi_lomba` ke `htdocs` (XAMPP) atau folder web server lokal.
2. Jalankan Apache dan MySQL dari XAMPP.
3. Buka `http://localhost/phpmyadmin`.
4. Import file `database.sql`. Database `db_lomba_pikom` dan 35 tabel akan dibuat.
5. Pastikan pengaturan database di `config/database.php` sesuai. Default XAMPP: user `root`, password kosong.
6. Buka `http://localhost/sistem_informasi_lomba/setup_admin.php` satu kali untuk membuat akun admin.
7. Login dengan:
   - Email: `admin@pikom.upi.edu`
   - Password: `Admin123!`
8. Setelah akun admin dibuat, HAPUS `setup_admin.php`.
9. Buka `http://localhost/sistem_informasi_lomba`.

## Akun mahasiswa
Daftar melalui menu Daftar. Registrasi mahasiswa otomatis terhubung ke Program Studi Pendidikan Ilmu Komputer.

## Fitur yang sudah tersedia
- Beranda dan pencarian lomba
- Registrasi dan login dengan password_hash/password_verify
- Dashboard berdasarkan peran admin, mahasiswa, dan dosen
- Admin: tambah, ubah, hapus lomba; verifikasi pendaftaran; verifikasi usulan
- Mahasiswa: daftar lomba individu, melihat status pendaftaran, mengusulkan lomba
- Dosen: melihat daftar tim bimbingan (setelah relasi dosen_tim dibuat)
- Skema database 29 entitas + 6 tabel penghubung M:N = 35 tabel

## Catatan pengembangan
Rancangan proposal memuat fitur lanjutan yang tabelnya sudah disediakan, tetapi antarmuka CRUD belum seluruhnya dibuat pada versi awal ini: manajemen master data lengkap, pembentukan tim dan pengelolaan anggota, pemilihan dosen pembimbing, upload dokumen pendaftaran, pengingat otomatis, pengelolaan tahapan/link/persyaratan/hadiah/juri, pengumuman, hasil lomba, sertifikat, ulasan, dan penyimpanan lomba favorit. Pendaftaran pada versi awal diproses sebagai pendaftaran individu. Fitur unggah dokumen dan pengiriman notifikasi belum aktif.
