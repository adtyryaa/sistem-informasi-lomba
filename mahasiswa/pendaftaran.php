<?php
require '../config/database.php';
require '../includes/functions.php';

require_login();
if (!is_student()) {
    render_error_page(
        'Akses Khusus Mahasiswa',
        'Halaman riwayat pendaftaran hanya dapat diakses oleh akun Mahasiswa.',
        403,
        'dashboard.php',
        'Kembali ke Dashboard'
    );
}

$s = $pdo->prepare("SELECT nim FROM mahasiswa WHERE id_pengguna = ?");
$s->execute([$_SESSION['user']['id']]);
$nim = $s->fetchColumn();

$s = $pdo->prepare("
    SELECT p.*, l.nama_lomba, st.nama_status
    FROM pendaftaran p
    JOIN lomba l ON p.id_lomba = l.id_lomba
    JOIN status_pendaftaran st ON p.id_status = st.id_status
    WHERE p.nim_pendaftar = ?
    ORDER BY p.tanggal_daftar DESC
");
$s->execute([$nim]);
$rows = $s->fetchAll();

$page_title = 'Pendaftaran Saya';
require '../includes/header.php';
?>

<nav class="breadcrumb" aria-label="Breadcrumb">
    <a href="../dashboard.php">Dashboard</a>
    <span class="sep">/</span>
    <span>Pendaftaran Saya</span>
</nav>

<div class="page-header">
    <div>
        <h1>Pendaftaran Saya</h1>
        <p>Pantau status verifikasi perlombaan yang telah Anda daftarkan melalui sistem.</p>
    </div>
    <div class="actions">
        <a class="btn outline btn-sm" href="../dashboard.php">← Dashboard</a>
        <a class="btn btn-sm" href="../lomba.php">+ Cari Lomba Baru</a>
    </div>
</div>

<div class="table-wrap">
    <?php if (!$rows): ?>
        <div class="empty">
            <div class="empty-icon" aria-hidden="true">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            </div>
            <h3>Belum Ada Pendaftaran Lomba</h3>
            <p class="muted">Anda belum mendaftar pada perlombaan apa pun. Jelajahi katalog lomba dan temukan kompetisi yang sesuai!</p>
            <div style="margin-top:16px">
                <a class="btn btn-sm" href="../lomba.php">Jelajahi Daftar Lomba</a>
            </div>
        </div>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Nama Perlombaan</th>
                    <th>Tanggal Daftar</th>
                    <th>Status Verifikasi</th>
                    <th>Catatan / Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $r): ?>
                    <tr>
                        <td>
                            <a class="cell-title" href="../lomba_detail.php?id=<?= (int) $r['id_lomba'] ?>">
                                <?= e($r['nama_lomba']) ?>
                            </a>
                        </td>
                        <td><?= e(format_tanggal($r['tanggal_daftar'], true)) ?></td>
                        <td>
                            <span class="badge <?= e(status_badge_class($r['nama_status'])) ?>">
                                <?= e($r['nama_status']) ?>
                            </span>
                        </td>
                        <td>
                            <?php if (!empty(trim((string) $r['catatan']))): ?>
                                <?= e($r['catatan']) ?>
                            <?php else: ?>
                                <span class="muted">Belum ada catatan</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php require '../includes/footer.php'; ?>
