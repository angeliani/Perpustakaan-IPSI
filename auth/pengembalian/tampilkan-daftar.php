<?php
// auth/pengembalian/tampilkan-daftar.php

/**
 * SR-06.1 : tampilkan daftar buku yang sedang dipinjam oleh anggota
 * SR-06.4 : tampilkan pesan jika tidak ada buku yang dipinjam
 */
function tampilkanDaftarPengembalian($id_akun, $errors = [], $pesan = '') {
    $conn = getKoneksi();

    // Ambil semua peminjaman aktif milik anggota ini
    $result = mysqli_query($conn,
        "SELECT p.id_pinjam, b.judul, b.id_buku,
                p.tanggal_pinjam, p.tanggal_kembali,
                p.lama_pinjam, p.status,
                dp.id_detail
         FROM peminjaman p
         JOIN detail_peminjaman dp ON p.id_pinjam = dp.id_pinjam
         JOIN buku b ON dp.id_buku = b.id_buku
         WHERE p.id_akun = $id_akun
           AND p.status = 'dipinjam'
         ORDER BY p.tanggal_pinjam DESC"
    );

    $daftar = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $daftar[] = $row;
    }
    mysqli_close($conn);

    // Cek keterlambatan
    $today = new DateTime();
    foreach ($daftar as &$d) {
        $jatuh_tempo = new DateTime($d['tanggal_kembali']);
        $selisih = $today->diff($jatuh_tempo);
        if ($today > $jatuh_tempo) {
            $d['terlambat']      = true;
            $d['hari_terlambat'] = (int)$selisih->days;
        } else {
            $d['terlambat']      = false;
            $d['hari_terlambat'] = 0;
        }
    }
    unset($d);

    return ['daftar' => $daftar, 'errors' => $errors, 'pesan' => $pesan];
}

function renderDaftarPengembalian($data) {
    $daftar = $data['daftar'];
    $errors = $data['errors'];
    $pesan  = $data['pesan'];
    ?>

    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <a href="../index.php">Beranda</a>
        <span>›</span>
        <span>Pengembalian Buku</span>
    </div>

    <!-- Pesan sukses SR-06.3 -->
    <?php if ($pesan === 'pengembalian_berhasil'): ?>
        <div class="alert alert-success">
            <span class="alert-icon">✅</span>
            <strong>Pengembalian buku berhasil dikonfirmasi!</strong>
            Terima kasih telah mengembalikan buku tepat waktu.
        </div>
    <?php endif; ?>

    <!-- Error messages -->
    <?php foreach ($errors as $e): ?>
        <div class="alert alert-error">
            <span class="alert-icon">⚠️</span> <?= htmlspecialchars($e) ?>
        </div>
    <?php endforeach; ?>

    <div class="card">
        <div class="card-title">Pengembalian Buku</div>
        <p class="text-muted mb-2" style="font-size:.87rem;">
            Pilih buku yang ingin dikembalikan dari daftar di bawah ini.
        </p>

        <?php if (empty($daftar)): ?>
            <!-- SR-06.4: tidak ada buku dipinjam -->
            <div class="alert alert-info">
                <span class="alert-icon">ℹ️</span>
                Tidak ada buku yang sedang dipinjam saat ini.
            </div>
        <?php else: ?>
            <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul Buku</th>
                        <th>Tgl Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php $no = 1; foreach ($daftar as $d): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><strong><?= htmlspecialchars($d['judul']) ?></strong></td>
                        <td><?= date('d M Y', strtotime($d['tanggal_pinjam'])) ?></td>
                        <td><?= date('d M Y', strtotime($d['tanggal_kembali'])) ?></td>
                        <td>
                            <?php if ($d['terlambat']): ?>
                                <span class="badge badge-danger">
                                    ⚠ Terlambat <?= $d['hari_terlambat'] ?> hari
                                </span>
                            <?php else: ?>
                                <span class="badge badge-success">Aktif</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="action-links">
                                <!-- SR-06.2: pilih buku untuk dikembalikan -->
                                <a class="action-link action-link-pilih"
                                   href="pengembalian.php?aksi=detail&id_pinjam=<?= (int)$d['id_pinjam'] ?>">
                                   Pilih
                                </a>
                                <a class="action-link action-link-detail"
                                   href="pengembalian.php?aksi=detail&id_pinjam=<?= (int)$d['id_pinjam'] ?>">
                                   Detail
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            </div>
        <?php endif; ?>
    </div>
    <?php
}
?>
