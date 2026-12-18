<?php
// pencarian/validasi.php

function validasiInputPencarian($data) {
    $errors = [];
    if (empty(trim($data['kata_kunci'] ?? ''))) {
        $errors[] = 'Masukkan kata kunci pencarian.';
    }
    return $errors;
}
?>
