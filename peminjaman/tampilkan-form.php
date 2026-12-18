<?php
// peminjaman/tampilkan-form.php

function tampilkanFormPinjam($errors = [], $daftarPinjam = [], $bukuDipilih = null, $pesan = '') {
    global $akun, $activePage, $root;
    ?>
    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <a href="../index.php">Beranda</a>
        <span>›</span>
        <span>Peminjaman Buku</span>
    </div>

    <!-- Pesan sukses -->
    <?php if ($pesan === 'pinjam_berhasil'): ?>
        <div class="alert alert-success">
            <span class="alert-icon">✅</span>
            <strong>Peminjaman Buku Anda telah dikonfirmasi!</strong>
            Cek riwayat peminjaman Anda di menu Riwayat.
        </div>
    <?php endif; ?>

    <div class="two-col" style="align-items:start;">

        <!-- Kolom Kiri: Form Cari & Pilih -->
        <div>
            <div class="card">
                <!-- Step 1: Cari Buku -->
                <div class="step-indicator">
                    <span class="step-badge">1</span>
                    <span class="step-label">Cari &amp; Pilih Buku</span>
                </div>

                <form method="GET" action="peminjaman.php" class="search-box" style="margin-bottom:.5rem;">
                    <input type="hidden" name="aksi" value="cari">
                    <input type="text" name="judul"
                           value="<?= htmlspecialchars($_GET['judul'] ?? '') ?>"
                           placeholder="Masukkan judul buku...">
                    <button type="submit" class="btn btn-primary">Cari</button>
                </form>

                <!-- Error buku tidak ditemukan -->
                <?php foreach ($errors as $e): ?>
                    <div class="alert alert-error" style="margin-top:.5rem;">
                        <span class="alert-icon">⚠️</span> <?= htmlspecialchars($e) ?>
                    </div>
                <?php endforeach; ?>

                <?php if ($bukuDipilih): ?>
                <!-- Step 2: Buku Terpilih + Input Lama Pinjam -->
                <div style="margin-top:1.1rem;">
                    <div class="step-indicator">
                        <span class="step-badge">2</span>
                        <span class="step-label">Buku Terpilih: <em><?= htmlspecialchars($bukuDipilih['judul']) ?></em></span>
                    </div>

                    <div class="book-chip">
                        📖 <?= htmlspecialchars($bukuDipilih['judul']) ?>
                        &nbsp;—&nbsp;
                        <span style="font-weight:400; font-size:.82rem;">
                            Stok: <?= (int)$bukuDipilih['stok'] ?>
                        </span>
                    </div>

                    <form method="POST" action="peminjaman.php?aksi=tambah">
                        <input type="hidden" name="id_buku" value="<?= (int)$bukuDipilih['id_buku'] ?>">
                        <input type="hidden" name="judul_buku" value="<?= htmlspecialchars($bukuDipilih['judul']) ?>">

                        <!-- Kirim ulang daftar yang sudah ada -->
                        <?php foreach ($daftarPinjam as $dp): ?>
                            <input type="hidden" name="daftar_id[]"    value="<?= (int)$dp['id_buku'] ?>">
                            <input type="hidden" name="daftar_judul[]" value="<?= htmlspecialchars($dp['judul']) ?>">
                            <input type="hidden" name="daftar_lama[]"  value="<?= (int)$dp['lama'] ?>">
                        <?php endforeach; ?>

                        <div class="form-group">
                            <label>Lama Peminjaman (hari) <span class="required">*</span></label>
                            <div style="display:flex; gap:.5rem; align-items:center;">
                                <input type="number" name="lama_pinjam" class="form-control"
                                       placeholder="Contoh: 3" min="1" max="3"
                                       style="max-width:120px;"
                                       value="<?= htmlspecialchars($_POST['lama_pinjam'] ?? '') ?>">
                                <span class="text-muted">Maks. 3 hari</span>
                            </div>
                            <!-- SR-05.4 -->
                            <div class="form-hint">Lama waktu peminjaman maksimal adalah 3 hari</div>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            ➕ Tambah ke Daftar
                        </button>
                    </form>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Kolom Kanan: Daftar & Konfirmasi -->
        <div>
            <div class="card">
                <div class="card-title">Daftar Buku yang Akan Dipinjam</div>

                <?php if (empty($daftarPinjam)): ?>
                    <div class="empty-state" style="padding:1.5rem 0;">
                        <span class="icon" style="font-size:2rem;">📋</span>
                        <p>Belum ada buku yang dipilih.</p>
                    </div>
                <?php else: ?>
                    <div class="table-wrapper" style="margin-bottom:1rem;">
                    <table>
                        <thead>
                            <tr>
                                <th>Judul Buku</th>
                                <th>Lama</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($daftarPinjam as $i => $dp): ?>
                            <tr>
                                <td><?= htmlspecialchars($dp['judul']) ?></td>
                                <td><?= (int)$dp['lama'] ?> hr</td>
                                <td>
                                    <!-- SR-05.6: hapus buku dari daftar -->
                                    <form method="POST" action="peminjaman.php?aksi=hapus"
                                          style="display:inline;">
                                        <?php foreach ($daftarPinjam as $j => $hdp): ?>
                                            <?php if ($j !== $i): ?>
                                                <input type="hidden" name="daftar_id[]"    value="<?= (int)$hdp['id_buku'] ?>">
                                                <input type="hidden" name="daftar_judul[]" value="<?= htmlspecialchars($hdp['judul']) ?>">
                                                <input type="hidden" name="daftar_lama[]"  value="<?= (int)$hdp['lama'] ?>">
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                        <button type="submit"
                                                class="action-link action-link-hapus"
                                                style="cursor:pointer;">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                    </div>

                    <p style="font-size:.88rem; font-weight:600; margin-bottom:1rem;">
                        Total: <strong><?= count($daftarPinjam) ?></strong> buku
                    </p>

                    <!-- SR-05.7: Konfirmasi Peminjaman -->
                    <form method="POST" action="peminjaman.php?aksi=konfirmasi">
                        <?php foreach ($daftarPinjam as $dp): ?>
                            <input type="hidden" name="daftar_id[]"    value="<?= (int)$dp['id_buku'] ?>">
                            <input type="hidden" name="daftar_judul[]" value="<?= htmlspecialchars($dp['judul']) ?>">
                            <input type="hidden" name="daftar_lama[]"  value="<?= (int)$dp['lama'] ?>">
                        <?php endforeach; ?>
                        <button type="submit" class="btn btn-success btn-full">
                            ✅ Konfirmasi Peminjaman
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>

    </div><!-- .two-col -->
    <?php
}
?>
