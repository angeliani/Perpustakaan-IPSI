<?php
// auth/riwayat/tampilkan-riwayat.php

/**
 * SR-07.1 : Tampilkan daftar riwayat peminjaman beserta status.
 * SR-07.3 : Tampilkan pesan jika belum ada riwayat.
 */
function tampilkanRiwayat($riwayat, $filter = 'semua', $pesan = '') {
    $filterLabels = [
        'semua'    => 'Semua',
        'aktif'    => 'Aktif',
        'selesai'  => 'Selesai',
        'terlambat'=> 'Terlambat',
    ];
    ?>

    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <a href="../index.php">Beranda</a>
        <span>›</span>
        <span>Riwayat Peminjaman</span>
    </div>

    <?php if ($pesan): ?>
        <div class="alert alert-info">
            <span class="alert-icon">ℹ️</span> <?= htmlspecialchars($pesan) ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-title">Riwayat Peminjaman Saya</div>

        <!-- Filter tabs -->
        <div class="filter-tabs">
            <?php foreach ($filterLabels as $key => $label): ?>
                <a class="filter-tab <?= $filter === $key ? 'active' : '' ?>"
                   href="riwayat.php?aksi=read&filter=<?= $key ?>">
                    <?= $label ?>
                </a>
            <?php endforeach; ?>
        </div>

        <?php if (empty($riwayat)): ?>
            <!-- SR-07.3: belum ada riwayat -->
            <?php if ($filter === 'semua'): ?>
                <div class="empty-state">
                    <span class="icon">📋</span>
                    <p>Belum ada riwayat peminjaman.<br>
                       <a href="../peminjaman/peminjaman.php?aksi=read">Mulai pinjam buku sekarang!</a>
                    </p>
                </div>
            <?php else: ?>
                <div class="alert alert-info">
                    <span class="alert-icon">ℹ️</span>
                    Tidak ada riwayat dengan status "<strong><?= $filterLabels[$filter] ?></strong>".
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul Buku</th>
                        <th>Tgl Pinjam</th>
                        <th>Tgl Kembali</th>
                        <th>Lama</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php $no = 1; foreach ($riwayat as $r): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><strong><?= htmlspecialchars($r['judul']) ?></strong></td>
                        <td><?= date('d M Y', strtotime($r['tanggal_pinjam'])) ?></td>
                        <td>
                            <?= $r['tanggal_kembali']
                                ? date('d M Y', strtotime($r['tanggal_kembali']))
                                : '<span class="text-muted">—</span>' ?>
                        </td>
                        <td><?= (int)$r['lama_pinjam'] ?> hr</td>
                        <td>
                            <span class="badge <?= $r['badge_class'] ?>">
                                <?= htmlspecialchars($r['status_tampil']) ?>
                            </span>
                        </td>
                        <td>
                            <a class="action-link action-link-detail"
                               href="riwayat.php?aksi=detail&id_pinjam=<?= (int)$r['id_pinjam'] ?>">
                               Lihat Detail
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            </div>

            <p class="text-muted" style="margin-top:.7rem; font-size:.82rem;">
                Menampilkan 1–<?= count($riwayat) ?> dari <?= count($riwayat) ?> riwayat
            </p>
        <?php endif; ?>
    </div>
    <?php
}
?>
