<?php
session_start();

if (!isset($_SESSION['id_user'])) {
    header("Location: ../index.php");
    exit;
}

// Cek role (jika role dibatasi)
if (isset($allowed_roles)) {
    if (!in_array($_SESSION['role'], $allowed_roles)) {
        header("Location: ../index.php?error=akses_ditolak");
        exit;
    }
}

?>
