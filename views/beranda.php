<?php
// views/beranda.php
// Variabel yang tersedia: $buku[], $akun, $total, $totalPages, $page, $keyword
$root       = '';
$activePage = 'beranda';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda — Perpustakaan UB</title>
    <link rel="stylesheet" href="<?= $root ?>assets/css/style.css">
</head>
<body>

<?php include __DIR__ . '/partials/navbar.php'; ?>

<div class="main-content">

    <!-- Hero Banner -->
    <div class="hero-banner">
        <h1>Sistem Peminjaman Buku Perpustakaan</h1>
        <p>Temukan dan pinjam buku yang Anda butuhkan. Login atau daftar untuk memulai.</p>
    </div>

    <!-- Info alert kalau belum login -->
    <?php if (!$akun): ?>
    <div class="alert alert-info">
        <span class="alert-icon">ℹ️</span>
        <span>Anda belum login. Anda hanya dapat melihat daftar buku.
              <a href="auth/login.php?aksi=read"><strong>Login</strong></a> atau
              <a href="auth/registrasi.php?aksi=read"><strong>daftar</strong></a> untuk dapat meminjam buku.</span>
    </div>
    <?php endif; ?>

    <!-- Pesan notifikasi -->
    <?php
    $pesan = $_GET['pesan'] ?? '';
    if ($pesan === 'login_berhasil'): ?>
        <div class="alert alert-success"><span class="alert-icon">✅</span> Login berhasil! Selamat datang, <?= htmlspecialchars($akun['nama'] ?? '') ?>.</div>
    <?php elseif ($pesan === 'logout_berhasil'): ?>
        <div class="alert alert-info"><span class="alert-icon">👋</span> Anda telah berhasil logout.</div>
    <?php elseif ($pesan === 'registrasi_berhasil'): ?>
        <div class="alert alert-success"><span class="alert-icon">✅</span> Registrasi berhasil, silahkan login.</div>
    <?php endif; ?>

    <!-- Search Box -->
    <div class="card">
        <div class="card-title">Pencarian Buku</div>
        <form method="GET" action="index.php" class="search-box">
            <input type="hidden" name="fitur" value="beranda">
            <input type="text" name="q" value="<?= htmlspecialchars($keyword ?? '') ?>"
                   placeholder="Masukkan judul buku...">
            <button type="submit" class="btn btn-primary">🔍 Cari</button>
            <a href="index.php" class="btn btn-secondary">Reset</a>
        </form>
    </div>

    <!-- Daftar Buku -->
    <div class="card">
        <div class="card-title">Daftar Buku Tersedia</div>

        <?php if (empty($buku)): ?>
            <div class="empty-state">
                <span class="icon">📭</span>
                <p>Tidak ada buku yang ditemukan<?= ($keyword ?? '') !== '' ? ' untuk kata kunci "<strong>'.htmlspecialchars($keyword).'</strong>"' : '' ?>.</p>
            </div>
        <?php else: ?>
        <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Tahun</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php $no = (($page - 1) * 5) + 1; foreach ($buku as $b): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><strong><?= htmlspecialchars($b['judul']) ?></strong></td>
                    <td><?= htmlspecialchars($b['pengarang']) ?></td>
                    <td><?= htmlspecialchars($b['tahun_terbit'] ?? '-') ?></td>
                    <td><?= (int)$b['stok'] ?></td>
                    <td>
                        <?php if ($b['stok'] > 0): ?>
                            <span class="badge badge-success">Tersedia</span>
                        <?php else: ?>
                            <span class="badge badge-danger">Dipinjam</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="action-links">
                            <a class="action-link action-link-detail"
                               href="pencarian/pencarian.php?aksi=detail&id=<?= (int)$b['id_buku'] ?>">Detail</a>
                            <?php if ($akun && $b['stok'] > 0): ?>
                            <a class="action-link action-link-pinjam"
                               href="peminjaman/peminjaman.php?aksi=read&id=<?= (int)$b['id_buku'] ?>">Pinjam</a>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>

        <!-- Pagination -->
        <div style="display:flex; align-items:center; margin-top:.85rem; flex-wrap:wrap; gap:.5rem;">
            <span class="pagination-info">
                Menampilkan <?= (($page-1)*5)+1 ?>–<?= min($page*5, $total) ?> dari <?= $total ?> buku
            </span>
            <div class="pagination">
                <?php if ($page > 1): ?>
                    <a href="?fitur=beranda&page=<?= $page-1 ?><?= $keyword ? '&q='.urlencode($keyword) : '' ?>">&lsaquo;</a>
                <?php else: ?>
                    <span class="disabled">&lsaquo;</span>
                <?php endif; ?>

                <?php for ($i = max(1,$page-2); $i <= min($totalPages, $page+2); $i++): ?>
                    <?php if ($i === $page): ?>
                        <span class="active"><?= $i ?></span>
                    <?php else: ?>
                        <a href="?fitur=beranda&page=<?= $i ?><?= $keyword ? '&q='.urlencode($keyword) : '' ?>"><?= $i ?></a>
                    <?php endif; ?>
                <?php endfor; ?>

                <?php if ($page < $totalPages): ?>
                    <a href="?fitur=beranda&page=<?= $page+1 ?><?= $keyword ? '&q='.urlencode($keyword) : '' ?>">&rsaquo;</a>
                <?php else: ?>
                    <span class="disabled">&rsaquo;</span>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>

</div><!-- .main-content -->

<?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
