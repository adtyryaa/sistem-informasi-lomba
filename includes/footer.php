</main>

<footer class="site-footer">
    <div class="footer-inner">
        <div class="footer-brand">
            <div class="brand-row">
                <span class="brand-mark sm" aria-hidden="true">PIK</span>
                <div>
                    <strong>Sistem Informasi Lomba PIK UPI</strong>
                    <p>Portal pusat informasi kompetisi, pendaftaran, dan pembinaan prestasi mahasiswa Program Studi Pendidikan Ilmu Komputer, FPMIPA Universitas Pendidikan Indonesia.</p>
                </div>
            </div>
        </div>
        <div class="footer-links">
            <div>
                <h4>Menu Utama</h4>
                <a href="<?= e(base_url('index.php')) ?>">Beranda</a>
                <a href="<?= e(base_url('lomba.php')) ?>">Daftar Perlombaan</a>
                <?php if (!empty($_SESSION['user'])): ?>
                    <a href="<?= e(base_url('dashboard.php')) ?>">Dashboard Saya</a>
                <?php else: ?>
                    <a href="<?= e(base_url('login.php')) ?>">Masuk Akun</a>
                    <a href="<?= e(base_url('register.php')) ?>">Registrasi Mahasiswa</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <span>© <?= date('Y') ?> Sistem Informasi Lomba · Program Studi Pendidikan Ilmu Komputer UPI Bandung</span>
    </div>
</footer>
</body>
</html>
