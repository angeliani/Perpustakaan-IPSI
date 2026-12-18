<?php
// peminjaman/peminjaman.php — dispatcher peminjaman buku

require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/tampilkan-form.php';
require_once __DIR__ . '/cari-buku.php';
require_once __DIR__ . '/validasi.php';
require_once __DIR__ . '/simpan-pinjam.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// SR-05.1 pre-condition: harus sudah login
if (!isset($_SESSION['akun_id'])) {
    header('Location: ../auth/login.php?aksi=read&pesan=harus_login');
    exit;
}

$akun = [
    'id'            => $_SESSION['akun_id'],
    'nama'          => $_SESSION['nama'] ?? '',
    'nomor_anggota' => $_SESSION['nomor_anggota'] ?? '',
];

$activePage = 'peminjaman';
$root       = '../';
$aksi       = $_GET['aksi'] ?? 'read';

// ── Helper: rebuild daftar pinjam dari POST hidden fields ────────────────────
function rebuiltDaftar($post) {
    $daftar = [];
    $ids    = $post['daftar_id']    ?? [];
    $juduls = $post['daftar_judul'] ?? [];
    $lamas  = $post['daftar_lama']  ?? [];

    for ($i = 0; $i < count($ids); $i++) {
        if (!empty($ids[$i])) {
            $daftar[] = [
                'id_buku' => (int)$ids[$i],
                'judul'   => $juduls[$i] ?? '',
                'lama'    => (int)($lamas[$i] ?? 1),
            ];
        }
    }
    return $daftar;
}

// ── Helper: render wrapper HTML ──────────────────────────────────────────────
function wrapHtml($title, $akun, $activePage, $root, callable $content) {
    echo '<!DOCTYPE html><html lang="id"><head>
          <meta charset="UTF-8">
          <meta name="viewport" content="width=device-width, initial-scale=1.0">
          <title>' . htmlspecialchars($title) . '</title>
          <link rel="stylesheet" href="../assets/css/style.css">
          </head><body>';
    include __DIR__ . '/../views/partials/navbar.php';
    echo '<div class="main-content">';
    $content();
    echo '</div>';
    include __DIR__ . '/../views/partials/footer.php';
    echo '</body></html>';
}

