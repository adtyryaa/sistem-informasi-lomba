<?php
require '../config/database.php';
require '../includes/functions.php';

require_login();
if (!is_admin()) {
    render_error_page(
        'Akses Ditolak',
        'Halaman pengelolaan perlombaan ini hanya dapat diakses oleh Administrator.',
        403,
        'dashboard.php',
        'Kembali ke Dashboard'
    );
}

if (isset($_GET['hapus'])) {
    $s = $pdo->prepare("DELETE FROM lomba WHERE id_lomba = ?");
    $s->execute([(int) $_GET['hapus']]);
    flash('Data lomba berhasil dihapus.');
    header('Location: lomba.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id_lomba'] ?? 0);
    $data = [
        (int) ($_POST['penyelenggara'] ?: 0) ?: null,
        (int) ($_POST['kategori'] ?: 0) ?: null,
        (int) ($_POST['tingkat'] ?: 0) ?: null,
        (int) ($_POST['lokasi'] ?: 0) ?: null,
        trim($_POST['nama'] ?? ''),
        trim($_POST['deskripsi'] ?? ''),
        $_POST['biaya'] !== '' ? $_POST['biaya'] : 0,
        $_POST['jenis_peserta'] ?? 'Individu/Tim',
        $_POST['maks'] ?: 1,
        $_POST['status'] ?? 'Dibuka',
        !empty($_POST['dibuka']) ? $_POST['dibuka'] : null,
        !empty($_POST['tutup']) ? $_POST['tutup'] : null,
    ];

    if ($id) {
        $data[] = $id;
        $s = $pdo->prepare("
            UPDATE lomba
            SET id_penyelenggara = ?, id_kategori = ?, id_tingkat = ?, id_lokasi = ?,
                nama_lomba = ?, deskripsi = ?, biaya_pendaftaran = ?, jenis_peserta = ?,
                maks_anggota_tim = ?, status_lomba = ?, tanggal_dibuka = ?, tanggal_tutup = ?
            WHERE id_lomba = ?
        ");
        $s->execute($data);
        flash('Perubahan data lomba berhasil disimpan.');
    } else {
        $s = $pdo->prepare("
            INSERT INTO lomba(
                id_penyelenggara, id_kategori, id_tingkat, id_lokasi,
                nama_lomba, deskripsi, biaya_pendaftaran, jenis_peserta,
                maks_anggota_tim, status_lomba, tanggal_dibuka, tanggal_tutup
            ) VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $s->execute($data);
        flash('Data lomba baru berhasil ditambahkan.');
    }
    header('Location: lomba.php');
    exit;
}

$edit = null;
if (isset($_GET['edit'])) {
    $s = $pdo->prepare("SELECT * FROM lomba WHERE id_lomba = ?");
    $s->execute([(int) $_GET['edit']]);
    $edit = $s->fetch();
}

$cats = $pdo->query("SELECT * FROM kategori_lomba ORDER BY nama_kategori ASC")->fetchAll();
$levels = $pdo->query("SELECT * FROM tingkat_lomba ORDER BY id_tingkat ASC")->fetchAll();
$orgs = $pdo->query("SELECT * FROM penyelenggara ORDER BY nama_penyelenggara ASC")->fetchAll();
$locs = $pdo->query("SELECT * FROM lokasi ORDER BY nama_tempat ASC")->fetchAll();

$rows = $pdo->query("
    SELECT l.*, k.nama_kategori, t.nama_tingkat
    FROM lomba l
    LEFT JOIN kategori_lomba k ON l.id_kategori = k.id_kategori
    LEFT JOIN tingkat_lomba t ON l.id_tingkat = t.id_tingkat
    ORDER BY l.id_lomba DESC
")->fetchAll();

$page_title = 'Kelola Data Lomba';
require '../includes/header.php';
?>

<nav class="breadcrumb" aria-label="Breadcrumb">
    <a href="../dashboard.php">Dashboard Admin</a>
    <span class="sep">/</span>
    <span>Kelola Data Lomba</span>
</nav>

<div class="page-header">
    <div>
        <h1>Kelola Data Lomba</h1>
        <p>Tambahkan perlombaan baru atau perbarui rincian kompetisi yang sudah dipublikasikan.</p>
    </div>
    <a class="btn outline btn-sm" href="../dashboard.php">← Kembali ke Dashboard</a>
</div>

<div class="form-card full">
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:6px">
        <h2 style="margin:0"><?= $edit ? 'Ubah Data Lomba' : 'Tambah Lomba Baru' ?></h2>
        <?php if ($edit): ?>
            <span class="badge orange">Mode Edit: #<?= (int) $edit['id_lomba'] ?></span>
        <?php endif; ?>
    </div>

    <form method="post">
        <input type="hidden" name="id_lomba" value="<?= e($edit['id_lomba'] ?? '') ?>">

        <div class="form-section-title">Informasi Utama</div>
        <label for="nama">Nama Perlombaan</label>
        <input id="nama" name="nama" placeholder="Contoh: GEMASTIK Divisi Pemrograman" required value="<?= e($edit['nama_lomba'] ?? '') ?>">

        <label for="deskripsi">Deskripsi Lengkap</label>
        <textarea id="deskripsi" name="deskripsi" placeholder="Tuliskan gambaran umum lomba, tema, atau informasi penting lainnya..."><?= e($edit['deskripsi'] ?? '') ?></textarea>

        <div class="form-section-title">Klasifikasi &amp; Lokasi</div>
        <div class="form-row">
            <div>
                <label for="kategori">Kategori Lomba</label>
                <select id="kategori" name="kategori">
                    <option value="">— Pilih Kategori —</option>
                    <?php foreach ($cats as $x): ?>
                        <option value="<?= (int) $x['id_kategori'] ?>" <?= ($edit['id_kategori'] ?? '') == $x['id_kategori'] ? 'selected' : '' ?>>
                            <?= e($x['nama_kategori']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="tingkat">Tingkat Lomba</label>
                <select id="tingkat" name="tingkat">
                    <option value="">— Pilih Tingkat —</option>
                    <?php foreach ($levels as $x): ?>
                        <option value="<?= (int) $x['id_tingkat'] ?>" <?= ($edit['id_tingkat'] ?? '') == $x['id_tingkat'] ? 'selected' : '' ?>>
                            <?= e($x['nama_tingkat']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-row">
            <div>
                <label for="penyelenggara">Penyelenggara <span class="muted" style="font-weight:400">(opsional, dari master data)</span></label>
                <select id="penyelenggara" name="penyelenggara">
                    <option value="">— Belum Ditentukan —</option>
                    <?php foreach ($orgs as $x): ?>
                        <option value="<?= (int) $x['id_penyelenggara'] ?>" <?= ($edit['id_penyelenggara'] ?? '') == $x['id_penyelenggara'] ? 'selected' : '' ?>>
                            <?= e($x['nama_penyelenggara']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="lokasi">Lokasi Pelaksanaan</label>
                <select id="lokasi" name="lokasi">
                    <option value="">— Belum Ditentukan —</option>
                    <?php foreach ($locs as $x): ?>
                        <option value="<?= (int) $x['id_lokasi'] ?>" <?= ($edit['id_lokasi'] ?? '') == $x['id_lokasi'] ? 'selected' : '' ?>>
                            <?= e(trim(($x['nama_tempat'] ?? '') . ' - ' . ($x['kota'] ?? ''), ' -')) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-section-title">Ketentuan Peserta &amp; Jadwal</div>
        <div class="form-row">
            <div>
                <label for="biaya">Biaya Pendaftaran (Rp)</label>
                <input id="biaya" type="number" min="0" name="biaya" value="<?= e($edit['biaya_pendaftaran'] ?? 0) ?>">
            </div>
            <div>
                <label for="jenis_peserta">Jenis Peserta</label>
                <select id="jenis_peserta" name="jenis_peserta">
                    <?php foreach (['Individu', 'Tim', 'Individu/Tim'] as $v): ?>
                        <option value="<?= e($v) ?>" <?= $v === ($edit['jenis_peserta'] ?? 'Individu/Tim') ? 'selected' : '' ?>><?= e($v) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-row">
            <div>
                <label for="maks">Maksimal Anggota Tim</label>
                <input id="maks" type="number" min="1" name="maks" value="<?= e($edit['maks_anggota_tim'] ?? 1) ?>">
            </div>
            <div>
                <label for="status">Status Publikasi</label>
                <select id="status" name="status">
                    <?php foreach (['Draft', 'Dibuka', 'Ditutup', 'Selesai'] as $v): ?>
                        <option value="<?= e($v) ?>" <?= $v === ($edit['status_lomba'] ?? 'Dibuka') ? 'selected' : '' ?>><?= e($v) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-row">
            <div>
                <label for="dibuka">Tanggal Dibuka</label>
                <input id="dibuka" type="date" name="dibuka" value="<?= e($edit['tanggal_dibuka'] ?? '') ?>">
            </div>
            <div>
                <label for="tutup">Tanggal Ditutup</label>
                <input id="tutup" type="date" name="tutup" value="<?= e($edit['tanggal_tutup'] ?? '') ?>">
            </div>
        </div>

        <div class="form-actions">
            <button class="btn" type="submit"><?= $edit ? 'Simpan Perubahan' : 'Simpan Data Lomba' ?></button>
            <?php if ($edit): ?>
                <a class="btn outline" href="lomba.php">Batal Edit</a>
            <?php endif; ?>
        </div>
    </form>
</div>

<div class="section-head">
    <h2>Daftar Seluruh Lomba (<?= count($rows) ?>)</h2>
</div>

<div class="table-wrap">
    <?php if (!$rows): ?>
        <div class="empty">
            <h3>Belum Ada Data Lomba</h3>
            <p class="muted">Gunakan formulir di atas untuk menambahkan perlombaan pertama.</p>
        </div>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Nama Lomba</th>
                    <th>Kategori &amp; Tingkat</th>
                    <th>Batas Daftar</th>
                    <th>Biaya</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $r): ?>
                    <tr>
                        <td>
                            <a class="cell-title" href="../lomba_detail.php?id=<?= (int) $r['id_lomba'] ?>">
                                <?= e($r['nama_lomba']) ?>
                            </a>
                            <span class="cell-sub"><?= e($r['jenis_peserta']) ?> (Maks. <?= (int) $r['maks_anggota_tim'] ?>)</span>
                        </td>
                        <td>
                            <?= e($r['nama_kategori'] ?? 'Umum') ?>
                            <span class="cell-sub"><?= e($r['nama_tingkat'] ?? '-') ?></span>
                        </td>
                        <td><?= e(format_tanggal($r['tanggal_tutup'])) ?></td>
                        <td><?= e(format_rupiah($r['biaya_pendaftaran'])) ?></td>
                        <td>
                            <span class="badge <?= e(status_badge_class($r['status_lomba'])) ?>">
                                <?= e($r['status_lomba']) ?>
                            </span>
                        </td>
                        <td>
                            <div class="actions">
                                <a class="btn btn-sm secondary" href="?edit=<?= (int) $r['id_lomba'] ?>">Edit</a>
                                <a class="btn btn-sm ghost-danger" onclick="return confirm('Yakin ingin menghapus data lomba ini?')" href="?hapus=<?= (int) $r['id_lomba'] ?>">Hapus</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php require '../includes/footer.php'; ?>
