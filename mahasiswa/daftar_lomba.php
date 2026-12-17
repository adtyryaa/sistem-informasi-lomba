<?php
require '../config/database.php';
require '../includes/functions.php';

require_login();
if (!is_student()) {
    render_error_page(
        'Akses Khusus Mahasiswa',
        'Halaman pendaftaran lomba hanya dapat digunakan oleh akun Mahasiswa.',
        403,
        'dashboard.php',
        'Kembali ke Dashboard'
    );
}

$id = (int) ($_GET['id'] ?? 0);
$s = $pdo->prepare("
    SELECT l.*, k.nama_kategori, t.nama_tingkat, p.nama_penyelenggara
    FROM lomba l
    LEFT JOIN kategori_lomba k ON l.id_kategori = k.id_kategori
    LEFT JOIN tingkat_lomba t ON l.id_tingkat = t.id_tingkat
    LEFT JOIN penyelenggara p ON l.id_penyelenggara = p.id_penyelenggara
    WHERE l.id_lomba = ? AND l.status_lomba = 'Dibuka'
");
$s->execute([$id]);
$l = $s->fetch();

if (!$l) {
    render_error_page(
        'Pendaftaran Tidak Tersedia',
        'Perlombaan yang Anda pilih tidak ditemukan atau masa pendaftarannya telah ditutup.',
        404,
        'lomba.php',
        'Lihat Lomba Lainnya'
    );
}

$s = $pdo->prepare("SELECT nim, nama_lengkap FROM mahasiswa WHERE id_pengguna = ?");
$s->execute([$_SESSION['user']['id']]);
$mhs = $s->fetch();
$nim = $mhs['nim'] ?? '';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $s = $pdo->prepare("SELECT id_pendaftaran FROM pendaftaran WHERE id_lomba = ? AND nim_pendaftar = ?");
        $s->execute([$id, $nim]);
        if ($s->fetch()) {
            throw new Exception('Anda sudah terdaftar pada perlombaan ini. Silakan pantau statusnya di halaman Pendaftaran Saya.');
        }

        $status = $pdo->query("SELECT id_status FROM status_pendaftaran WHERE nama_status = 'Menunggu Verifikasi'")->fetchColumn();
        $s = $pdo->prepare("INSERT INTO pendaftaran(id_lomba, nim_pendaftar, id_status, catatan) VALUES(?, ?, ?, ?)");
        $s->execute([$id, $nim, $status, trim($_POST['catatan'] ?? '')]);

        flash('Pendaftaran lomba berhasil dikirim dan sedang menunggu verifikasi admin.');
        header('Location: pendaftaran.php');
        exit;
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}

$page_title = 'Daftar Lomba';
require '../includes/header.php';
?>

<nav class="breadcrumb" aria-label="Breadcrumb">
    <a href="../lomba.php">Daftar Lomba</a>
    <span class="sep">/</span>
    <a href="../lomba_detail.php?id=<?= (int) $id ?>"><?= e($l['nama_lomba']) ?></a>
    <span class="sep">/</span>
    <span>Formulir Pendaftaran</span>
</nav>

<div class="form-card">
    <h2>Konfirmasi Pendaftaran Lomba</h2>
    <p class="muted" style="margin-bottom:20px">Periksa kembali informasi lomba di bawah ini sebelum mengirimkan pengajuan pendaftaran.</p>

    <div class="card" style="background:var(--bg);box-shadow:none;padding:18px 20px;margin-bottom:20px">
        <div class="badge-row" style="margin-bottom:8px">
            <span class="badge blue"><?= e($l['nama_kategori'] ?? 'Umum') ?></span>
            <?php if (!empty($l['nama_tingkat'])): ?>
                <span class="badge"><?= e($l['nama_tingkat']) ?></span>
            <?php endif; ?>
        </div>
        <h3 style="margin-bottom:4px"><?= e($l['nama_lomba']) ?></h3>
        <div class="muted" style="font-size:13.5px">
            <?= e($l['nama_penyelenggara'] ?? 'Penyelenggara umum') ?>
            · Biaya: <strong><?= e(format_rupiah($l['biaya_pendaftaran'])) ?></strong>
            · Tutup: <strong><?= e(format_tanggal($l['tanggal_tutup'])) ?></strong>
        </div>
    </div>

    <?php if ($error): ?>
        <div class="alert error" role="alert">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <span><?= e($error) ?></span>
        </div>
    <?php endif; ?>

    <div class="alert info">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
        <span>
            Pendaftaran tercatat atas nama <strong><?= e($mhs['nama_lengkap'] ?? $_SESSION['user']['username']) ?></strong> (NIM <?= e($nim) ?>). Apabila perlombaan berbentuk tim, cantumkan nama tim atau anggota pada kolom catatan dan koordinasikan bersama admin prodi.
        </span>
    </div>

    <form method="post">
        <label for="catatan">Catatan Tambahan <span class="muted" style="font-weight:400">(opsional)</span></label>
        <textarea id="catatan" name="catatan" placeholder="Contoh: Divisi yang diikuti, nama tim, anggota tim, atau keterangan tambahan untuk admin..."><?= e($_POST['catatan'] ?? '') ?></textarea>

        <div class="form-actions">
            <button class="btn btn-lg" type="submit">Kirim Pendaftaran</button>
            <a class="btn outline btn-lg" href="../lomba_detail.php?id=<?= (int) $id ?>">Batal</a>
        </div>
    </form>
</div>

<?php require '../includes/footer.php'; ?>
