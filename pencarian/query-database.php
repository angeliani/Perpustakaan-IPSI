<?php
// pencarian/query-database.php

function cariBuku($kata_kunci) {
    $conn = getKoneksi(); // SR-03.4: jika koneksi gagal, getKoneksi() die dengan pesan error

    $keyword = mysqli_real_escape_string($conn, trim($kata_kunci));

    $result = mysqli_query($conn,
        "SELECT id_buku, judul, pengarang, tahun_terbit, stok, tersedia
         FROM buku
         WHERE judul LIKE '%$keyword%'
         ORDER BY judul ASC"
    );

    $buku = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $buku[] = $row;
    }

    mysqli_close($conn);

    // array kosong = tidak ditemukan → SR-03.3 ditangani di tampilkan-hasil
    return $buku;
}

function ambilDetailBuku($id_buku) {
    $conn = getKoneksi();
    $id   = (int) $id_buku;

    $result = mysqli_query($conn,
        "SELECT * FROM buku WHERE id_buku = $id LIMIT 1"
    );
    $buku = mysqli_fetch_assoc($result);
    mysqli_close($conn);

    return $buku ?: null; // null = tidak ditemukan
}

function ambilBukuTerkait($id_buku, $kategori = '', $limit = 4) {
    $conn  = getKoneksi();
    $id    = (int) $id_buku;
    $where = "id_buku != $id";

    if (!empty(trim($kategori))) {
        $kat    = mysqli_real_escape_string($conn, $kategori);
        $where .= " AND kategori LIKE '%$kat%'";
    }

    $result = mysqli_query($conn,
        "SELECT id_buku, judul, pengarang, stok
         FROM buku
         WHERE $where
         ORDER BY RAND()
         LIMIT $limit"
    );

    $list = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $list[] = $row;
    }
    mysqli_close($conn);
    return $list;
}
?>
