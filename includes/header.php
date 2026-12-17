<?php
require_once __DIR__ . '/functions.php';

$rel_script = current_rel_script();
if (!isset($active_nav)) {
    if ($rel_script === 'index.php') {
        $active_nav = 'beranda';
    } elseif (in_array($rel_script, ['lomba.php', 'lomba_detail.php', 'mahasiswa/daftar_lomba.php'], true)) {
        $active_nav = 'lomba';
    } elseif ($rel_script === 'login.php') {
        $active_nav = 'login';
    } elseif ($rel_script === 'register.php') {
        $active_nav = 'register';
    } else {
        $active_nav = 'dashboard';
    }
}

$current_user = $_SESSION['user'] ?? null;
$role_labels = [
    'admin' => 'Admin',
    'mahasiswa' => 'Mahasiswa',
    'dosen' => 'Dosen',
];
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= isset($page_title) ? e($page_title) . ' — ' : '' ?>Sistem Informasi Lomba PIK UPI</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <?php $css_ver = @filemtime(__DIR__ . '/../assets/style.css') ?: '2'; ?>
    <link rel="stylesheet" href="<?= e(base_url('assets/style.css')) ?>?v=<?= e($css_ver) ?>">
</head>
<body>
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="<?= e(base_url('index.php')) ?>">
            <span class="brand-mark" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/>
                    <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/>
                    <path d="M4 22h16"/>
                    <path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/>
                    <path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/>
                    <path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/>
                </svg>
            </span>
            <span class="brand-text">
                <strong>Sistem Informasi Lomba</strong>
                <small>Pendidikan Ilmu Komputer · UPI Bandung</small>
            </span>
        </a>

        <button class="nav-toggle" type="button" aria-label="Buka menu navigasi" aria-expanded="false" onclick="document.querySelector('.topbar-nav').classList.toggle('open'); this.setAttribute('aria-expanded', this.getAttribute('aria-expanded') === 'true' ? 'false' : 'true');">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <line x1="3" y1="6" x2="21" y2="6"/>
                <line x1="3" y1="12" x2="21" y2="12"/>
                <line x1="3" y1="18" x2="21" y2="18"/>
            </svg>
        </button>

        <nav class="topbar-nav" aria-label="Navigasi utama">
            <div class="nav-links">
                <a class="<?= $active_nav === 'beranda' ? 'active' : '' ?>" href="<?= e(base_url('index.php')) ?>">Beranda</a>
                <a class="<?= $active_nav === 'lomba' ? 'active' : '' ?>" href="<?= e(base_url('lomba.php')) ?>">Daftar Lomba</a>
                <?php if ($current_user): ?>
                    <a class="<?= $active_nav === 'dashboard' ? 'active' : '' ?>" href="<?= e(base_url('dashboard.php')) ?>">Dashboard</a>
                <?php endif; ?>
            </div>

            <div class="nav-auth">
                <?php if ($current_user): ?>
                    <a class="user-chip" href="<?= e(base_url('dashboard.php')) ?>" title="Buka Dashboard">
                        <span class="user-avatar"><?= e(strtoupper(substr((string) ($current_user['username'] ?? 'U'), 0, 1))) ?></span>
                        <span class="user-meta">
                            <strong><?= e($current_user['username'] ?? 'Pengguna') ?></strong>
                            <small><?= e($role_labels[$current_user['role'] ?? ''] ?? ucfirst((string) ($current_user['role'] ?? ''))) ?></small>
                        </span>
                    </a>
                    <a class="btn btn-sm ghost-danger" href="<?= e(base_url('logout.php')) ?>">Keluar</a>
                <?php else: ?>
                    <a class="nav-login <?= $active_nav === 'login' ? 'active' : '' ?>" href="<?= e(base_url('login.php')) ?>">Masuk</a>
                    <a class="btn btn-sm" href="<?= e(base_url('register.php')) ?>">Daftar Akun</a>
                <?php endif; ?>
            </div>
        </nav>
    </div>
</header>

<main class="container">
    <?php show_flash(); ?>
