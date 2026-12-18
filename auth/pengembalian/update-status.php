<?php
// auth/pengembalian/update-status.php

/**
 * SR-06.3: Update status peminjaman menjadi 'dikembalikan'
 *          dan set tanggal_kembali aktual ke hari ini.
 */
function updateStatusPengembalian($id_pinjam) {
    $conn      = getKoneksi();
    $id_pinjam = (int)$id_pinjam;
    $today     = date('Y-m-d');

    $result = mysqli_query($conn,
        "UPDATE peminjaman
         SET status          = 'dikembalikan',
             tanggal_kembali = '$today'
         WHERE id_pinjam = $id_pinjam
           AND status    = 'dipinjam'"
    );

    $affected = mysqli_affected_rows($conn);
    mysqli_close($conn);

    if (!$result || $affected === 0) {
        return ['errors' => ['Gagal memperbarui status peminjaman. Mungkin sudah dikembalikan.']];
    }

    return ['sukses' => true];
}
?>
