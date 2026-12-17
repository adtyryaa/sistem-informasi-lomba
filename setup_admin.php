<?php
// Jalankan sekali setelah import database, lalu HAPUS file ini dari folder web.
require 'config/database.php';
require 'includes/functions.php';

$email = 'admin@pikom.upi.edu';
$username = 'admin';
$password = 'Admin123!';

$s = $pdo->prepare("SELECT id_pengguna FROM pengguna WHERE email = ?");
$s->execute([$email]);
$already = (bool) $s->fetch();

if (!$already) {
    $s = $pdo->prepare("
        INSERT INTO pengguna(id_peran, username, email, password_hash)
        VALUES((SELECT id_peran FROM peran WHERE nama_peran = 'admin'), ?, ?, ?)
    ");
    $s->execute([$username, $email, password_hash($password, PASSWORD_DEFAULT)]);
}

$page_title = 'Setup Admin';
require 'includes/header.php';
?>

<div class="state-card">
    <div class="state-icon">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
        </svg>
    </div>
    <?php if ($already): ?>
        <h1>Akun Admin Sudah Ada</h1>
        <p class="muted">Akun administrator (<strong><?= e($email) ?></strong>) telah terdaftar di database. Demi keamanan, segera hapus berkas <code>setup_admin.php</code> dari server.</p>
    <?php else: ?>
        <h1>Akun Admin Berhasil Dibuat</h1>
        <p class="muted">Gunakan kredensial awal berikut untuk masuk, lalu segera hapus berkas <code>setup_admin.php</code>:</p>
        <div class="card" style="text-align:left;margin-top:16px;padding:16px;background:var(--bg)">
            <div><strong>Email:</strong> <?= e($email) ?></div>
            <div><strong>Password:</strong> <?= e($password) ?></div>
        </div>
    <?php endif; ?>
    <div class="state-actions">
        <a class="btn" href="login.php">Ke Halaman Masuk</a>
    </div>
</div>

<?php require 'includes/footer.php'; ?>
