<?php
// peminjaman/validasi.php

/**
 * Validasi data sebelum tambah satu buku ke daftar pinjam.
 * SR-05.4 : lama_pinjam maks 3 hari
 * SR-05.8 : total buku di daftar maks 10
 * SR-05.10: stok buku harus > 0
 */
function validasiTambahBuku($id_buku, $lama_pinjam, $daftarSaatIni) {
    $errors = [];

    // SR-05.4
    if ((int)$lama_pinjam < 1 || (int)$lama_pinjam > 3) {
        $errors[] = 'Lama waktu peminjaman maksimal adalah 3 hari.';
    }

    // SR-05.8: cek daftar + buku yang akan ditambah
    if (count($daftarSaatIni) >= 10) {
        $errors[] = 'Jumlah buku yang dipinjam melebihi batas maksimal 10 buku.';
        return $errors; // stop, tidak perlu cek stok
    }

    // Cek apakah buku sudah ada di daftar (duplikat)
    foreach ($daftarSaatIni as $d) {
        if ((int)$d['id_buku'] === (int)$id_buku) {
            $errors[] = 'Buku ini sudah ada di daftar peminjaman Anda.';
            return $errors;
        }
    }

    // SR-05.10: cek stok buku di database
    $conn   = getKoneksi();
    $id     = (int)$id_buku;
    $result = mysqli_query($conn, "SELECT stok FROM buku WHERE id_buku = $id LIMIT 1");
    $row    = mysqli_fetch_assoc($result);
    mysqli_close($conn);

    if (!$row || (int)$row['stok'] <= 0) {
        $errors[] = 'Stok buku tidak tersedia, tidak dapat dipinjam.';
    }

    return $errors;
}

/**
 * Validasi keseluruhan sebelum konfirmasi peminjaman.
 * SR-05.8 : total buku maks 10
 * SR-05.10: cek ulang stok semua buku
 */
function validasiKonfirmasi($daftar) {
    $errors = [];

    if (empty($daftar)) {
        $errors[] = 'Daftar peminjaman kosong.';
        return $errors;
    }

    // SR-05.8
    if (count($daftar) > 10) {
        $errors[] = 'Jumlah buku yang dipinjam melebihi batas maksimal 10 buku.';
    }

    // SR-05.10: cek stok semua buku
    $conn = getKoneksi();
    foreach ($daftar as $dp) {
        $id     = (int)$dp['id_buku'];
        $result = mysqli_query($conn, "SELECT judul, stok FROM buku WHERE id_buku = $id LIMIT 1");
        $row    = mysqli_fetch_assoc($result);
        if (!$row || (int)$row['stok'] <= 0) {
            $judul    = $row['judul'] ?? "ID $id";
            $errors[] = "Stok buku \"$judul\" tidak tersedia.";
        }
    }
    mysqli_close($conn);

    return $errors;
}
?>
