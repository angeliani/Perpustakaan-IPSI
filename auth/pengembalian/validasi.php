<?php
// auth/pengembalian/validasi.php

/**
 * SR-06.2: Validasi data peminjaman yang dipilih untuk dikembalikan.
 * Memastikan id_pinjam ada, milik akun yang benar, dan statusnya masih 'dipinjam'.
 */
function validasiPengembalian($id_pinjam, $id_akun) {
    $errors = [];

    if (empty($id_pinjam) || (int)$id_pinjam <= 0) {
        $errors[] = 'Data peminjaman tidak valid.';
        return $errors;
    }

    $conn      = getKoneksi();
    $id_pinjam = (int)$id_pinjam;
    $id_akun   = (int)$id_akun;

    $result = mysqli_query($conn,
        "SELECT id_pinjam, status, id_akun
         FROM peminjaman
         WHERE id_pinjam = $id_pinjam
           AND id_akun   = $id_akun
         LIMIT 1"
    );

    $row = mysqli_fetch_assoc($result);
    mysqli_close($conn);

    if (!$row) {
        $errors[] = 'Data peminjaman tidak ditemukan.';
        return $errors;
    }

    if ($row['status'] === 'dikembalikan') {
        $errors[] = 'Buku ini sudah dikembalikan sebelumnya.';
    }

    return $errors;
}

/**
 * Ambil detail satu transaksi peminjaman + info buku untuk halaman konfirmasi.
 */
function ambilDetailPengembalian($id_pinjam, $id_akun) {
    $conn      = getKoneksi();
    $id_pinjam = (int)$id_pinjam;
    $id_akun   = (int)$id_akun;

    $result = mysqli_query($conn,
        "SELECT p.id_pinjam, p.tanggal_pinjam, p.tanggal_kembali,
                p.lama_pinjam, p.status,
                b.id_buku, b.judul, b.pengarang,
                dp.id_detail
         FROM peminjaman p
         JOIN detail_peminjaman dp ON p.id_pinjam = dp.id_pinjam
         JOIN buku b ON dp.id_buku = b.id_buku
         WHERE p.id_pinjam = $id_pinjam
           AND p.id_akun   = $id_akun
         LIMIT 1"
    );

    $data = mysqli_fetch_assoc($result);
    mysqli_close($conn);

    if (!$data) return null;

    // Hitung keterlambatan
    $today       = new DateTime();
    $jatuh_tempo = new DateTime($data['tanggal_kembali']);
    if ($today > $jatuh_tempo) {
        $selisih             = $today->diff($jatuh_tempo);
        $data['terlambat']      = true;
        $data['hari_terlambat'] = (int)$selisih->days;
    } else {
        $data['terlambat']      = false;
        $data['hari_terlambat'] = 0;
    }

    return $data;
}
?>
