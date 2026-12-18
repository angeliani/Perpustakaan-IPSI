<?php
// auth/pengembalian/update-stok.php

/**
 * SR-06.5 : Perbarui stok buku di database setelah pengembalian dikonfirmasi.
 * SR-06.6 : Proses harus selesai < 1 menit (single UPDATE query).
 */
function updateStokBuku($id_buku) {
    $conn    = getKoneksi();
    $id_buku = (int)$id_buku;

    $result = mysqli_query($conn,
        "UPDATE buku
         SET stok     = stok + 1,
             tersedia = TRUE
         WHERE id_buku = $id_buku"
    );

    $affected = mysqli_affected_rows($conn);
    mysqli_close($conn);

    if (!$result || $affected === 0) {
        return ['errors' => ['Gagal memperbarui stok buku.']];
    }

    return ['sukses' => true];
}
?>
