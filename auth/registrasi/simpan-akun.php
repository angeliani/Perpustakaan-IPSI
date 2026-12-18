<?php
// auth/registrasi/simpan-akun.php

function simpanAkun($data) {
    $conn = getKoneksi();

    $nomor = mysqli_real_escape_string($conn, trim($data['nomor_anggota']));

    // SR-01.5: Cek duplikat nomor anggota
    $cek = mysqli_query($conn, "SELECT id FROM akun WHERE nomor_anggota = '$nomor'");
    if (mysqli_num_rows($cek) > 0) {
        mysqli_close($conn);
        return ['errors' => ['Nomor anggota sudah terdaftar.']];
    }

    $nama  = mysqli_real_escape_string($conn, trim($data['nama']));
    $email = mysqli_real_escape_string($conn, trim($data['email'] ?? ''));
    $hash  = password_hash($data['password'], PASSWORD_BCRYPT);

    $result = mysqli_query($conn,
        "INSERT INTO akun (nomor_anggota, nama, password, email)
         VALUES ('$nomor', '$nama', '$hash', '$email')"
    );

    mysqli_close($conn);

    if (!$result) {
        return ['errors' => ['Terjadi kesalahan saat menyimpan data. Silahkan coba lagi.']];
    }

    // SR-01.3: Registrasi berhasil
    return ['sukses' => 'Registrasi berhasil, silahkan login'];
}
?>
