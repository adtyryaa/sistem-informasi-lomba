<?php
require 'config/database.php';
require 'includes/functions.php';

$page_title = 'Daftar Lomba';

$q = trim($_GET['q'] ?? '');
$kat = (int) ($_GET['kategori'] ?? 0);
$status = trim($_GET['status'] ?? '');

$allowed_statuses = ['Dibuka', 'Ditutup', 'Selesai'];
$cats = $pdo->query("SELECT * FROM kategori_lomba ORDER BY nama_kategori ASC")->fetchAll();

$sql = "
    SELECT l.*, k.nama_kategori, t.nama_tingkat, p.nama_penyelenggara
    FROM lomba l
    LEFT JOIN kategori_lomba k ON l.id_kategori = k.id_kategori
    LEFT JOIN tingkat_lomba t ON l.id_tingkat = t.id_tingkat
    LEFT JOIN penyelenggara p ON l.id_penyelenggara = p.id_penyelenggara
    WHERE l.status_lomba IN ('Dibuka', 'Ditutup', 'Selesai')
";
$args = [];

if ($q !== '') {
    $sql .= " AND (l.nama_lomba LIKE ? OR l.deskripsi LIKE ?)";
    $args[] = "%$q%";
    $args[] = "%$q%";
}
if ($kat > 0) {
    $sql .= " AND l.id_kategori = ?";
    $args[] = $kat;
}
if (in_array($status, $allowed_statuses, true)) {
    $sql .= " AND l.status_lomba = ?";
    $args[] = $status;
}

$sql .= " ORDER BY FIELD(l.status_lomba, 'Dibuka', 'Ditutup', 'Selesai'), l.created_at DESC";

$s = $pdo->prepare($sql);
$s->execute($args);
$rows = $s->fetchAll();

$has_filter = ($q !== '' || $kat > 0 || $status !== '');

require 'includes/header.php';
?>

<div class="page-header">
    <div>
        <h1>Daftar Perlombaan</h1>
        <p>Temukan kesempatan kompetisi terbaik sesuai minat dan keahlianmu.</p>
    </div>
    <?php if (is_student()): ?>
        <a class="btn secondary btn-sm" href="mahasiswa/usulan.php">+ Usulkan Info Lomba</a>
    <?php elseif (is_admin()): ?>
        <a class="btn btn-sm" href="admin/lomba.php">+ Kelola Data Lomba</a>
    <?php endif; ?>
</div>

<form method="get" class="filter-bar">
    <div class="filter-field">
        <label for="q">Kata Kunci</label>
        <input id="q" name="q" placeholder="Cari nama atau deskripsi lomba..." value="<?= e($q) ?>">
    </div>
    <div class="filter-field">
        <label for="kategori">Kategori</label>
        <select id="kategori" name="kategori">
            <option value="">Semua Kategori</option>
            <?php foreach ($cats as $c): ?>
                <option value="<?= (int) $c['id_kategori'] ?>" <?= $kat === (int) $c['id_kategori'] ? 'selected' : '' ?>>
                    <?= e($c['nama_kategori']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="filter-field">
        <label for="status">Status</label>
        <select id="status" name="status">
            <option value="">Semua Status</option>
            <?php foreach ($allowed_statuses as $st): ?>
                <option value="<?= e($st) ?>" <?= $status === $st ? 'selected' : '' ?>><?= e($st) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="filter-actions">
        <button class="btn" type="submit">Cari</button>
        <?php if ($has_filter): ?>
            <a class="btn outline" href="lomba.php">Reset</a>
        <?php endif; ?>
    </div>
</form>

<div class="results-meta">
    <span>Menampilkan <strong><?= count($rows) ?></strong> perlombaan<?= $has_filter ? ' dari hasil filter' : '' ?></span>
</div>

<?php if (!$rows): ?>
    <div class="empty-box">
        <div class="empty-icon" aria-hidden="true">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
            </svg>
        </div>
        <h3>Perlombaan Tidak Ditemukan</h3>
        <p class="muted">Belum ada data lomba yang cocok dengan kriteria pencarian Anda.</p>
        <?php if ($has_filter): ?>
            <div style="margin-top:16px">
                <a class="btn btn-sm secondary" href="lomba.php">Tampilkan Semua Lomba</a>
            </div>
        <?php endif; ?>
    </div>
<?php else: ?>
    <div class="grid-3">
        <?php foreach ($rows as $l): ?>
            <article class="lomba-card">
                <div>
                    <div class="lomba-card-top">
                        <span class="badge blue"><?= e($l['nama_kategori'] ?? 'Umum') ?></span>
                        <span class="badge <?= e(status_badge_class($l['status_lomba'])) ?>"><?= e($l['status_lomba']) ?></span>
                    </div>
                    <h3><a href="lomba_detail.php?id=<?= (int) $l['id_lomba'] ?>"><?= e($l['nama_lomba']) ?></a></h3>
                    <div class="lomba-org">
                        <?= e($l['nama_tingkat'] ?? 'Tingkat Umum') ?>
                        · <?= e($l['nama_penyelenggara'] ?? 'Penyelenggara belum diisi') ?>
                    </div>
                    <p class="lomba-desc"><?= e(truncate_text($l['deskripsi'] ?? 'Klik detail lomba untuk melihat persyaratan dan jadwal lengkap.', 145)) ?></p>
                </div>

                <div>
                    <div class="lomba-meta">
                        <span>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                            Tutup: <?= e(format_tanggal($l['tanggal_tutup'])) ?>
                        </span>
                        <span>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                            <?= e($l['jenis_peserta'] ?? 'Individu/Tim') ?>
                        </span>
                    </div>
                    <div class="lomba-card-footer">
                        <span class="price-tag <?= ((float) $l['biaya_pendaftaran']) <= 0 ? 'free' : '' ?>">
                            <?= e(format_rupiah($l['biaya_pendaftaran'])) ?>
                        </span>
                        <a class="btn btn-sm" href="lomba_detail.php?id=<?= (int) $l['id_lomba'] ?>">Detail Lomba</a>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require 'includes/footer.php'; ?>
