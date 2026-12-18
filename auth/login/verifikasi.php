<?php
// auth/login/verifikasi.php

function verifikasiKredensial($nomor_anggota, $password) {
    $conn  = getKoneksi();
    $nomor = mysqli_real_escape_string($conn, trim($nomor_anggota));

    // SR-02.2: verifikasi kredensial ke database
    $result = mysqli_query($conn,
        "SELECT * FROM akun WHERE nomor_anggota = '$nomor' LIMIT 1"
    );
    $akun = mysqli_fetch_assoc($result);
    mysqli_close($conn);

    if (!$akun) {
        return null; // nomor tidak ditemukan
    }

    // Verifikasi bcrypt password
    if (!password_verify($password, $akun['password'])) {
        return null; // password salah
    }

    return $akun; // SR-02.2 valid
}
?>
