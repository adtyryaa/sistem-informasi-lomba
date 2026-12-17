<?php
require '../config/database.php';
require '../includes/functions.php';

require_login();
if (!is_admin()) {
    render_error_page(
        'Akses Ditolak',
        'Halaman peninjauan usulan lomba hanya dapat diakses oleh Administrator.',
        403,
        'dashboard.php',
        'Kembali ke Dashboard'
    );
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $s = $pdo->prepare("UPDATE usulan_lomba SET status_usulan = ?, id_verifikator = ? WHERE id_usulan = ?");
    $s->execute([
        $_POST['status'] ?? 'Menunggu',
        $_SESSION['user']['id'],
        (int) $_POST['id'],
    ]);
    flash('Status usulan lomba berhasil diperbarui.');
    header('Location: usulan.php');
    exit;
}

$rows = $pdo->query("
    SELECT u.*, m.nama_lengkap, m.nim
    FROM usulan_lomba u
    JOIN mahasiswa m ON u.nim = m.nim
    ORDER BY u.tanggal_usulan DESC
")->fetchAll();

$page_title = 'Usulan Lomba Mahasiswa';
require '../includes/header.php';
?>

<nav class="breadcrumb" aria-label="Breadcrumb">
    <a href="../dashboard.php">Dashboard Admin</a>
    <span class="sep">/</span>
    <span>Usulan Lomba Mahasiswa</span>
</nav>

<div class="page-header">
    <div>
        <h1>Usulan Lomba Mahasiswa</h1>
        <p>Tinjau rekomendasi kompetisi dari mahasiswa untuk ditambahkan ke katalog perlombaan.</p>
    </div>
    <a class="btn outline btn-sm" href="../dashboard.php">← Kembali ke Dashboard</a>
</div>

<div class="table-wrap">
    <?php if (!$rows): ?>
        <div class="empty">
            <h3>Belum Ada Usulan Lomba</h3>
            <p class="muted">Rekomendasi perlombaan yang dikirim oleh mahasiswa akan ditampilkan di sini.</p>
        </div>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Pengusul</th>
                    <th>Nama Lomba yang Diusulkan</th>
                    <th>Sumber Info</th>
                    <th>Tanggal Usulan</th>
                    <th>Status</th>
                    <th>Tindakan</th>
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
                            <span class="cell-title"><?= e($r['nama_lomba_usulan']) ?></span>
                        </td>
                        <td>
                            <?php if (!empty($r['link_sumber'])): ?>
                                <a class="btn outline btn-sm" href="<?= e($r['link_sumber']) ?>" target="_blank" rel="noopener">
                                    Buka Sumber ↗
                                </a>
                            <?php else: ?>
                                <span class="muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td><?= e(format_tanggal($r['tanggal_usulan'], true)) ?></td>
                        <td>
                            <span class="badge <?= e(status_badge_class($r['status_usulan'])) ?>">
                                <?= e($r['status_usulan']) ?>
                            </span>
                        </td>
                        <td>
                            <form method="post" class="inline-form">
                                <input type="hidden" name="id" value="<?= (int) $r['id_usulan'] ?>">
                                <select name="status" aria-label="Status usulan">
                                    <?php foreach (['Menunggu', 'Disetujui', 'Ditolak'] as $v): ?>
                                        <option value="<?= e($v) ?>" <?= $v === $r['status_usulan'] ? 'selected' : '' ?>>
                                            <?= e($v) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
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
