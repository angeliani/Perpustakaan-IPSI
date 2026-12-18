<?php
// views/partials/navbar.php
// $akun = array|null (dari getAkunLogin())
// $activePage = string (beranda|pencarian|peminjaman|pengembalian|riwayat|registrasi|login)

if (!isset($akun))       $akun       = null;
if (!isset($activePage)) $activePage = '';

$root = $root ?? ''; // path prefix ke root, mis: '../' kalau di subfolder
?>
<nav class="navbar">
    <a class="navbar-brand" href="<?= $root ?>index.php">
        Perpustakaan <span>UB</span>
    </a>
    <ul class="nav-links">
        <li><a href="<?= $root ?>index.php" class="<?= $activePage==='beranda'?'active':'' ?>">Beranda</a></li>
        <li><a href="<?= $root ?>pencarian/pencarian.php?aksi=read" class="<?= $activePage==='pencarian'?'active':'' ?>">Cari Buku</a></li>

        <?php if ($akun): ?>
            <li><a href="<?= $root ?>peminjaman/peminjaman.php?aksi=read" class="<?= $activePage==='peminjaman'?'active':'' ?>">Pinjam Buku</a></li>
            <li><a href="<?= $root ?>auth/riwayat.php?aksi=read" class="<?= $activePage==='riwayat'?'active':'' ?>">Riwayat</a></li>
            <li><a href="<?= $root ?>auth/pengembalian.php?aksi=read" class="<?= $activePage==='pengembalian'?'active':'' ?>">Kembalikan</a></li>
            <li>
                <span class="nav-user">
                    Halo, <span class="nav-user-name"><?= htmlspecialchars(explode(' ', $akun['nama'])[0]) ?></span>
                </span>
            </li>
            <li><a href="<?= $root ?>index.php?fitur=logout" class="btn-nav-outline">Keluar</a></li>
        <?php else: ?>
            <li><a href="<?= $root ?>auth/registrasi.php?aksi=read" class="btn-nav-outline <?= $activePage==='registrasi'?'active':'' ?>">Registrasi</a></li>
            <li><a href="<?= $root ?>auth/login.php?aksi=read" class="btn-nav-filled <?= $activePage==='login'?'active':'' ?>">Login</a></li>
        <?php endif; ?>
    </ul>
</nav>
