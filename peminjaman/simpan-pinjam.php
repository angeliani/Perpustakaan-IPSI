<?php
// peminjaman/simpan-pinjam.php

/**
 * Menyimpan transaksi peminjaman ke database.
 * SR-05.7 : konfirmasi peminjaman
 * SR-05.9 : kurangi stok buku setelah dikonfirmasi
 * SR-05.11: harus selesai < 1 menit (dijamin oleh operasi DB yang ringan)
 */
function simpanPeminjaman($id_akun, $daftar) {
    $conn = getKoneksi();

    // Mulai transaction untuk konsistensi data
    mysqli_begin_transaction($conn);

    try {
        $tanggal_pinjam = date('Y-m-d');

        foreach ($daftar as $dp) {
            $id_buku    = (int)$dp['id_buku'];
            $lama_pinjam = (int)$dp['lama'];

            // Hitung tanggal kembali
            $tanggal_kembali = date('Y-m-d', strtotime("+$lama_pinjam days"));

            // INSERT ke tabel peminjaman
            $q1 = mysqli_query($conn,
                "INSERT INTO peminjaman (id_akun, tanggal_pinjam, tanggal_kembali, lama_pinjam, status)
                 VALUES ($id_akun, '$tanggal_pinjam', '$tanggal_kembali', $lama_pinjam, 'dipinjam')"
            );

            if (!$q1) throw new Exception('Gagal menyimpan peminjaman.');

            $id_pinjam = mysqli_insert_id($conn);

            // INSERT ke tabel detail_peminjaman
            $q2 = mysqli_query($conn,
                "INSERT INTO detail_peminjaman (id_pinjam, id_buku, jumlah)
                 VALUES ($id_pinjam, $id_buku, 1)"
            );

            if (!$q2) throw new Exception('Gagal menyimpan detail peminjaman.');

            // SR-05.9: Kurangi stok buku
            $q3 = mysqli_query($conn,
                "UPDATE buku
                 SET stok = stok - 1,
                     tersedia = IF(stok - 1 > 0, TRUE, FALSE)
                 WHERE id_buku = $id_buku AND stok > 0"
            );

            if (!$q3 || mysqli_affected_rows($conn) === 0) {
                throw new Exception('Stok buku sudah habis saat konfirmasi.');
            }
        }

        mysqli_commit($conn);
        mysqli_close($conn);
        return ['sukses' => 'Peminjaman Buku Anda telah dikonfirmasi!'];

    } catch (Exception $e) {
        mysqli_rollback($conn);
        mysqli_close($conn);
        return ['errors' => [$e->getMessage()]];
    }
}
?>
