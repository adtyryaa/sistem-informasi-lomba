<?php
require 'config/database.php';
require 'includes/functions.php';

require_login();

$page_title = 'Dashboard';
$u = $_SESSION['user'];

require 'includes/header.php';

if ($u['role'] === 'admin'):
    $stats = [];
    foreach (['lomba', 'mahasiswa', 'pendaftaran', 'usulan_lomba'] as $t) {
        $stats[$t] = (int) $pdo->query("SELECT COUNT(*) FROM $t")->fetchColumn();
    }
    $pending_reg = (int) $pdo->query("
        SELECT COUNT(*) FROM pendaftaran p
        JOIN status_pendaftaran s ON p.id_status = s.id_status
        WHERE s.nama_status = 'Menunggu Verifikasi'
    ")->fetchColumn();
    $pending_usul = (int) $pdo->query("SELECT COUNT(*) FROM usulan_lomba WHERE status_usulan = 'Menunggu'")->fetchColumn();
?>
    <section class="welcome-banner">
        <div>
            <h1>Dashboard Administrator</h1>
            <p>Kelola data perlombaan, verifikasi pendaftaran peserta, dan tinjau usulan kompetisi mahasiswa.</p>
        </div>
        <a class="btn light" href="admin/lomba.php">+ Kelola Data Lomba</a>
    </section>

    <div class="grid-4">
        <div class="stat-card">
            <span class="stat-icon" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/><path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/><path d="M4 22h16"/><path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/></svg>
            </span>
            <div>
                <div class="muted" style="font-size:13px;font-weight:600">Total Lomba</div>
                <div class="stat"><?= $stats['lomba'] ?></div>
            </div>
        </div>
        <div class="stat-card">
            <span class="stat-icon green" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </span>
            <div>
                <div class="muted" style="font-size:13px;font-weight:600">Mahasiswa Terdaftar</div>
                <div class="stat"><?= $stats['mahasiswa'] ?></div>
            </div>
        </div>
        <div class="stat-card">
            <span class="stat-icon orange" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
            </span>
            <div>
                <div class="muted" style="font-size:13px;font-weight:600">Total Pendaftaran</div>
                <div class="stat"><?= $stats['pendaftaran'] ?></div>
                <?php if ($pending_reg > 0): ?>
                    <small class="badge orange" style="margin-top:4px"><?= $pending_reg ?> menunggu</small>
                <?php endif; ?>
            </div>
        </div>
        <div class="stat-card">
            <span class="stat-icon purple" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
            </span>
            <div>
                <div class="muted" style="font-size:13px;font-weight:600">Usulan Lomba</div>
                <div class="stat"><?= $stats['usulan_lomba'] ?></div>
                <?php if ($pending_usul > 0): ?>
                    <small class="badge orange" style="margin-top:4px"><?= $pending_usul ?> menunggu</small>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="section-head">
        <h2>Menu Pengelolaan</h2>
    </div>
    <div class="grid">
        <div class="action-card">
            <div>
                <span class="action-icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                </span>
                <h3>Kelola Data Lomba</h3>
                <p class="muted">Tambah perlombaan baru, perbarui jadwal &amp; status pendaftaran, atau hapus informasi lomba.</p>
            </div>
            <div>
                <a class="btn" href="admin/lomba.php">Buka Kelola Lomba →</a>
            </div>
        </div>

        <div class="action-card">
            <div>
                <span class="action-icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                </span>
                <h3>Verifikasi Pendaftaran</h3>
                <p class="muted">Periksa pengajuan pendaftaran mahasiswa, ubah status verifikasi, dan berikan catatan admin.</p>
            </div>
            <div>
                <a class="btn" href="admin/pendaftaran.php">Verifikasi Peserta →</a>
            </div>
        </div>

        <div class="action-card">
            <div>
                <span class="action-icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                </span>
                <h3>Tinjau Usulan Lomba</h3>
                <p class="muted">Evaluasi rekomendasi informasi perlombaan baru yang dikirimkan oleh mahasiswa.</p>
            </div>
            <div>
                <a class="btn" href="admin/usulan.php">Lihat Usulan →</a>
            </div>
        </div>
    </div>

<?php elseif ($u['role'] === 'mahasiswa'):
    $s = $pdo->prepare("SELECT nim, nama_lengkap, angkatan FROM mahasiswa WHERE id_pengguna = ?");
    $s->execute([$u['id']]);
    $m = $s->fetch();
    $nim = $m['nim'] ?? '';

    $open_count = (int) $pdo->query("SELECT COUNT(*) FROM lomba WHERE status_lomba = 'Dibuka'")->fetchColumn();
    $my_reg = 0;
    $my_usul = 0;
    if ($nim !== '') {
        $st1 = $pdo->prepare("SELECT COUNT(*) FROM pendaftaran WHERE nim_pendaftar = ?");
        $st1->execute([$nim]);
        $my_reg = (int) $st1->fetchColumn();

        $st2 = $pdo->prepare("SELECT COUNT(*) FROM usulan_lomba WHERE nim = ?");
        $st2->execute([$nim]);
        $my_usul = (int) $st2->fetchColumn();
    }
?>
    <section class="welcome-banner">
        <div>
            <h1>Halo, <?= e($m['nama_lengkap'] ?? $u['username']) ?>!</h1>
            <p>
                Selamat datang di Portal Perlombaan Pendidikan Ilmu Komputer
                <?php if ($nim !== ''): ?>
                    · NIM <strong><?= e($nim) ?></strong><?= !empty($m['angkatan']) ? ' (Angkatan ' . e($m['angkatan']) . ')' : '' ?>
                <?php endif; ?>
            </p>
        </div>
        <a class="btn light" href="lomba.php">Jelajahi Lomba</a>
    </section>

    <div class="grid">
        <div class="stat-card">
            <span class="stat-icon" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            </span>
            <div>
                <div class="muted" style="font-size:13px;font-weight:600">Lomba Sedang Dibuka</div>
                <div class="stat"><?= $open_count ?></div>
            </div>
        </div>
        <div class="stat-card">
            <span class="stat-icon green" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            </span>
            <div>
                <div class="muted" style="font-size:13px;font-weight:600">Pendaftaran Saya</div>
                <div class="stat"><?= $my_reg ?></div>
            </div>
        </div>
        <div class="stat-card">
            <span class="stat-icon purple" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
            </span>
            <div>
                <div class="muted" style="font-size:13px;font-weight:600">Usulan Lomba Saya</div>
                <div class="stat"><?= $my_usul ?></div>
            </div>
        </div>
    </div>

    <div class="section-head">
        <h2>Layanan Mahasiswa</h2>
    </div>
    <div class="grid">
        <div class="action-card">
            <div>
                <span class="action-icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                </span>
                <h3>Jelajahi Lomba</h3>
                <p class="muted">Temukan berbagai kompetisi akademik dan teknologi sesuai bidang minat serta keahlianmu.</p>
            </div>
            <div>
                <a class="btn" href="lomba.php">Cari Perlombaan →</a>
            </div>
        </div>

        <div class="action-card">
            <div>
                <span class="action-icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                </span>
                <h3>Pendaftaran Saya</h3>
                <p class="muted">Pantau perkembangan verifikasi lomba yang telah kamu daftarkan beserta catatan dari admin.</p>
            </div>
            <div>
                <a class="btn" href="mahasiswa/pendaftaran.php">Lihat Pendaftaran →</a>
            </div>
        </div>

        <div class="action-card">
            <div>
                <span class="action-icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                </span>
                <h3>Usulkan Lomba</h3>
                <p class="muted">Punya info kompetisi yang belum terdaftar di portal? Kirimkan usulan agar ditinjau admin.</p>
            </div>
            <div>
                <a class="btn" href="mahasiswa/usulan.php">Buat Usulan →</a>
            </div>
        </div>
    </div>

<?php else:
    $s = $pdo->prepare("SELECT nip, nama_lengkap, bidang_keahlian FROM dosen WHERE id_pengguna = ?");
    $s->execute([$u['id']]);
    $d = $s->fetch();
    $team_count = 0;
    if (!empty($d['nip'])) {
        $st = $pdo->prepare("SELECT COUNT(*) FROM dosen_tim WHERE nip = ?");
        $st->execute([$d['nip']]);
        $team_count = (int) $st->fetchColumn();
    }
?>
    <section class="welcome-banner">
        <div>
            <h1>Dashboard Dosen Pembimbing</h1>
            <p>
                Selamat datang, <strong><?= e($d['nama_lengkap'] ?? $u['username']) ?></strong>
                <?= !empty($d['bidang_keahlian']) ? ' · ' . e($d['bidang_keahlian']) : '' ?>
            </p>
        </div>
        <a class="btn light" href="dosen/tim.php">Lihat Tim Bimbingan</a>
    </section>

    <div class="grid">
        <div class="action-card">
            <div>
                <span class="action-icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </span>
                <h3>Daftar Tim Bimbingan (<?= $team_count ?>)</h3>
                <p class="muted">Pantau daftar tim mahasiswa yang berada di bawah bimbingan Anda pada berbagai perlombaan.</p>
            </div>
            <div>
                <a class="btn" href="dosen/tim.php">Buka Tim Bimbingan →</a>
            </div>
        </div>

        <div class="action-card">
            <div>
                <span class="action-icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                </span>
                <h3>Katalog Perlombaan</h3>
                <p class="muted">Telusuri daftar perlombaan terbaru yang sedang dibuka bagi mahasiswa Pendidikan Ilmu Komputer.</p>
            </div>
            <div>
                <a class="btn secondary" href="lomba.php">Lihat Daftar Lomba →</a>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php require 'includes/footer.php'; ?>
