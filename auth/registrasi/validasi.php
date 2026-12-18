<?php
// auth/registrasi/validasi.php

function validasiRegistrasi($data) {
    $errors = [];

    // Cek field wajib
    if (empty(trim($data['nama'] ?? ''))) {
        $errors[] = 'Nama lengkap wajib diisi.';
    }

    if (empty(trim($data['nomor_anggota'] ?? ''))) {
        $errors[] = 'Nomor anggota wajib diisi.';
    }

    if (empty(trim($data['email'] ?? ''))) {
        $errors[] = 'Email wajib diisi.';
    } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Format email tidak valid.';
    }

    if (empty($data['password'] ?? '')) {
        $errors[] = 'Password wajib diisi.';
    } elseif (strlen($data['password']) < 8) {
        $errors[] = 'Data yang dimasukkan tidak lengkap atau tidak valid (password minimal 8 karakter).';
    }

    if (($data['password'] ?? '') !== ($data['konfirmasi_password'] ?? '')) {
        $errors[] = 'Konfirmasi password tidak cocok.';
    }

    // Jika ada error field, stop lebih awal — SR-01.4
    if (!empty($errors)) {
        return $errors;
    }

    return $errors; // kosong = valid
}
?>
