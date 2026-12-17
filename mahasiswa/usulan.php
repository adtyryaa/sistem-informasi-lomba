<?php
require '../config/database.php';
require '../includes/functions.php';

require_login();
if (!is_student()) {
    render_error_page(
        'Akses Khusus Mahasiswa',
        'Halaman pengajuan usulan lomba hanya dapat diakses oleh akun Mahasiswa.',
        403,
        'dashboard.php',
        'Kembali ke Dashboard'
    );
}

$s = $pdo->prepare("SELECT nim FROM mahasiswa WHERE id_pengguna = ?");
$s->execute([$_SESSION['user']['id']]);
$nim = $s->fetchColumn();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $s = $pdo->prepare("INSERT INTO usulan_lomba(nim, nama_lomba_usulan, link_sumber) VALUES(?, ?, ?)");
    $s->execute([
        $nim,
        trim($_POST['nama'] ?? ''),
        trim($_POST['link'] ?? ''),
    ]);
    flash('Usulan lomba berhasil dikirim dan akan ditinjau oleh admin.');
    header('Location: usulan.php');
    exit;
}

$s = $pdo->prepare("SELECT * FROM usulan_lomba WHERE nim = ? ORDER BY tanggal_usulan DESC");
$s->execute([$nim]);
$rows = $s->fetchAll();

$page_title = 'Usulan Lomba';
require '../includes/header.php';
?>

<nav class="breadcrumb" aria-label="Breadcrumb">
    <a href="../dashboard.php">Dashboard</a>
    <span class="sep">/</span>
    <span>Usulan Lomba</span>
</nav>

<div class="page-header">
    <div>
        <h1>Usulan Informasi Lomba</h1>
        <p>Rekomendasikan perlombaan menarik yang belum tersedia di portal agar dapat dipublikasikan oleh admin.</p>
    </div>
    <a class="btn outline btn-sm" href="../dashboard.php">← Kembali ke Dashboard</a>
</div>

<div class="split-layout">
    <div class="form-card" style="margin:0;max-width:none">
        <h2>Ajukan Usulan Baru</h2>
        <p class="muted" style="font-size:13.5px;margin-bottom:14px">Sertakan nama kompetisi beserta tautan sumber resmi (website, poster, atau media sosial penyelenggara).</p>

        <form method="post">
            <label for="nama">Nama Lomba</label>
            <input id="nama" name="nama" placeholder="Contoh: Hackathon Nasional 2026" required>

            <label for="link">Tautan Sumber Informasi</label>
            <input id="link" type="url" name="link" placeholder="https://..." required>

            <div class="form-actions">
                <button class="btn btn-block" type="submit">Kirim Usulan Lomba</button>
            </div>
        </form>
    </div>

    <div>
        <div class="table-wrap">
            <?php if (!$rows): ?>
                <div class="empty">
                    <h3>Belum Ada Riwayat Usulan</h3>
                    <p class="muted">Usulan perlombaan yang Anda kirimkan melalui formulir di samping akan tercatat di sini.</p>
                </div>
            <?php else: ?>
                <table style="min-width:520px">
                    <thead>
                        <tr>
                            <th>Nama Lomba yang Diusulkan</th>
                            <th>Sumber</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rows as $r): ?>
                            <tr>
                                <td>
                                    <span class="cell-title"><?= e($r['nama_lomba_usulan']) ?></span>
                                </td>
                                <td>
                                    <?php if (!empty($r['link_sumber'])): ?>
                                        <a class="btn outline btn-sm" href="<?= e($r['link_sumber']) ?>" target="_blank" rel="noopener">Buka ↗</a>
                                    <?php else: ?>
                                        <span class="muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= e(format_tanggal($r['tanggal_usulan'])) ?></td>
                                <td>
                                    <span class="badge <?= e(status_badge_class($r['status_usulan'])) ?>">
                                        <?= e($r['status_usulan']) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require '../includes/footer.php'; ?>
