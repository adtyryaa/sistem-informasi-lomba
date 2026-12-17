<?php
require 'config/database.php';
require 'includes/functions.php';

$id = (int) ($_GET['id'] ?? 0);
$s = $pdo->prepare("
    SELECT l.*, k.nama_kategori, t.nama_tingkat, p.nama_penyelenggara,
           lo.nama_tempat, lo.kota, lo.mode_pelaksanaan
    FROM lomba l
    LEFT JOIN kategori_lomba k ON l.id_kategori = k.id_kategori
    LEFT JOIN tingkat_lomba t ON l.id_tingkat = t.id_tingkat
    LEFT JOIN penyelenggara p ON l.id_penyelenggara = p.id_penyelenggara
    LEFT JOIN lokasi lo ON l.id_lokasi = lo.id_lokasi
    WHERE l.id_lomba = ?
");
$s->execute([$id]);
$l = $s->fetch();

if (!$l) {
    render_error_page(
        'Lomba Tidak Ditemukan',
        'Informasi perlombaan yang Anda cari tidak tersedia atau telah dihapus.',
        404,
        'lomba.php',
        'Kembali ke Daftar Lomba'
    );
}

$s = $pdo->prepare("SELECT * FROM tahapan_lomba WHERE id_lomba = ? ORDER BY urutan ASC, tanggal_mulai ASC");
$s->execute([$id]);
$tahapan = $s->fetchAll();

$s = $pdo->prepare("SELECT * FROM persyaratan_lomba WHERE id_lomba = ?");
$s->execute([$id]);
$syarat = $s->fetchAll();

$s = $pdo->prepare("SELECT * FROM link_pendaftaran WHERE id_lomba = ?");
$s->execute([$id]);
$links = $s->fetchAll();

$s = $pdo->prepare("SELECT * FROM hadiah_lomba WHERE id_lomba = ?");
$s->execute([$id]);
$hadiah = $s->fetchAll();

$lokasi_parts = array_filter([
    $l['nama_tempat'] ?? '',
    $l['kota'] ?? '',
]);
$lokasi_text = $lokasi_parts ? implode(', ', $lokasi_parts) : 'Belum ditentukan';
if (!empty($l['mode_pelaksanaan'])) {
    $lokasi_text = $l['mode_pelaksanaan'] . ($lokasi_parts ? ' · ' . implode(', ', $lokasi_parts) : '');
}

$peserta_text = $l['jenis_peserta'] ?? 'Individu/Tim';
if ((int) ($l['maks_anggota_tim'] ?? 1) > 1) {
    $peserta_text .= ' (Maks. ' . (int) $l['maks_anggota_tim'] . ' anggota)';
}

$page_title = $l['nama_lomba'];
require 'includes/header.php';
?>

<nav class="breadcrumb" aria-label="Breadcrumb">
    <a href="index.php">Beranda</a>
    <span class="sep">/</span>
    <a href="lomba.php">Daftar Lomba</a>
    <span class="sep">/</span>
    <span><?= e($l['nama_lomba']) ?></span>
</nav>

<div class="detail-layout">
    <div class="detail-main">
        <div class="detail-header-card">
            <div class="badge-row">
                <span class="badge blue"><?= e($l['nama_kategori'] ?? 'Umum') ?></span>
                <span class="badge <?= e(status_badge_class($l['status_lomba'])) ?>"><?= e($l['status_lomba']) ?></span>
                <?php if (!empty($l['nama_tingkat'])): ?>
                    <span class="badge"><?= e($l['nama_tingkat']) ?></span>
                <?php endif; ?>
            </div>
            <h1><?= e($l['nama_lomba']) ?></h1>
            <div class="detail-sub">
                <span>
                    <strong>Penyelenggara:</strong> <?= e($l['nama_penyelenggara'] ?? 'Belum dicantumkan') ?>
                </span>
                <?php if (!empty($l['mode_pelaksanaan'])): ?>
                    <span>· <strong>Mode:</strong> <?= e($l['mode_pelaksanaan']) ?></span>
                <?php endif; ?>
            </div>
        </div>

        <section class="detail-section">
            <h2>Deskripsi Perlombaan</h2>
            <?php if (!empty(trim((string) $l['deskripsi']))): ?>
                <p class="detail"><?= e($l['deskripsi']) ?></p>
            <?php else: ?>
                <p class="muted">Deskripsi lengkap perlombaan belum ditambahkan.</p>
            <?php endif; ?>
        </section>

        <section class="detail-section">
            <h2>Persyaratan Peserta</h2>
            <?php if ($syarat): ?>
                <ul class="check-list">
                    <?php foreach ($syarat as $x): ?>
                        <li><?= e($x['deskripsi_syarat']) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p class="muted">Persyaratan khusus belum ditambahkan pada sistem.</p>
            <?php endif; ?>
        </section>

        <section class="detail-section">
            <h2>Tahapan &amp; Jadwal Lomba</h2>
            <?php if ($tahapan): ?>
                <ul class="timeline">
                    <?php foreach ($tahapan as $x): ?>
                        <li>
                            <div class="timeline-title"><?= e($x['nama_tahapan']) ?></div>
                            <div class="timeline-date">
                                <?= e(format_tanggal($x['tanggal_mulai'])) ?> — <?= e(format_tanggal($x['tanggal_selesai'])) ?>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p class="muted">Rincian tahapan lomba belum tersedia.</p>
            <?php endif; ?>
        </section>

        <?php if ($hadiah): ?>
            <section class="detail-section">
                <h2>Hadiah &amp; Penghargaan</h2>
                <ul class="check-list">
                    <?php foreach ($hadiah as $h): ?>
                        <li>
                            <strong><?= e($h['peringkat'] ?? 'Penghargaan') ?>:</strong>
                            <?= e($h['bentuk_hadiah'] ?? '') ?>
                            <?= !empty($h['nilai_hadiah']) ? ' (' . e(format_rupiah($h['nilai_hadiah'])) . ')' : '' ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </section>
        <?php endif; ?>
    </div>

    <aside class="detail-sidebar">
        <div class="sticky-card">
            <h3>Ringkasan Pendaftaran</h3>
            <div class="info-list">
                <div class="info-item">
                    <small>Biaya Pendaftaran</small>
                    <strong class="<?= ((float) $l['biaya_pendaftaran']) <= 0 ? 'price-tag free' : '' ?>">
                        <?= e(format_rupiah($l['biaya_pendaftaran'])) ?>
                    </strong>
                </div>
                <div class="info-item">
                    <small>Jenis Kepesertaan</small>
                    <strong><?= e($peserta_text) ?></strong>
                </div>
                <div class="info-item">
                    <small>Tanggal Dibuka</small>
                    <strong><?= e(format_tanggal($l['tanggal_dibuka'])) ?></strong>
                </div>
                <div class="info-item">
                    <small>Batas Akhir Pendaftaran</small>
                    <strong><?= e(format_tanggal($l['tanggal_tutup'])) ?></strong>
                </div>
                <div class="info-item">
                    <small>Lokasi / Pelaksanaan</small>
                    <strong><?= e($lokasi_text) ?></strong>
                </div>
            </div>

            <?php if ($links): ?>
                <div class="ext-links">
                    <small class="muted" style="font-weight:600;font-size:12px">Tautan Eksternal Resmi</small>
                    <?php foreach ($links as $x): ?>
                        <a class="btn outline btn-sm btn-block" href="<?= e($x['url']) ?>" target="_blank" rel="noopener">
                            <?= e($x['keterangan'] ?: $x['jenis_link'] ?: 'Buka Tautan Lomba') ?> ↗
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if (is_student() && $l['status_lomba'] === 'Dibuka'): ?>
                <a class="btn btn-lg btn-block" href="mahasiswa/daftar_lomba.php?id=<?= (int) $id ?>">
                    Daftar Melalui Sistem
                </a>
            <?php elseif (empty($_SESSION['user']) && $l['status_lomba'] === 'Dibuka'): ?>
                <a class="btn btn-lg btn-block" href="login.php">
                    Masuk untuk Mendaftar
                </a>
                <p class="muted" style="font-size:12.5px;text-align:center;margin-top:10px">
                    Belum punya akun? <a href="register.php">Daftar akun mahasiswa</a>
                </p>
            <?php elseif (is_admin()): ?>
                <a class="btn secondary btn-block" href="admin/lomba.php?edit=<?= (int) $id ?>">
                    Edit Data Lomba Ini
                </a>
            <?php elseif ($l['status_lomba'] !== 'Dibuka'): ?>
                <div class="alert error" style="margin-bottom:0">
                    <span>Pendaftaran perlombaan ini sedang berstatus <strong><?= e($l['status_lomba']) ?></strong>.</span>
                </div>
            <?php endif; ?>
        </div>
    </aside>
</div>

<?php require 'includes/footer.php'; ?>
