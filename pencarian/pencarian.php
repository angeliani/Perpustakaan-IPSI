<?php
// pencarian/pencarian.php — dispatcher pencarian buku & detail buku

require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/validasi.php';
require_once __DIR__ . '/query-database.php';
require_once __DIR__ . '/tampilkan-hasil.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$akun = null;
if (isset($_SESSION['akun_id'])) {
    $akun = [
        'id'            => $_SESSION['akun_id'],
        'nama'          => $_SESSION['nama'] ?? '',
        'nomor_anggota' => $_SESSION['nomor_anggota'] ?? '',
    ];
}

$aksi       = $_GET['aksi'] ?? 'read';
$activePage = 'pencarian';
$root       = '../';

// ── Dispatcher ──────────────────────────────────────────────────────────────
switch ($aksi) {

    // ── Detail Buku (SR-04.1) ───────────────────────────────────────────────
    case 'detail':
        $id   = $_GET['id'] ?? 0;
        $buku = ambilDetailBuku($id);

        echo renderHtml('Detail Buku — Perpustakaan UB', function() use ($buku, $akun, $activePage, $root) {
            include __DIR__ . '/../views/partials/navbar.php';
            echo '<div class="main-content">';
            tampilkanDetailBuku($buku, $akun);
            echo '</div>';
            include __DIR__ . '/../views/partials/footer.php';
        });
        break;

    // ── Cari Buku (SR-03.1, SR-03.2, SR-03.3) ──────────────────────────────
    case 'cari':
        $keyword = trim($_GET['q'] ?? $_POST['kata_kunci'] ?? '');

        // SR-03.2: validasi input kosong
        $errors = validasiInputPencarian(['kata_kunci' => $keyword]);

        if (!empty($errors)) {
            echo renderHtml('Pencarian Buku — Perpustakaan UB', function() use ($akun, $activePage, $root, $errors, $keyword) {
                include __DIR__ . '/../views/partials/navbar.php';
                echo '<div class="main-content">';
                renderSearchPage($akun, $keyword, [], $errors);
                echo '</div>';
                include __DIR__ . '/../views/partials/footer.php';
            });
            break;
        }

        // SR-03.2: query ke database
        $hasil = cariBuku($keyword);

        echo renderHtml('Pencarian Buku — Perpustakaan UB', function() use ($akun, $activePage, $root, $hasil, $keyword) {
            include __DIR__ . '/../views/partials/navbar.php';
            echo '<div class="main-content">';
            renderSearchPage($akun, $keyword, $hasil, []);
            echo '</div>';
            include __DIR__ . '/../views/partials/footer.php';
        });
        break;

    // ── Tampilkan Halaman Pencarian (SR-03.1) ───────────────────────────────
    case 'read':
    default:
        $keyword = trim($_GET['q'] ?? '');
        $hasil   = [];
        if ($keyword !== '') {
            $hasil = cariBuku($keyword);
        }

        echo renderHtml('Pencarian Buku — Perpustakaan UB', function() use ($akun, $activePage, $root, $hasil, $keyword) {
            include __DIR__ . '/../views/partials/navbar.php';
            echo '<div class="main-content">';
            renderSearchPage($akun, $keyword, $hasil, []);
            echo '</div>';
            include __DIR__ . '/../views/partials/footer.php';
        });
        break;
}

// ── Helpers ──────────────────────────────────────────────────────────────────

function renderHtml($title, callable $body): string {
    ob_start();
    echo '<!DOCTYPE html><html lang="id"><head>
          <meta charset="UTF-8">
          <meta name="viewport" content="width=device-width, initial-scale=1.0">
          <title>' . htmlspecialchars($title) . '</title>
          <link rel="stylesheet" href="../assets/css/style.css">
          </head><body>';
    $body();
    echo '</body></html>';
    return ob_get_clean();
}

function renderSearchPage($akun, $keyword, $hasil, $errors) {
    ?>
    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <a href="../index.php">Beranda</a>
        <span>›</span>
        <span>Pencarian Buku</span>
    </div>

    <!-- Search Box -->
    <div class="card">
        <form method="GET" action="pencarian.php" class="search-box">
            <input type="hidden" name="aksi" value="cari">
            <input type="text" name="q" id="kata_kunci"
                   value="<?= htmlspecialchars($keyword) ?>"
                   placeholder="Masukkan judul buku yang ingin dicari..."
                   autofocus>
            <button type="submit" class="btn btn-primary">🔍 Cari</button>
            <a href="pencarian.php?aksi=read" class="btn btn-secondary">Reset</a>
        </form>

        <?php foreach ($errors as $e): ?>
            <div class="alert alert-warning" style="margin-top:.5rem;">
                <span class="alert-icon">⚠️</span> <?= htmlspecialchars($e) ?>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Hasil -->
    <div class="card">
        <?php if ($keyword === '' && empty($hasil)): ?>
            <div class="empty-state">
                <span class="icon">🔍</span>
                <p>Ketikkan judul buku di kolom pencarian di atas.</p>
            </div>
        <?php else: ?>
            <?php tampilkanHasilPencarian($hasil, $keyword, $akun); ?>

            <!-- SR-03.4: State Database Error (ditampilkan secara kondisional — sudah ditangani getKoneksi()) -->
        <?php endif; ?>
    </div>
    <?php
}
?>
