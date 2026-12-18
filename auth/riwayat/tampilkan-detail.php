<?php
// auth/riwayat/tampilkan-detail.php

/**
 * SR-07.2: Tampilkan detail riwayat peminjaman —
 *          judul buku, tanggal pinjam, lama pinjam, dan status.
 */
function tampilkanDetailRiwayat($detail) {
    if (!$detail) {
        echo '<div class="alert alert-error">
                <span class="alert-icon">❌</span>
                Data riwayat tidak ditemukan.
              </div>';
        return;
    }
    ?>
    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <a href="../index.php">Beranda</a><span>›</span>
        <a href="riwayat.php?aksi=read">Riwayat Peminjaman</a><span>›</span>
        <span>Detail Riwayat</span>
    </div>

    <div class="card">
        <div class="card-title">Detail Riwayat Peminjaman</div>

        <!-- Info buku -->
        <div style="background:var(--clr-gray-50); border:1px solid var(--clr-gray-200);
                    border-radius:8px; padding:1.25rem; margin-bottom:1.25rem;">
            <div style="font-size:.77rem; font-weight:700; text-transform:uppercase;
                        letter-spacing:.6px; color:var(--clr-gray-400); margin-bottom:.35rem;">
                Buku
            </div>
            <div style="font-size:1.15rem; font-weight:700; color:var(--clr-navy); margin-bottom:.2rem;">
                <?= htmlspecialchars($detail['judul']) ?>
            </div>
            <div style="font-size:.87rem; color:var(--clr-gray-600);">
                <?= htmlspecialchars($detail['pengarang']) ?>
            </div>
        </div>

        <!-- Detail transaksi -->
        <table class="book-meta-table" style="margin-bottom:1rem;">
            <tr>
                <td>ID Peminjaman</td>
                <td><code>#<?= (int)$detail['id_pinjam'] ?></code></td>
            </tr>
            <tr>
                <td>Tanggal Pinjam</td>
                <td><?= date('d M Y', strtotime($detail['tanggal_pinjam'])) ?></td>
            </tr>
            <tr>
                <td>Lama Pinjam</td>
                <td><?= (int)$detail['lama_pinjam'] ?> hari</td>
            </tr>
            <tr>
                <td>Jatuh Tempo</td>
                <td>
                    <?= date('d M Y', strtotime($detail['tanggal_kembali'])) ?>
                    <?php if ($detail['terlambat'] ?? false): ?>
                        <span class="badge badge-danger" style="margin-left:.4rem;">
                            Terlambat <?= $detail['hari_terlambat'] ?> hari
                        </span>
                    <?php endif; ?>
                </td>
            </tr>
            <tr>
                <td>Status</td>
                <td>
                    <span class="badge <?= $detail['badge_class'] ?>">
                        <?= htmlspecialchars($detail['status_tampil']) ?>
                    </span>
                </td>
            </tr>
        </table>

        <!-- Aksi lanjutan -->
        <div style="display:flex; gap:.75rem; flex-wrap:wrap;">
            <a href="riwayat.php?aksi=read" class="btn btn-secondary">
                ← Kembali ke Riwayat
            </a>

            <?php if ($detail['status'] === 'dipinjam'): ?>
                <!-- Shortcut ke halaman pengembalian -->
                <a href="pengembalian.php?aksi=detail&id_pinjam=<?= (int)$detail['id_pinjam'] ?>"
                   class="btn btn-primary">
                    🔄 Kembalikan Buku Ini
                </a>
            <?php endif; ?>

            <a href="../pencarian/pencarian.php?aksi=detail&id=<?= (int)$detail['id_buku'] ?>"
               class="btn btn-outline">
                📖 Lihat Detail Buku
            </a>
        </div>
    </div>
    <?php
}
?>
