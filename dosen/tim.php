<?php
require '../config/database.php';
require '../includes/functions.php';

require_login();
if (!is_lecturer()) {
    render_error_page(
        'Akses Khusus Dosen',
        'Halaman daftar tim bimbingan hanya dapat diakses oleh akun Dosen Pembimbing.',
        403,
        'dashboard.php',
        'Kembali ke Dashboard'
    );
}

$s = $pdo->prepare("SELECT nip, nama_lengkap FROM dosen WHERE id_pengguna = ?");
$s->execute([$_SESSION['user']['id']]);
$dosen = $s->fetch();
$nip = $dosen['nip'] ?? null;

$rows = [];
if ($nip) {
    $s = $pdo->prepare("
        SELECT t.*, dt.tanggal_mulai, m.nama_lengkap AS ketua
        FROM dosen_tim dt
        JOIN tim t ON dt.id_tim = t.id_tim
        JOIN mahasiswa m ON t.nim_ketua = m.nim
        WHERE dt.nip = ?
        ORDER BY t.tanggal_dibentuk DESC
    ");
    $s->execute([$nip]);
    $rows = $s->fetchAll();
}

$page_title = 'Tim Bimbingan';
require '../includes/header.php';
?>

<nav class="breadcrumb" aria-label="Breadcrumb">
    <a href="../dashboard.php">Dashboard Dosen</a>
    <span class="sep">/</span>
    <span>Tim Bimbingan</span>
</nav>

<div class="page-header">
    <div>
        <h1>Daftar Tim Bimbingan</h1>
        <p>Daftar tim mahasiswa yang terhubung dengan akun dosen pembimbing Anda.</p>
    </div>
    <a class="btn outline btn-sm" href="../dashboard.php">← Kembali ke Dashboard</a>
</div>

<div class="table-wrap">
    <?php if (!$rows): ?>
        <div class="empty">
            <div class="empty-icon" aria-hidden="true">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </div>
            <h3>Belum Ada Tim Bimbingan</h3>
            <p class="muted">Saat ini belum ada tim mahasiswa yang dihubungkan dengan akun Anda. Admin dapat menghubungkan relasi bimbingan melalui tabel <code>dosen_tim</code>.</p>
        </div>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Nama Tim</th>
                    <th>Ketua Tim</th>
                    <th>Tanggal Dibentuk</th>
                    <th>Mulai Bimbingan</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $r): ?>
                    <tr>
                        <td><span class="cell-title"><?= e($r['nama_tim']) ?></span></td>
                        <td>
                            <span class="cell-title"><?= e($r['ketua']) ?></span>
                            <span class="cell-sub">NIM <?= e($r['nim_ketua']) ?></span>
                        </td>
                        <td><?= e(format_tanggal($r['tanggal_dibentuk'])) ?></td>
                        <td><?= e(format_tanggal($r['tanggal_mulai'] ?? null)) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php require '../includes/footer.php'; ?>
