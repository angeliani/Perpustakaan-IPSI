<?php
// auth/login/tampilkan-form.php

function tampilkanFormLogin($errorMsg = '', $pesan = '') {
    $akun       = null;
    $activePage = 'login';
    $root       = '../';
    include __DIR__ . '/../../views/partials/navbar.php';
    ?>
    <div class="auth-wrapper">
        <div class="auth-card">
            <div class="auth-logo">
                <span class="icon">🔐</span>
                <h2>Masuk ke Akun</h2>
                <p>Login untuk mengakses fitur peminjaman buku</p>
            </div>

            <?php if ($pesan === 'registrasi_berhasil'): ?>
                <div class="alert alert-success">
                    <span class="alert-icon">✅</span>
                    Registrasi berhasil! Silahkan login dengan akun Anda.
                </div>
            <?php endif; ?>

            <?php if ($errorMsg): ?>
                <div class="alert alert-error">
                    <span class="alert-icon">⚠️</span>
                    <?= htmlspecialchars($errorMsg) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="login.php?aksi=masuk" novalidate>
                <div class="form-group">
                    <label>Nomor Anggota <span class="required">*</span></label>
                    <input type="text" name="nomor_anggota" class="form-control <?= $errorMsg ? 'error' : '' ?>"
                           placeholder="Masukkan nomor anggota" autocomplete="username"
                           value="<?= htmlspecialchars($_POST['nomor_anggota'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label>Password <span class="required">*</span></label>
                    <input type="password" name="password" class="form-control <?= $errorMsg ? 'error' : '' ?>"
                           placeholder="Masukkan password" autocomplete="current-password">
                </div>

                <button type="submit" class="btn btn-primary btn-full" style="margin-top:.5rem;">
                    Masuk
                </button>
            </form>

            <div class="auth-footer-link">
                Belum punya akun? <a href="registrasi.php?aksi=read"><strong>Daftar sekarang</strong></a>
            </div>

            <div class="alert alert-info" style="margin-top:1rem; font-size:.82rem;">
                <span class="alert-icon">ℹ️</span>
                Hanya anggota terdaftar yang dapat mengakses fitur peminjaman buku.
            </div>
        </div>
    </div>
    <?php
    include __DIR__ . '/../../views/partials/footer.php';
}
?>
