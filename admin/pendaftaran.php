<?php
require '../config/database.php';
require '../includes/functions.php';

require_login();
if (!is_admin()) {
    render_error_page(
        'Akses Ditolak',
        'Halaman verifikasi pendaftaran hanya dapat diakses oleh Administrator.',
        403,
        'dashboard.php',
        'Kembali ke Dashboard'
    );
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $s = $pdo->prepare("UPDATE pendaftaran SET id_status = ?, catatan = ? WHERE id_pendaftaran = ?");
    $s->execute([
        (int) $_POST['status'],
        trim($_POST['catatan'] ?? ''),
        (int) $_POST['id'],
    ]);
    flash('Status pendaftaran mahasiswa berhasil diperbarui.');
    header('Location: pendaftaran.php');
    exit;
}

$rows = $pdo->query("
    SELECT p.*, m.nama_lengkap, m.nim, l.nama_lomba, s.nama_status
    FROM pendaftaran p
    JOIN mahasiswa m ON p.nim_pendaftar = m.nim
    JOIN lomba l ON p.id_lomba = l.id_lomba
    JOIN status_pendaftaran s ON p.id_status = s.id_status
    ORDER BY p.tanggal_daftar DESC
")->fetchAll();

$statuses = $pdo->query("SELECT * FROM status_pendaftaran ORDER BY id_status ASC")->fetchAll();

$page_title = 'Verifikasi Pendaftaran';
require '../includes/header.php';
?>

<nav class="breadcrumb" aria-label="Breadcrumb">
    <a href="../dashboard.php">Dashboard Admin</a>
    <span class="sep">/</span>
    <span>Verifikasi Pendaftaran</span>
</nav>

<div class="page-header">
    <div>
        <h1>Verifikasi Pendaftaran</h1>
        <p>Tinjau pengajuan pendaftaran lomba dari mahasiswa dan perbarui status verifikasinya.</p>
    </div>
    <a class="btn outline btn-sm" href="../dashboard.php">← Kembali ke Dashboard</a>
</div>

<div class="table-wrap">
    <?php if (!$rows): ?>
        <div class="empty">
            <h3>Belum Ada Pendaftaran Masuk</h3>
            <p class="muted">Pengajuan pendaftaran lomba oleh mahasiswa akan muncul di halaman ini.</p>
        </div>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Mahasiswa</th>
                    <th>Perlombaan</th>
                    <th>Tanggal Daftar</th>
                    <th>Status</th>
                    <th>Perbarui Verifikasi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $r): ?>
                    <tr>
                        <td>
                            <span class="cell-title"><?= e($r['nama_lengkap']) ?></span>
                            <span class="cell-sub">NIM <?= e($r['nim']) ?></span>
                        </td>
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
                            <form method="post" class="inline-form">
                                <input type="hidden" name="id" value="<?= (int) $r['id_pendaftaran'] ?>">
                                <select name="status" aria-label="Status pendaftaran">
                                    <?php foreach ($statuses as $st): ?>
                                        <option value="<?= (int) $st['id_status'] ?>" <?= $st['id_status'] == $r['id_status'] ? 'selected' : '' ?>>
                                            <?= e($st['nama_status']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <input name="catatan" placeholder="Catatan admin / keterangan..." value="<?= e($r['catatan'] ?? '') ?>">
                                <button class="btn btn-sm" type="submit">Simpan</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php require '../includes/footer.php'; ?>