// ── Dispatcher ───────────────────────────────────────────────────────────────
switch ($aksi) {

    // ── Cari buku dalam form peminjaman (SR-05.2) ────────────────────────────
    case 'cari':
        $judul       = trim($_GET['judul'] ?? '');
        $daftar      = rebuiltDaftar($_GET);
        $hasilCari   = [];
        $errors      = [];
        $bukuDipilih = null;

        if ($judul === '') {
            $errors[] = 'Masukkan judul buku yang ingin dicari.';
        } else {
            $hasilCari = cariBukuPeminjaman($judul);
            if (empty($hasilCari)) {
                // SR-05.3
                $errors[] = 'Buku tersebut tidak terdaftar dalam sistem.';
            }
        }

        wrapHtml('Peminjaman Buku — Perpustakaan UB', $akun, $activePage, $root, function()
            use ($errors, $daftar, $hasilCari, $judul) {
            ?>
            <div class="breadcrumb">
                <a href="../index.php">Beranda</a><span>›</span>
                <span>Peminjaman Buku</span>
            </div>

            <div class="two-col" style="align-items:start;">
            <div>
                <div class="card">
                    <div class="step-indicator">
                        <span class="step-badge">1</span>
                        <span class="step-label">Cari &amp; Pilih Buku</span>
                    </div>
                    <form method="GET" action="peminjaman.php" class="search-box">
                        <input type="hidden" name="aksi" value="cari">
                        <?php foreach ($daftar as $d): ?>
                            <input type="hidden" name="daftar_id[]"    value="<?= (int)$d['id_buku'] ?>">
                            <input type="hidden" name="daftar_judul[]" value="<?= htmlspecialchars($d['judul']) ?>">
                            <input type="hidden" name="daftar_lama[]"  value="<?= (int)$d['lama'] ?>">
                        <?php endforeach; ?>
                        <input type="text" name="judul" value="<?= htmlspecialchars($judul) ?>"
                               placeholder="Masukkan judul buku...">
                        <button type="submit" class="btn btn-primary">Cari</button>
                    </form>

                    <?php foreach ($errors as $e): ?>
                        <div class="alert alert-error" style="margin-top:.5rem;">
                            <span class="alert-icon">⚠️</span> <?= htmlspecialchars($e) ?>
                        </div>
                    <?php endforeach; ?>

                    <?php if (!empty($hasilCari)): ?>
                        <div style="margin-top:1rem;">
                            <div class="section-label">Pilih buku dari hasil pencarian:</div>
                            <div class="table-wrapper">
                            <table>
                                <thead>
                                    <tr><th>Judul</th><th>Penulis</th><th>Stok</th><th>Aksi</th></tr>
                                </thead>
                                <tbody>
                                <?php foreach ($hasilCari as $b): ?>
                                <tr>
                                    <td><?= htmlspecialchars($b['judul']) ?></td>
                                    <td><?= htmlspecialchars($b['pengarang']) ?></td>
                                    <td><?= (int)$b['stok'] ?></td>
                                    <td>
                                        <?php if ($b['stok'] > 0): ?>
                                            <!-- Pilih buku → tampilkan step 2 -->
                                            <a class="action-link action-link-pilih"
                                               href="peminjaman.php?aksi=pilih&id=<?= (int)$b['id_buku'] ?><?php foreach ($daftar as $d) echo '&daftar_id[]='.(int)$d['id_buku'].'&daftar_judul[]='.urlencode($d['judul']).'&daftar_lama[]='.(int)$d['lama']; ?>">
                                               Pilih
                                            </a>
                                        <?php else: ?>
                                            <span class="badge badge-danger">Habis</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Kolom kanan: daftar -->
            <div><?php renderDaftarCard($daftar); ?></div>
            </div>
            <?php
        });
        break;

    // ── Pilih satu buku dari hasil cari → tampilkan step 2 ──────────────────
    case 'pilih':
        $id_buku     = (int)($_GET['id'] ?? 0);
        $bukuDipilih = ambilSatoBuku($id_buku);
        $daftar      = rebuiltDaftar($_GET);
        $errors      = [];

        if (!$bukuDipilih) {
            $errors[] = 'Buku tidak ditemukan.';
            $bukuDipilih = null;
        } elseif ($bukuDipilih['stok'] <= 0) {
            $errors[] = 'Stok buku tidak tersedia.';
            $bukuDipilih = null;
        }

        wrapHtml('Peminjaman Buku — Perpustakaan UB', $akun, $activePage, $root, function()
            use ($errors, $daftar, $bukuDipilih) {
            tampilkanFormPinjam($errors, $daftar, $bukuDipilih);
        });
        break;

    // ── Tambah buku ke daftar (SR-05.5, SR-05.4, SR-05.8, SR-05.10) ─────────
    case 'tambah':
        $id_buku     = (int)($_POST['id_buku'] ?? 0);
        $lama_pinjam = (int)($_POST['lama_pinjam'] ?? 0);
        $daftar      = rebuiltDaftar($_POST);

        $errors = validasiTambahBuku($id_buku, $lama_pinjam, $daftar);

        if (!empty($errors)) {
            $bukuDipilih = ambilSatoBuku($id_buku);
            wrapHtml('Peminjaman Buku — Perpustakaan UB', $akun, $activePage, $root, function()
                use ($errors, $daftar, $bukuDipilih) {
                tampilkanFormPinjam($errors, $daftar, $bukuDipilih);
            });
        } else {
            // Tambah buku baru ke daftar
            $judulBuku = htmlspecialchars($_POST['judul_buku'] ?? '');
            $daftar[]  = [
                'id_buku' => $id_buku,
                'judul'   => $_POST['judul_buku'] ?? '',
                'lama'    => $lama_pinjam,
            ];

            wrapHtml('Peminjaman Buku — Perpustakaan UB', $akun, $activePage, $root, function()
                use ($daftar) {
                tampilkanFormPinjam([], $daftar, null);
            });
        }
        break;

    // ── Hapus buku dari daftar (SR-05.6) ─────────────────────────────────────
    case 'hapus':
        $daftar = rebuiltDaftar($_POST);
        wrapHtml('Peminjaman Buku — Perpustakaan UB', $akun, $activePage, $root, function()
            use ($daftar) {
            tampilkanFormPinjam([], $daftar, null);
        });
        break;

    // ── Konfirmasi Peminjaman (SR-05.7, SR-05.9) ─────────────────────────────
    case 'konfirmasi':
        $daftar = rebuiltDaftar($_POST);
        $errors = validasiKonfirmasi($daftar);

        if (!empty($errors)) {
            wrapHtml('Peminjaman Buku — Perpustakaan UB', $akun, $activePage, $root, function()
                use ($errors, $daftar) {
                ?>
                <?php foreach ($errors as $e): ?>
                    <div class="alert alert-error">
                        <span class="alert-icon">⚠️</span> <?= htmlspecialchars($e) ?>
                    </div>
                <?php endforeach; ?>
                <?php
                tampilkanFormPinjam($errors, $daftar, null);
            });
        } else {
            $result = simpanPeminjaman($akun['id'], $daftar);

            if (isset($result['errors'])) {
                wrapHtml('Peminjaman Buku — Perpustakaan UB', $akun, $activePage, $root, function()
                    use ($result, $daftar) {
                    tampilkanFormPinjam($result['errors'], $daftar, null);
                });
            } else {
                // SR-05.7: Peminjaman berhasil → redirect dengan pesan
                header('Location: peminjaman.php?aksi=read&pesan=pinjam_berhasil');
                exit;
            }
        }
        break;

    // ── Tampilkan Form (SR-05.1) default ─────────────────────────────────────
    case 'read':
    default:
        $pesan       = $_GET['pesan'] ?? '';
        $bukuDipilih = null;
        $daftar      = [];

        // Kalau datang dari halaman detail buku dengan id
        if (!empty($_GET['id'])) {
            $bukuDipilih = ambilSatoBuku((int)$_GET['id']);
        }

        wrapHtml('Peminjaman Buku — Perpustakaan UB', $akun, $activePage, $root, function()
            use ($pesan, $bukuDipilih, $daftar) {
            tampilkanFormPinjam([], $daftar, $bukuDipilih, $pesan);
        });
        break;
}

