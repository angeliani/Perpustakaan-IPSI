<?php
// auth/login.php — dispatcher login

require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/login/tampilkan-form.php';
require_once __DIR__ . '/login/verifikasi.php';
require_once __DIR__ . '/login/buat-token.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Kalau sudah login, redirect ke beranda
if (isset($_SESSION['akun_id'])) {
    header('Location: ../index.php?pesan=login_berhasil');
    exit;
}

$aksi  = $_GET['aksi']  ?? 'read';
$pesan = $_GET['pesan'] ?? '';

// Helper: cetak wrapper HTML
function printHtmlWrapper($callback, $pesan = '') {
    echo '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8">
          <meta name="viewport" content="width=device-width,initial-scale=1">
          <title>Login — Perpustakaan UB</title>
          <link rel="stylesheet" href="../assets/css/style.css"></head><body>';
    $callback($pesan);
    echo '</body></html>';
}

switch ($aksi) {
    case 'masuk':
        $nomor    = $_POST['nomor_anggota'] ?? '';
        $password = $_POST['password'] ?? '';

        if (empty(trim($nomor)) || empty($password)) {
            printHtmlWrapper(function($p) {
                tampilkanFormLogin('Nomor anggota dan password wajib diisi.', $p);
            }, $pesan);
            break;
        }

        // SR-02.2: verifikasi ke database
        $akun = verifikasiKredensial($nomor, $password);

        if (!$akun) {
            // SR-02.4: error kredensial tidak valid
            printHtmlWrapper(function($p) {
                tampilkanFormLogin('Nomor anggota atau password salah.', $p);
            }, $pesan);
        } else {
            // SR-02.3 & SR-02.5: login berhasil, buat token sesi
            buatToken($akun);
            header('Location: ../index.php?pesan=login_berhasil');
            exit;
        }
        break;

    case 'read':
    default:
        printHtmlWrapper(function($p) {
            tampilkanFormLogin('', $p);
        }, $pesan);
        break;
}
?>
