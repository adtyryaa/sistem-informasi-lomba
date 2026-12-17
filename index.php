<?php
require 'config/database.php';
require 'includes/functions.php';

$page_title = 'Beranda';
$q = $pdo->query("
    SELECT l.*, k.nama_kategori, t.nama_tingkat, p.nama_penyelenggara
    FROM lomba l
    LEFT JOIN kategori_lomba k ON l.id_kategori = k.id_kategori
    LEFT JOIN tingkat_lomba t ON l.id_tingkat = t.id_tingkat
    LEFT JOIN penyelenggara p ON l.id_penyelenggara = p.id_penyelenggara
    WHERE l.status_lomba = 'Dibuka'
    ORDER BY l.created_at DESC
    LIMIT 3
");
$lombas = $q->fetchAll();

require 'includes/header.php';
?>

<section class="hero">
    <div class="hero-content">
        <div class="eyebrow">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
            </svg>
            Pendidikan Ilmu Komputer · FPMIPA UPI Bandung
        </div>
        <h1>Temukan peluang kompetisi, raih prestasi, dan kembangkan potensimu.</h1>
        <p>Portal terpadu informasi perlombaan mahasiswa untuk menjelajahi kompetisi teknologi &amp; akademik, mendaftar secara terstruktur, serta memantau perjalanan prestasi dalam satu tempat.</p>
        <div class="hero-actions">
            <a class="btn btn-lg light" href="lomba.php">
                Jelajahi Perlombaan
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="5" y1="12" x2="19" y2="12"/>
                    <polyline points="12 5 19 12 12 19"/>
                </svg>
            </a>
            <?php if (!empty($_SESSION['user'])): ?>
                <a class="btn btn-lg hero-outline" href="dashboard.php">Buka Dashboard</a>
            <?php else: ?>
                <a class="btn btn-lg hero-outline" href="register.php">Buat Akun Mahasiswa</a>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="feature-strip" aria-label="Keunggulan portal">
    <div class="feature-item">
        <span class="feature-icon" aria-hidden="true">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
            </svg>
        </span>
        <div>
            <h3>Katalog Lomba Terpusat</h3>
            <p>Temukan berbagai kompetisi IT, desain, karya ilmiah, dan sains data.</p>
        </div>
    </div>
    <div class="feature-item">
        <span class="feature-icon" aria-hidden="true">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/>
            </svg>
        </span>
        <div>
            <h3>Pendaftaran Terdata</h3>
            <p>Daftar langsung melalui sistem agar tercatat resmi oleh program studi.</p>
        </div>
    </div>
    <div class="feature-item">
        <span class="feature-icon" aria-hidden="true">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>
            </svg>
        </span>
        <div>
            <h3>Pantau Status Verifikasi</h3>
            <p>Lihat perkembangan verifikasi dan catatan admin secara transparan.</p>
        </div>
    </div>
    <div class="feature-item">
        <span class="feature-icon" aria-hidden="true">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
        </span>
        <div>
            <h3>Usulkan Info Lomba</h3>
            <p>Bagikan rekomendasi kompetisi baru untuk dipublikasikan bagi mahasiswa lain.</p>
        </div>
    </div>
</section>

<div class="section-head">
    <div>
        <h2>Lomba Terbaru yang Dibuka</h2>
        <p class="muted" style="margin:4px 0 0;font-size:14px">Segera siapkan dirimu sebelum batas waktu pendaftaran berakhir.</p>
    </div>
    <a class="section-link" href="lomba.php">
        Lihat semua lomba
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>
        </svg>
    </a>
</div>

<?php if (!$lombas): ?>
    <div class="empty-box">
        <div class="empty-icon" aria-hidden="true">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
            </svg>
        </div>
        <h3>Belum Ada Lomba yang Dibuka</h3>
        <p class="muted">Saat ini belum ada perlombaan aktif yang dipublikasikan. <?php if (is_admin()): ?>Anda dapat menambahkan lomba baru melalui panel admin.<?php else: ?>Silakan cek kembali nanti atau usulkan informasi lomba melalui dashboard.<?php endif; ?></p>
        <?php if (is_admin()): ?>
            <div style="margin-top:16px">
                <a class="btn btn-sm" href="admin/lomba.php">+ Tambah Data Lomba</a>
            </div>
        <?php endif; ?>
    </div>
<?php else: ?>
    <div class="grid-3">
        <?php foreach ($lombas as $l): ?>
            <article class="lomba-card">
                <div>
                    <div class="lomba-card-top">
                        <span class="badge blue"><?= e($l['nama_kategori'] ?? 'Umum') ?></span>
                        <span class="badge <?= e(status_badge_class($l['status_lomba'])) ?>"><?= e($l['status_lomba']) ?></span>
                    </div>
                    <h3><a href="lomba_detail.php?id=<?= (int) $l['id_lomba'] ?>"><?= e($l['nama_lomba']) ?></a></h3>
                    <div class="lomba-org">
                        <?= e($l['nama_tingkat'] ?? 'Tingkat Umum') ?>
                        <?= !empty($l['nama_penyelenggara']) ? ' · ' . e($l['nama_penyelenggara']) : '' ?>
                    </div>
                    <p class="lomba-desc"><?= e(truncate_text($l['deskripsi'] ?? 'Klik detail untuk membaca informasi lengkap perlombaan ini.', 130)) ?></p>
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
                        <a class="btn btn-sm secondary" href="lomba_detail.php?id=<?= (int) $l['id_lomba'] ?>">Lihat Detail →</a>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require 'includes/footer.php'; ?>
