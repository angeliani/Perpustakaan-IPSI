<?php
// index.php — executive (entry point utama sistem perpustakaan)

require_once __DIR__ . '/fitur.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$fitur = $_GET['fitur'] ?? 'beranda';
$pesan = $_GET['pesan'] ?? '';

switch ($fitur) {
    case 'registrasi':
        header('Location: auth/registrasi.php?aksi=read' . ($pesan ? '&pesan=' . urlencode($pesan) : ''));
        exit;

    case 'login':
        header('Location: auth/login.php?aksi=read' . ($pesan ? '&pesan=' . urlencode($pesan) : ''));
        exit;

    case 'logout':
        logout();
        break;

    case 'pencarian':
        header('Location: pencarian/pencarian.php?aksi=read' . ($pesan ? '&pesan=' . urlencode($pesan) : ''));
        exit;

    case 'detail':
        $id = $_GET['id'] ?? '';
        header('Location: pencarian/pencarian.php?aksi=detail&id=' . urlencode($id));
        exit;

    case 'peminjaman':
        header('Location: peminjaman/peminjaman.php?aksi=read' . ($pesan ? '&pesan=' . urlencode($pesan) : ''));
        exit;

    case 'pengembalian':
        header('Location: auth/pengembalian.php?aksi=read' . ($pesan ? '&pesan=' . urlencode($pesan) : ''));
        exit;

    case 'riwayat':
        header('Location: auth/riwayat.php?aksi=read' . ($pesan ? '&pesan=' . urlencode($pesan) : ''));
        exit;

    case 'beranda':
    default:
        tampilkanBeranda();
        break;
}
?>
