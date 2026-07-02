<?php
$allowed_roles = ['petugas','admin'];
include "../auth/cek_akses.php";
include "../config/koneksi.php";

$id = $_GET['id'];

try {
    $koneksi->beginTransaction();

    // 1. Ambil data alat dan jumlah yang ingin dipinjam
    $stmt = $koneksi->prepare("SELECT d.id_alat, d.jumlah, a.stok, a.nama_alat 
                                FROM detail_peminjaman d 
                                JOIN alat a ON d.id_alat = a.id_alat 
                                WHERE d.id_peminjaman = ?");
    $stmt->execute([$id]);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($data) {
        $stok_sekarang = $data['stok'];
        $jumlah_pinjam = $data['jumlah'];
        $id_alat = $data['id_alat'];
        $nama_alat = $data['nama_alat'];

        // 2. VALIDASI KRUSIAL: Cek apakah stok mencukupi
        if ($stok_sekarang < $jumlah_pinjam) {
            // Jika tidak cukup, batalkan transaksi dan lempar pesan error
            throw new Exception("Stok '$nama_alat' tidak mencukupi! Sisa stok: $stok_sekarang, Ingin dipinjam: $jumlah_pinjam.");
        }

        // 3. Kurangi stok alat
        $upd_alat = $koneksi->prepare("UPDATE alat SET stok = stok - ? WHERE id_alat = ?");
        $upd_alat->execute([$jumlah_pinjam, $id_alat]);

        // 4. Update status peminjaman menjadi 'dipinjam'
        $upd_pinjam = $koneksi->prepare("UPDATE peminjaman SET status = 'dipinjam' WHERE id_peminjaman = ?");
        $upd_pinjam->execute([$id]);

        $koneksi->commit();
        echo "<script>alert('Peminjaman disetujui!'); window.location='persetujuan.php';</script>";
    }
} catch (Exception $e) {
    // Jika ada error (termasuk stok tidak cukup), batalkan semua perubahan ke database
    $koneksi->rollBack();
    echo "<script>alert('" . $e->getMessage() . "'); window.location='persetujuan.php';</script>";
}
?>