<?php
require 'config/database.php';
require 'includes/functions.php';

if (!empty($_SESSION['user'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$old = [
    'nama' => '',
    'nim' => '',
    'angkatan' => '',
    'username' => '',
    'email' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['nama'] = trim($_POST['nama'] ?? '');
    $old['nim'] = trim($_POST['nim'] ?? '');
    $old['email'] = trim($_POST['email'] ?? '');
    $old['username'] = trim($_POST['username'] ?? '');
    $old['angkatan'] = trim($_POST['angkatan'] ?? '');
    $pass = $_POST['password'] ?? '';
    $angkatan = $old['angkatan'] !== '' ? $old['angkatan'] : null;

    try {
        $pdo->beginTransaction();

        $s = $pdo->prepare("INSERT INTO pengguna(id_peran, username, email, password_hash) VALUES(2, ?, ?, ?)");
        $s->execute([$old['username'], $old['email'], password_hash($pass, PASSWORD_DEFAULT)]);
        $uid = $pdo->lastInsertId();

        $s = $pdo->prepare("INSERT INTO mahasiswa(nim, id_pengguna, id_prodi, nama_lengkap, angkatan, email) VALUES(?, ?, 1, ?, ?, ?)");
        $s->execute([$old['nim'], $uid, $old['nama'], $angkatan, $old['email']]);

        $pdo->commit();
        flash('Akun mahasiswa berhasil dibuat. Silakan masuk menggunakan email dan password Anda.');
        header('Location: login.php');
        exit;
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        $error = 'Pendaftaran gagal. Pastikan NIM, username, dan email belum terdaftar sebelumnya.';
    }
}

$page_title = 'Daftar Akun Mahasiswa';
require 'includes/header.php';
?>

<div class="auth-wrap wide">
    <div class="form-card">
        <div class="auth-header">
            <div class="auth-icon" aria-hidden="true">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="8.5" cy="7" r="4"/>
                    <line x1="20" y1="8" x2="20" y2="14"/>
                    <line x1="23" y1="11" x2="17" y2="11"/>
                </svg>
            </div>
            <h2>Registrasi Mahasiswa</h2>
            <p class="muted">Lengkapi data berikut untuk membuat akun mahasiswa Pendidikan Ilmu Komputer.</p>
        </div>

        <?php if ($error): ?>
            <div class="alert error" role="alert">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                <span><?= e($error) ?></span>
            </div>
        <?php endif; ?>

        <form method="post">
            <label for="nama">Nama Lengkap</label>
            <input id="nama" name="nama" placeholder="Contoh: Budi Santoso" value="<?= e($old['nama']) ?>" required>

            <div class="form-row">
                <div>
                    <label for="nim">NIM</label>
                    <input id="nim" name="nim" placeholder="Contoh: 2301234" value="<?= e($old['nim']) ?>" required>
                </div>
                <div>
                    <label for="angkatan">Angkatan</label>
                    <input id="angkatan" type="number" name="angkatan" min="2000" max="2100" placeholder="<?= date('Y') ?>" value="<?= e($old['angkatan']) ?>">
                </div>
            </div>

            <div class="form-row">
                <div>
                    <label for="username">Username</label>
                    <input id="username" name="username" placeholder="username" value="<?= e($old['username']) ?>" required>
                </div>
                <div>
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" placeholder="nama@upi.edu" value="<?= e($old['email']) ?>" required>
                </div>
            </div>

            <label for="reg-password">Password <span class="muted" style="font-weight:400">(minimal 8 karakter)</span></label>
            <div class="pw-wrap">
                <input id="reg-password" type="password" name="password" minlength="8" placeholder="Minimal 8 karakter" required>
                <button type="button" class="pw-toggle" onclick="const i=document.getElementById('reg-password'); const show=i.type==='password'; i.type=show?'text':'password'; this.textContent=show?'Sembunyi':'Lihat';">Lihat</button>
            </div>

            <div class="form-actions">
                <button class="btn btn-lg btn-block" type="submit">Buat Akun Mahasiswa</button>
            </div>
        </form>

        <div class="auth-footer">
            Sudah punya akun? <a href="login.php">Masuk di sini</a>
        </div>
    </div>
</div>

<?php require 'includes/footer.php'; ?>
