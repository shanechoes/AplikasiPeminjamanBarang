<?php
$allowed_roles = ['peminjam'];
include "../auth/cek_akses.php";
include "../config/koneksi.php";
include "../config/log.php";

$id_user = $_SESSION['id_user'];
$id_alat = $_POST['id_alat'];
$jumlah  = $_POST['jumlah'];

try {
    $koneksi->beginTransaction();

    // 1️⃣ Insert ke tabel peminjaman (HEADER)
    $sql1 = "INSERT INTO peminjaman (id_user, tanggal_pinjam, status)
             VALUES (?, CURDATE(), 'menunggu')";
    $stmt1 = $koneksi->prepare($sql1);
    $stmt1->execute([$id_user]);

    // ambil id peminjaman terakhir
    $id_peminjaman = $koneksi->lastInsertId();

    // 2️⃣ Insert ke detail_peminjaman (DETAIL)
    $sql2 = "INSERT INTO detail_peminjaman (id_peminjaman, id_alat, jumlah)
             VALUES (?, ?, ?)";
    $stmt2 = $koneksi->prepare($sql2);
    $stmt2->execute([$id_peminjaman, $id_alat, $jumlah]);

    // log aktivitas
    simpanLog($koneksi, $id_user, "Mengajukan peminjaman alat ID $id_alat");

    $koneksi->commit();

    header("Location: riwayat.php");
    exit;

} catch (Exception $e) {
    $koneksi->rollBack();
    echo "Gagal mengajukan peminjaman: " . $e->getMessage();
}
