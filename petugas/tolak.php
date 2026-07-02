<?php
$allowed_roles = ['petugas','admin'];
include "../auth/cek_akses.php";
include "../config/koneksi.php";
include "../config/log.php"; // Jika kamu pakai fungsi log

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    try {
        // Cukup update status menjadi ditolak
        $stmt = $koneksi->prepare("UPDATE peminjaman SET status = 'ditolak' WHERE id_peminjaman = ?");
        $stmt->execute([$id]);

        // Opsional: Simpan log aktivitas
        if (function_exists('simpanLog')) {
            simpanLog($koneksi, $_SESSION['id_user'], "Menolak peminjaman ID $id");
        }

        echo "<script>
                alert('Peminjaman telah ditolak');
                window.location='persetujuan.php';
              </script>";
    } catch (PDOException $e) {
        echo "Gagal menolak peminjaman: " . $e->getMessage();
    }
} else {
    header("Location: persetujuan.php");
}
exit;
?>