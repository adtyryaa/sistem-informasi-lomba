<?php
require 'config/database.php';
require 'includes/functions.php';

if (!empty($_SESSION['user'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$email_val = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email_val = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';

    $s = $pdo->prepare("
        SELECT p.*, r.nama_peran
        FROM pengguna p
        JOIN peran r ON p.id_peran = r.id_peran
        WHERE p.email = ? AND p.status_aktif = 1
    ");
    $s->execute([$email_val]);
    $u = $s->fetch();

    if ($u && password_verify($pass, $u['password_hash'])) {
        $_SESSION['user'] = [
            'id' => $u['id_pengguna'],
            'email' => $u['email'],
            'username' => $u['username'],
            'role' => $u['nama_peran'],
        ];
        header('Location: dashboard.php');
        exit;
    }
    $error = 'Email atau password yang Anda masukkan tidak sesuai.';
}

$page_title = 'Masuk';
require 'includes/header.php';
?>

<div class="auth-wrap">
    <div class="form-card">
        <div class="auth-header">
            <div class="auth-icon" aria-hidden="true">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
                    <polyline points="10 17 15 12 10 7"/>
                    <line x1="15" y1="12" x2="3" y2="12"/>
                </svg>
            </div>
            <h2>Masuk ke Akun</h2>
            <p class="muted">Gunakan akun mahasiswa, dosen pembimbing, atau admin.</p>
        </div>

        <?php if ($error): ?>
            <div class="alert error" role="alert">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                <span><?= e($error) ?></span>
            </div>
        <?php endif; ?>

        <form method="post">
            <label for="email">Alamat Email</label>
            <input id="email" type="email" name="email" placeholder="nama@upi.edu" value="<?= e($email_val) ?>" required autofocus>

            <label for="password">Password</label>
            <div class="pw-wrap">
                <input id="password" type="password" name="password" placeholder="Masukkan password" required>
                <button type="button" class="pw-toggle" onclick="const i=document.getElementById('password'); const show=i.type==='password'; i.type=show?'text':'password'; this.textContent=show?'Sembunyi':'Lihat';">Lihat</button>
            </div>

            <div class="form-actions">
                <button class="btn btn-lg btn-block" type="submit">Masuk Sekarang</button>
            </div>
        </form>

        <div class="auth-footer">
            Belum memiliki akun? <a href="register.php">Daftar sebagai mahasiswa</a>
        </div>
    </div>
</div>

<?php require 'includes/footer.php'; ?>
