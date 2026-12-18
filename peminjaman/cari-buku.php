<?php
// peminjaman/cari-buku.php

function cariBukuPeminjaman($judul) {
    $conn  = getKoneksi();
    $judul = mysqli_real_escape_string($conn, trim($judul));

    $result = mysqli_query($conn,
        "SELECT id_buku, judul, pengarang, stok, tersedia
         FROM buku
         WHERE judul LIKE '%$judul%'
         ORDER BY judul ASC"
    );

    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    mysqli_close($conn);

    return $data; // array kosong = SR-05.3 (tidak terdaftar)
}

function ambilSatoBuku($id_buku) {
    $conn = getKoneksi();
    $id   = (int) $id_buku;

    $result = mysqli_query($conn,
        "SELECT id_buku, judul, pengarang, stok, tersedia
         FROM buku WHERE id_buku = $id LIMIT 1"
    );
    $buku = mysqli_fetch_assoc($result);
    mysqli_close($conn);

    return $buku ?: null;
}
?>
