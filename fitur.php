<?php
// fitur.php — dispatcher fitur utama

require_once __DIR__ . '/koneksi.php';

function cekLogin() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    return isset($_SESSION['akun_id']);
}

function getAkunLogin() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (isset($_SESSION['akun_id'])) {
        return [
            'id'             => $_SESSION['akun_id'],
            'nama'           => $_SESSION['nama'] ?? '',
            'nomor_anggota'  => $_SESSION['nomor_anggota'] ?? '',
        ];
    }
    return null;
}

function tampilkanBeranda() {
    // ambil daftar buku untuk halaman utama
    $conn  = getKoneksi();
    $page  = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $limit = 5;
    $offset = ($page - 1) * $limit;

    $keyword = isset($_GET['q']) ? trim($_GET['q']) : '';
    $where   = '';
    if ($keyword !== '') {
        $kw    = mysqli_real_escape_string($conn, $keyword);
        $where = "WHERE judul LIKE '%$kw%'";
    }

    $totalResult = mysqli_query($conn, "SELECT COUNT(*) as total FROM buku $where");
    $totalRow    = mysqli_fetch_assoc($totalResult);
    $total       = $totalRow['total'];
    $totalPages  = ceil($total / $limit);

    $result = mysqli_query($conn, "SELECT * FROM buku $where LIMIT $limit OFFSET $offset");
    $buku   = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $buku[] = $row;
    }
    mysqli_close($conn);

    $akun = getAkunLogin();
    include __DIR__ . '/views/beranda.php';
}

function logout() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    session_destroy();
    header('Location: index.php?pesan=logout_berhasil');
    exit;
}
?>
