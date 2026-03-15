<?php
class Aplikasi {
    // Magic method constructor (dipanggil saat objek dibuat)
    function __construct() {
        echo "Aplikasi Dimulai...<br>";
    }

    // Method biasa
    function jalankan() {
        echo "Sedang memproses data...<br>";
    }

    // Magic method destructor (dipanggil saat script selesai)
    function __destruct() {
        echo "Aplikasi Ditutup secara otomatis.";
    }
}

// Membuat objek
$app = new Aplikasi();

// Menjalankan method
$app->jalankan();
?>