<?php
try {
    $koneksi = new PDO(
        "mysql:host=localhost;dbname=app_peminjaman;charset=utf8",
        "root",
        ""
    );
    $koneksi->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}
