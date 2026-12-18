<?php
// pencarian/tampilkan-hasil.php

function tampilkanHasilPencarian($hasil, $keyword, $akun) {
    ?>
    <?php if (empty($hasil)): ?>
        <div class="alert alert-warning">
            <span class="alert-icon">⚠️</span>
            <?php if ($keyword !== ''): ?>
                Buku yang Anda cari tidak terdaftar dalam sistem.
                Coba kata kunci lain atau hubungi petugas perpustakaan.
            <?php else: ?>
                Masukkan kata kunci untuk mencari buku.
            <?php endif; ?>
        </div>
    <?php else: ?>
        <p class="text-muted mb-2">
            Menampilkan <strong><?= count($hasil) ?></strong> hasil pencarian
            untuk kata kunci: "<strong><?= htmlspecialchars($keyword) ?></strong>"
        </p>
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
            <?php $no = 1; foreach ($hasil as $b): ?>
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
                               href="pencarian.php?aksi=detail&id=<?= (int)$b['id_buku'] ?>">Detail</a>
                            <?php if ($akun && $b['stok'] > 0): ?>
                                <a class="action-link action-link-pinjam"
                                   href="../peminjaman/peminjaman.php?aksi=read&id=<?= (int)$b['id_buku'] ?>">Pinjam</a>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    <?php endif;
}

function tampilkanDetailBuku($buku, $akun) {
    if (!$buku) {
        echo '<div class="alert alert-error"><span class="alert-icon">❌</span> Buku tidak ditemukan.</div>';
        return;
    }

    $tersedia = $buku['stok'] > 0;
    $terkait  = ambilBukuTerkait($buku['id_buku'], $buku['kategori'] ?? '');
    ?>
    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <a href="../index.php">Beranda</a>
        <span>›</span>
        <a href="pencarian.php?aksi=read">Pencarian Buku</a>
        <span>›</span>
        <span>Detail Buku</span>
    </div>

    <div class="card">
        <div class="book-detail-grid">
            <!-- Cover placeholder -->
            <div>
                <div class="book-cover-placeholder">📖</div>
                <div style="margin-top:.85rem; text-align:center;">
                    <?php if ($tersedia): ?>
                        <span class="badge badge-success" style="font-size:.85rem; padding:.35rem .9rem;">
                            ✅ Tersedia &nbsp;|&nbsp; Stok: <?= (int)$buku['stok'] ?>
                        </span>
                    <?php else: ?>
                        <span class="badge badge-danger" style="font-size:.85rem; padding:.35rem .9rem;">
                            ❌ Stok Habis
                        </span>
                    <?php endif; ?>
                </div>

                <div style="margin-top:.85rem; text-align:center;">
                    <?php if ($akun && $tersedia): ?>
                        <!-- SR-04.2: arahkan ke form peminjaman dengan data buku terisi -->
                        <a class="btn btn-success btn-full"
                           href="../peminjaman/peminjaman.php?aksi=read&id=<?= (int)$buku['id_buku'] ?>">
                           📤 Pinjam Buku Ini
                        </a>
                    <?php elseif (!$akun): ?>
                        <!-- SR-04.3: tampilkan pesan login jika belum login -->
                        <div class="alert alert-warning" style="font-size:.82rem; text-align:left;">
                            <span class="alert-icon">🔒</span>
                            <a href="../auth/login.php?aksi=read"><strong>Login dulu</strong></a>
                            untuk meminjam buku.
                        </div>
                    <?php else: ?>
                        <div class="alert alert-error" style="font-size:.82rem; text-align:left;">
                            <span class="alert-icon">❌</span>
                            Buku sedang tidak tersedia.
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Detail info -->
            <div>
                <h2 style="font-family:var(--font-display); font-size:1.45rem; color:var(--clr-navy); margin-bottom:1rem;">
                    <?= htmlspecialchars($buku['judul']) ?>
                </h2>
                <table class="book-meta-table">
                    <tr><td>Penulis</td><td><?= htmlspecialchars($buku['pengarang']) ?></td></tr>
                    <tr><td>Penerbit</td><td><?= htmlspecialchars($buku['penerbit'] ?? '-') ?></td></tr>
                    <tr><td>Tahun Terbit</td><td><?= htmlspecialchars($buku['tahun_terbit'] ?? '-') ?></td></tr>
                    <tr><td>ISBN</td><td><?= htmlspecialchars($buku['isbn'] ?? '-') ?></td></tr>
                    <tr><td>Kategori</td><td><?= htmlspecialchars($buku['kategori'] ?? '-') ?></td></tr>
                    <tr><td>Jumlah Halaman</td><td><?= $buku['jumlah_halaman'] ? (int)$buku['jumlah_halaman'].' halaman' : '-' ?></td></tr>
                </table>

                <?php if (!empty($buku['deskripsi'])): ?>
                <div style="margin-top:1rem;">
                    <div class="section-label">Deskripsi</div>
                    <p style="font-size:.9rem; color:var(--clr-gray-600); line-height:1.7;">
                        <?= nl2br(htmlspecialchars($buku['deskripsi'])) ?>
                    </p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Buku Terkait -->
    <?php if (!empty($terkait)): ?>
    <div class="card">
        <div class="card-title">Buku Terkait</div>
        <div class="related-grid">
            <?php foreach ($terkait as $rel): ?>
            <div class="related-card">
                <div class="related-card-cover">📚</div>
                <div class="related-card-body">
                    <div class="related-card-title"><?= htmlspecialchars($rel['judul']) ?></div>
                    <div class="related-card-author"><?= htmlspecialchars($rel['pengarang']) ?></div>
                    <a class="action-link action-link-detail"
                       href="pencarian.php?aksi=detail&id=<?= (int)$rel['id_buku'] ?>">Detail</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
    <?php
}
?>
