<?php
// auth/registrasi.php — dispatcher registrasi

require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/registrasi/tampilkan-form.php';
require_once __DIR__ . '/registrasi/validasi.php';
require_once __DIR__ . '/registrasi/simpan-akun.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Kalau sudah login, redirect ke beranda
if (isset($_SESSION['akun_id'])) {
    header('Location: ../index.php');
    exit;
}

$aksi = $_GET['aksi'] ?? 'read';

switch ($aksi) {
    case 'daftar':
        // Validasi input — SR-01.2
        $errors = validasiRegistrasi($_POST);

        if (!empty($errors)) {
            // SR-01.4: tampilkan pesan error
            $root = '../';
            echo '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8">
                  <meta name="viewport" content="width=device-width,initial-scale=1">
                  <title>Registrasi — Perpustakaan UB</title>
                  <link rel="stylesheet" href="../assets/css/style.css"></head><body>';
            tampilkanFormRegistrasi($errors, $_POST);
            echo '</body></html>';
        } else {
            // Simpan akun — SR-01.3 / SR-01.5
            $result = simpanAkun($_POST);

            if (isset($result['errors'])) {
                $root = '../';
                echo '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8">
                      <meta name="viewport" content="width=device-width,initial-scale=1">
                      <title>Registrasi — Perpustakaan UB</title>
                      <link rel="stylesheet" href="../assets/css/style.css"></head><body>';
                tampilkanFormRegistrasi($result['errors'], $_POST);
                echo '</body></html>';
            } else {
                // Registrasi berhasil — arahkan ke login
                header('Location: login.php?aksi=read&pesan=registrasi_berhasil');
                exit;
            }
        }
        break;

    case 'read':
    default:
        $root = '../';
        echo '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8">
              <meta name="viewport" content="width=device-width,initial-scale=1">
              <title>Registrasi — Perpustakaan UB</title>
              <link rel="stylesheet" href="../assets/css/style.css"></head><body>';
        tampilkanFormRegistrasi();
        echo '</body></html>';
        break;
}
?>
