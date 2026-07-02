<?php
session_start();
include "../config/koneksi.php";

$username = $_POST['username'];
$password = $_POST['password'];

// Ambil data user berdasarkan username
$sql = "SELECT * FROM users WHERE username = :username";
$stmt = $koneksi->prepare($sql);
$stmt->bindParam(':username', $username);
$stmt->execute();

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user) {
    // Cek password
    if (password_verify($password, $user['password'])) {
        // Simpan session
        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        // Arahkan sesuai role
        if ($user['role'] == 'admin') {
            header("Location: ../admin/dashboard.php");
        } elseif ($user['role'] == 'petugas') {
            header("Location: ../petugas/dashboard.php");
        } else {
            header("Location: ../peminjam/dashboard.php");
        }
        exit;
    } else {
        header("Location: ../index.php?pesan=Password Salah");
        exit;
    }
} else {
    header("Location: ../index.php?pesan=Username Tidak Ditemukan");
    exit;
}
?>
