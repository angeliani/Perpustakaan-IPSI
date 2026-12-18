<?php
// auth/pengembalian.php — dispatcher pengembalian buku

require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/pengembalian/tampilkan-daftar.php';
require_once __DIR__ . '/pengembalian/validasi.php';
require_once __DIR__ . '/pengembalian/update-status.php';
require_once __DIR__ . '/pengembalian/update-stok.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Pre-condition: harus sudah login (SR-06.1)
if (!isset($_SESSION['akun_id'])) {
    header('Location: login.php?aksi=read&pesan=harus_login');
    exit;
}

$akun = [
    'id'            => $_SESSION['akun_id'],
    'nama'          => $_SESSION['nama'] ?? '',
    'nomor_anggota' => $_SESSION['nomor_anggota'] ?? '',
];

$activePage = 'pengembalian';
$root       = '../';
$aksi       = $_GET['aksi'] ?? 'read';

// ── Helper: cetak wrapper HTML ────────────────────────────────────────────────
function wrapHtmlPengembalian($title, $akun, $activePage, $root, callable $body) {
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

    // ── Detail: tampilkan info buku yang dipilih & form konfirmasi (SR-06.2) ──
    case 'detail':
        $id_pinjam = (int)($_GET['id_pinjam'] ?? 0);
        $errors    = validasiPengembalian($id_pinjam, $akun['id']);

        if (!empty($errors)) {
            // Validasi gagal → kembali ke daftar dengan pesan error
            $data = tampilkanDaftarPengembalian($akun['id'], $errors);
            wrapHtmlPengembalian('Pengembalian Buku — Perpustakaan UB', $akun, $activePage, $root,
                function() use ($data) { renderDaftarPengembalian($data); }
            );
            break;
        }

        $detail = ambilDetailPengembalian($id_pinjam, $akun['id']);

        wrapHtmlPengembalian('Pengembalian Buku — Perpustakaan UB', $akun, $activePage, $root,
            function() use ($detail, $id_pinjam) {
            ?>
            <!-- Breadcrumb -->
            <div class="breadcrumb">
                <a href="../index.php">Beranda</a><span>›</span>
                <a href="pengembalian.php?aksi=read">Pengembalian Buku</a><span>›</span>
                <span>Detail Pengembalian</span>
            </div>

            <!-- Daftar buku (ringkas) -->
            <div class="card">
                <div class="card-title">Detail Pengembalian</div>

                <div style="background:var(--clr-gray-50); border:1px solid var(--clr-gray-200);
                            border-radius:8px; padding:1.1rem; margin-bottom:1.1rem;">
                    <div style="font-size:.78rem; font-weight:700; text-transform:uppercase;
                                letter-spacing:.6px; color:var(--clr-gray-400); margin-bottom:.4rem;">
                        Buku yang Dipilih:
                    </div>
                    <div style="font-size:1.05rem; font-weight:700; color:var(--clr-navy); margin-bottom:.6rem;">
                        <?= htmlspecialchars($detail['judul']) ?>
                    </div>

                    <!-- Peringatan keterlambatan -->
                    <?php if ($detail['terlambat']): ?>
                        <div class="alert alert-error" style="margin-bottom:.7rem;">
                            <span class="alert-icon">⚠️</span>
                            <strong>Status: Terlambat <?= $detail['hari_terlambat'] ?> hari</strong>
                        </div>
                    <?php endif; ?>

                    <div style="font-size:.87rem; color:var(--clr-gray-600); display:flex; gap:1.5rem; flex-wrap:wrap;">
                        <span>📅 Tgl Pinjam: <strong><?= date('d M Y', strtotime($detail['tanggal_pinjam'])) ?></strong></span>
                        <span>⏱ Lama: <strong><?= (int)$detail['lama_pinjam'] ?> hari</strong></span>
                        <span>📆 Jatuh Tempo: <strong><?= date('d M Y', strtotime($detail['tanggal_kembali'])) ?></strong></span>
                    </div>
                </div>

                <!-- SR-06.3: Tombol Konfirmasi Pengembalian -->
                <form method="POST" action="pengembalian.php?aksi=kembalikan">
                    <input type="hidden" name="id_pinjam" value="<?= (int)$detail['id_pinjam'] ?>">
                    <input type="hidden" name="id_buku"   value="<?= (int)$detail['id_buku'] ?>">

                    <div style="display:flex; gap:.75rem; flex-wrap:wrap; margin-top:.5rem;">
                        <button type="submit" class="btn btn-success">
                            ✅ Konfirmasi Pengembalian
                        </button>
                        <a href="pengembalian.php?aksi=read" class="btn btn-secondary">
                            ← Kembali ke Daftar
                        </a>
                    </div>
                </form>
            </div>
            <?php
        });
        break;

    // ── Proses pengembalian (SR-06.3, SR-06.5) ───────────────────────────────
    case 'kembalikan':
        $id_pinjam = (int)($_POST['id_pinjam'] ?? 0);
        $id_buku   = (int)($_POST['id_buku']   ?? 0);

        // Validasi sekali lagi sebelum proses
        $errors = validasiPengembalian($id_pinjam, $akun['id']);

        if (!empty($errors)) {
            $data = tampilkanDaftarPengembalian($akun['id'], $errors);
            wrapHtmlPengembalian('Pengembalian Buku — Perpustakaan UB', $akun, $activePage, $root,
                function() use ($data) { renderDaftarPengembalian($data); }
            );
            break;
        }

        // SR-06.3: Update status peminjaman
        $r1 = updateStatusPengembalian($id_pinjam);
        if (isset($r1['errors'])) {
            $data = tampilkanDaftarPengembalian($akun['id'], $r1['errors']);
            wrapHtmlPengembalian('Pengembalian Buku — Perpustakaan UB', $akun, $activePage, $root,
                function() use ($data) { renderDaftarPengembalian($data); }
            );
            break;
        }

        // SR-06.5: Update stok buku
        $r2 = updateStokBuku($id_buku);
        if (isset($r2['errors'])) {
            $data = tampilkanDaftarPengembalian($akun['id'], $r2['errors']);
            wrapHtmlPengembalian('Pengembalian Buku — Perpustakaan UB', $akun, $activePage, $root,
                function() use ($data) { renderDaftarPengembalian($data); }
            );
            break;
        }

        // Berhasil → redirect SR-06.3
        header('Location: pengembalian.php?aksi=read&pesan=pengembalian_berhasil');
        exit;

    // ── Tampilkan daftar (SR-06.1) ────────────────────────────────────────────
    case 'read':
    default:
        $pesan = $_GET['pesan'] ?? '';
        $data  = tampilkanDaftarPengembalian($akun['id'], [], $pesan);

        wrapHtmlPengembalian('Pengembalian Buku — Perpustakaan UB', $akun, $activePage, $root,
            function() use ($data) { renderDaftarPengembalian($data); }
        );
        break;
}
?>
