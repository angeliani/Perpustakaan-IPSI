<?php
// koneksi.php — satu file koneksi untuk seluruh sistem
define('DB_HOST', '127.0.0.1');
define('DB_USER', 'root');
define('DB_PASS', ''); // default XAMPP kosong
define('DB_NAME', 'perpustakaan');

function getKoneksi() {
    $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if (!$conn) {
        // Sesuai SR-03.4: tampilkan pesan error database
        die("Sistem tidak dapat terhubung dengan database, silahkan hubungi petugas");
    }
    mysqli_set_charset($conn, 'utf8mb4');
    return $conn;
}
?>
