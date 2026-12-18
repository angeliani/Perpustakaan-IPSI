<?php
// auth/riwayat/ambil-data.php

/**
 * SR-07.1: Ambil seluruh daftar riwayat peminjaman milik anggota.
 * JOIN yang benar: peminjaman → detail_peminjaman → buku
 * (sesuai perbaikan bug di dokumen panduan deploy)
 *
 * @param int    $id_akun
 * @param string $filter  'semua' | 'aktif' | 'selesai' | 'terlambat'
 */
function ambilDataRiwayat($id_akun, $filter = 'semua') {
    $conn    = getKoneksi();
    $id_akun = (int)$id_akun;
    $today   = date('Y-m-d');

    // Kondisi filter status
    $where_status = '';
    switch ($filter) {
        case 'aktif':
            $where_status = "AND p.status = 'dipinjam' AND '$today' <= p.tanggal_kembali";
            break;
        case 'selesai':
            $where_status = "AND p.status = 'dikembalikan'";
            break;
        case 'terlambat':
            $where_status = "AND p.status = 'dipinjam' AND '$today' > p.tanggal_kembali";
            break;
        case 'semua':
        default:
            $where_status = '';
            break;
    }

    $result = mysqli_query($conn,
        "SELECT p.id_pinjam,
                b.judul,
                p.tanggal_pinjam,
                p.tanggal_kembali,
                p.lama_pinjam,
                p.status,
                b.id_buku,
                dp.id_detail
         FROM peminjaman p
         JOIN detail_peminjaman dp ON p.id_pinjam = dp.id_pinjam
         JOIN buku b ON dp.id_buku = b.id_buku
         WHERE p.id_akun = $id_akun
         $where_status
         ORDER BY p.tanggal_pinjam DESC"
    );

    $riwayat = [];
    while ($row = mysqli_fetch_assoc($result)) {
        // Hitung status tampilan (aktif / selesai / terlambat)
        if ($row['status'] === 'dikembalikan') {
            $row['status_tampil'] = 'Selesai';
            $row['badge_class']   = 'badge-success';
        } elseif ($row['tanggal_kembali'] !== null && $today > $row['tanggal_kembali']) {
            $jatuh = new DateTime($row['tanggal_kembali']);
            $now   = new DateTime();
            $selisih = $now->diff($jatuh);
            $row['status_tampil']  = 'Terlambat ' . $selisih->days . ' hari';
            $row['badge_class']    = 'badge-danger';
        } else {
            $row['status_tampil'] = 'Aktif';
            $row['badge_class']   = 'badge-info';
        }
        $riwayat[] = $row;
    }

    mysqli_close($conn);

    return $riwayat; // array kosong → SR-07.3
}

/**
 * SR-07.2: Ambil detail satu riwayat peminjaman berdasarkan id_pinjam.
 */
function ambilDetailRiwayat($id_pinjam, $id_akun) {
    $conn      = getKoneksi();
    $id_pinjam = (int)$id_pinjam;
    $id_akun   = (int)$id_akun;
    $today     = date('Y-m-d');

    $result = mysqli_query($conn,
        "SELECT p.id_pinjam,
                b.judul, b.pengarang, b.id_buku,
                p.tanggal_pinjam,
                p.tanggal_kembali,
                p.lama_pinjam,
                p.status,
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

    // Hitung status tampilan
    if ($data['status'] === 'dikembalikan') {
        $data['status_tampil'] = 'Selesai';
        $data['badge_class']   = 'badge-success';
        $data['terlambat']     = false;
    } elseif ($data['tanggal_kembali'] && $today > $data['tanggal_kembali']) {
        $jatuh   = new DateTime($data['tanggal_kembali']);
        $now     = new DateTime();
        $selisih = $now->diff($jatuh);
        $data['status_tampil']  = 'Terlambat ' . $selisih->days . ' hari';
        $data['badge_class']    = 'badge-danger';
        $data['terlambat']      = true;
        $data['hari_terlambat'] = (int)$selisih->days;
    } else {
        $data['status_tampil'] = 'Aktif';
        $data['badge_class']   = 'badge-info';
        $data['terlambat']     = false;
    }

    return $data;
}
?>