// ── Helper render kolom kanan (daftar pinjam) ────────────────────────────────
function renderDaftarCard($daftar) {
    ?>
    <div class="card">
        <div class="card-title">Daftar Buku yang Akan Dipinjam</div>
        <?php if (empty($daftar)): ?>
            <div class="empty-state" style="padding:1.5rem 0;">
                <span class="icon" style="font-size:2rem;">📋</span>
                <p>Belum ada buku yang dipilih.</p>
            </div>
        <?php else: ?>
            <div class="table-wrapper" style="margin-bottom:1rem;">
            <table>
                <thead>
                    <tr><th>Judul Buku</th><th>Lama</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                <?php foreach ($daftar as $i => $dp): ?>
                <tr>
                    <td><?= htmlspecialchars($dp['judul']) ?></td>
                    <td><?= (int)$dp['lama'] ?> hr</td>
                    <td>
                        <form method="POST" action="peminjaman.php?aksi=hapus" style="display:inline;">
                            <?php foreach ($daftar as $j => $hdp): ?>
                                <?php if ($j !== $i): ?>
                                    <input type="hidden" name="daftar_id[]"    value="<?= (int)$hdp['id_buku'] ?>">
                                    <input type="hidden" name="daftar_judul[]" value="<?= htmlspecialchars($hdp['judul']) ?>">
                                    <input type="hidden" name="daftar_lama[]"  value="<?= (int)$hdp['lama'] ?>">
                                <?php endif; ?>
                            <?php endforeach; ?>
                            <button type="submit" class="action-link action-link-hapus">Hapus</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            </div>
            <p style="font-size:.88rem; font-weight:600; margin-bottom:1rem;">
                Total: <strong><?= count($daftar) ?></strong> buku
            </p>
            <form method="POST" action="peminjaman.php?aksi=konfirmasi">
                <?php foreach ($daftar as $dp): ?>
                    <input type="hidden" name="daftar_id[]"    value="<?= (int)$dp['id_buku'] ?>">
                    <input type="hidden" name="daftar_judul[]" value="<?= htmlspecialchars($dp['judul']) ?>">
                    <input type="hidden" name="daftar_lama[]"  value="<?= (int)$dp['lama'] ?>">
                <?php endforeach; ?>
                <button type="submit" class="btn btn-success btn-full">
                    ✅ Konfirmasi Peminjaman
                </button>
            </form>
        <?php endif; ?>
    </div>
    <?php
}
?>
