<?php
// auth/registrasi/tampilkan-form.php

function tampilkanFormRegistrasi($errors = [], $old = []) {
    $akun       = null;
    $activePage = 'registrasi';
    $root       = '../';
    include __DIR__ . '/../../views/partials/navbar.php';
    ?>
    <div class="auth-wrapper">
        <div class="auth-card">
            <div class="auth-logo">
                <span class="icon">📝</span>
                <h2>Registrasi Akun Baru</h2>
                <p>Daftarkan diri sebagai anggota perpustakaan</p>
            </div>

            <?php if (!empty($errors)): ?>
                <?php foreach ($errors as $err): ?>
                    <div class="alert alert-error">
                        <span class="alert-icon">⚠️</span>
                        <?= htmlspecialchars($err) ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

            <form method="POST" action="registrasi.php?aksi=daftar" novalidate>
                <div class="form-group">
                    <label>Nama Lengkap <span class="required">*</span></label>
                    <input type="text" name="nama" class="form-control <?= in_array('Nama lengkap wajib diisi.', $errors) ? 'error' : '' ?>"
                           placeholder="Masukkan nama lengkap Anda"
                           value="<?= htmlspecialchars($old['nama'] ?? '') ?>" autocomplete="name">
                </div>

                <div class="form-group">
                    <label>Nomor Anggota <span class="required">*</span></label>
                    <input type="text" name="nomor_anggota" class="form-control <?= in_array('Nomor anggota sudah terdaftar.', $errors) ? 'error' : '' ?>"
                           placeholder="Contoh: 245150707111024"
                           value="<?= htmlspecialchars($old['nomor_anggota'] ?? '') ?>" autocomplete="off">
                    <?php if (in_array('Nomor anggota sudah terdaftar.', $errors)): ?>
                        <div class="form-error">⚠️ Nomor anggota sudah terdaftar</div>
                    <?php else: ?>
                        <div class="form-hint">Nomor NIM/anggota perpustakaan Anda</div>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label>Email <span class="required">*</span></label>
                    <input type="email" name="email" class="form-control"
                           placeholder="Contoh: nama@student.ub.ac.id"
                           value="<?= htmlspecialchars($old['email'] ?? '') ?>" autocomplete="email">
                </div>

                <div class="form-group">
                    <label>Password <span class="required">*</span></label>
                    <input type="password" name="password" class="form-control"
                           placeholder="Minimal 8 karakter" autocomplete="new-password">
                    <div class="form-hint">Minimal 8 karakter</div>
                </div>

                <div class="form-group">
                    <label>Konfirmasi Password <span class="required">*</span></label>
                    <input type="password" name="konfirmasi_password" class="form-control"
                           placeholder="Ulangi password Anda" autocomplete="new-password">
                </div>

                <button type="submit" class="btn btn-primary btn-full" style="margin-top:.5rem;">
                    Daftar Sekarang
                </button>
            </form>

            <div class="auth-footer-link">
                Sudah punya akun? <a href="login.php?aksi=read"><strong>Login di sini</strong></a>
            </div>
        </div>
    </div>
    <?php
    include __DIR__ . '/../../views/partials/footer.php';
}
?>
