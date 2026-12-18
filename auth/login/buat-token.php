<?php
// auth/login/buat-token.php

function buatToken($akun) {
    // SR-02.5: amankan sesi login menggunakan token autentikasi (session)
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Regenerate session ID untuk keamanan
    session_regenerate_id(true);

    $_SESSION['akun_id']        = $akun['id'];
    $_SESSION['nomor_anggota']  = $akun['nomor_anggota'];
    $_SESSION['nama']           = $akun['nama'];
    $_SESSION['email']          = $akun['email'] ?? '';
    $_SESSION['login_time']     = time();
}
?>
