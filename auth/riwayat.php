<?php
// auth/riwayat.php — dispatcher riwayat peminjaman

require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/riwayat/ambil-data.php';
require_once __DIR__ . '/riwayat/tampilkan-riwayat.php';
require_once __DIR__ . '/riwayat/tampilkan-detail.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Pre-condition: harus sudah login (SR-07.1)
if (!isset($_SESSION['akun_id'])) {
    header('Location: login.php?aksi=read&pesan=harus_login');
    exit;
}

$akun = [
    'id'            => $_SESSION['akun_id'],
    'nama'          => $_SESSION['nama'] ?? '',
    'nomor_anggota' => $_SESSION['nomor_anggota'] ?? '',
];

$activePage = 'riwayat';
$root       = '../';
$aksi       = $_GET['aksi'] ?? 'read';

// ── Helper: cetak wrapper HTML ────────────────────────────────────────────────
function wrapHtmlRiwayat($title, $akun, $activePage, $root, callable $body) {
    echo '<!DOCTYPE html><html lang="id"><head>
          <meta charset="UTF-8">
          <meta name="viewport" content="width=device-width, initial-scale=1.0">
          <title>' . htmlspecialchars($title) . '</title>
          <link rel="stylesheet" href="../assets/css/style.css">
          </head><body>';
    include __DIR__ . '/../views/partials/navbar.php';
    echo '<div class="main-content">';
    $body();
    echo '</div>';
    include __DIR__ . '/../views/partials/footer.php';
    echo '</body></html>';
}

// ── Dispatcher ────────────────────────────────────────────────────────────────
switch ($aksi) {

    // ── Detail riwayat (SR-07.2) ──────────────────────────────────────────────
    case 'detail':
        $id_pinjam = (int)($_GET['id_pinjam'] ?? 0);

        if ($id_pinjam <= 0) {
            header('Location: riwayat.php?aksi=read');
            exit;
        }

        $detail = ambilDetailRiwayat($id_pinjam, $akun['id']);

        wrapHtmlRiwayat('Detail Riwayat — Perpustakaan UB', $akun, $activePage, $root,
            function() use ($detail) {
                tampilkanDetailRiwayat($detail);
            }
        );
        break;

    // ── Daftar riwayat (SR-07.1, SR-07.3) ────────────────────────────────────
    case 'read':
    default:
        $filter  = $_GET['filter'] ?? 'semua';
        $pesan   = $_GET['pesan']  ?? '';

        // Validasi filter value
        $filterValid = ['semua', 'aktif', 'selesai', 'terlambat'];
        if (!in_array($filter, $filterValid)) {
            $filter = 'semua';
        }

        $riwayat = ambilDataRiwayat($akun['id'], $filter);

        wrapHtmlRiwayat('Riwayat Peminjaman — Perpustakaan UB', $akun, $activePage, $root,
            function() use ($riwayat, $filter, $pesan) {
                tampilkanRiwayat($riwayat, $filter, $pesan);
            }
        );
        break;
}
?>
