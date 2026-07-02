<?php
$allowed_roles = ['peminjam'];
include "../auth/cek_akses.php";
include "../config/koneksi.php";

$id_user = $_SESSION['id_user'];

// --- LOGIKA AJUKAN PENGEMBALIAN ---
if (isset($_GET['aksi']) && $_GET['aksi'] == 'ajukan' && isset($_GET['id'])) {
    $id_peminjaman = $_GET['id'];
    $tanggal_sekarang = date('Y-m-d'); // Mendapatkan tanggal hari ini

    try {
        $koneksi->beginTransaction();

        // 1. Ambil detail alat dan jumlah yang akan dikembalikan
        $stmt_detail = $koneksi->prepare("SELECT id_alat, jumlah FROM detail_peminjaman WHERE id_peminjaman = ?");
        $stmt_detail->execute([$id_peminjaman]);
        $detail = $stmt_detail->fetch(PDO::FETCH_ASSOC);

        if ($detail) {
            $id_alat = $detail['id_alat'];
            $jumlah = $detail['jumlah'];

            // 2. Tambah kembali stok di tabel alat
            $stmt_stok = $koneksi->prepare("UPDATE alat SET stok = stok + ? WHERE id_alat = ?");
            $stmt_stok->execute([$jumlah, $id_alat]);

            // 3. Update status di tabel peminjaman menjadi 'proses kembali'
            $stmt_update = $koneksi->prepare("UPDATE peminjaman SET status = 'selesai' WHERE id_peminjaman = ? AND id_user = ?");
            $stmt_update->execute([$id_peminjaman, $id_user]);

            // 4. Tambah data ke tabel pengembalian
            $stmt_insert = $koneksi->prepare("INSERT INTO pengembalian (id_peminjaman, tanggal_kembali, kondisi, denda) VALUES (?, ?, 'baik', 0)");
            $stmt_insert->execute([$id_peminjaman, $tanggal_sekarang]);

            $koneksi->commit();
            header("Location: pengembalian.php?pesan=berhasil");
            exit;
        }

    } catch (Exception $e) {
        $koneksi->rollBack();
        echo "Gagal mengembalikan alat: " . $e->getMessage();
    }
}

// Query untuk menampilkan data (Sama seperti sebelumnya)
$sql = "SELECT p.*, a.nama_alat, d.jumlah
        FROM peminjaman p
        JOIN detail_peminjaman d ON p.id_peminjaman = d.id_peminjaman
        JOIN alat a ON d.id_alat = a.id_alat
        WHERE p.id_user = ? AND (p.status = 'dipinjam' OR p.status = 'proses kembali')";

$stmt = $koneksi->prepare($sql);
$stmt->execute([$id_user]);
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengembalian Alat</title>
    <style>
        /* CSS tetap sama dengan milikmu, saya tambahkan sedikit untuk tombol */
        body { margin: 0; min-height: 100vh; background-color: #6fb7e9; font-family: 'Segoe UI', sans-serif; display: flex; justify-content: center; align-items: center; }
        .content-card { background-color: #fff3e0; width: 850px; padding: 30px; border-radius: 25px; box-shadow: 6px 6px 0 #333; }
        h2 { text-align: center; margin-bottom: 25px; color: #333; background-color: #ffd54f; padding: 12px; border-radius: 18px; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th { background-color: #f8bbd0; padding: 10px; border: 2px solid #333; }
        td { padding: 10px; border: 2px solid #333; background-color: #ffffff; text-align: center; }
        tr:nth-child(even) td { background-color: #e3f2fd; }
        
        .btn-ajukan {
            background-color: #c5e1a5;
            padding: 5px 10px;
            border-radius: 10px;
            border: 2px solid #333;
            text-decoration: none;
            color: #333;
            font-weight: bold;
            font-size: 12px;
        }
        .btn-ajukan:hover { background-color: #aed581; }
        .status-tunggu { font-style: italic; color: #e67e22; font-weight: bold; }
        a { color: #333; font-weight: bold; text-decoration: none; }
    </style>
</head>
<body>

    <div class="content-card">
        <h2>Daftar Alat Dipinjam</h2>

        <table>
            <tr>
                <th>Alat</th>
                <th>Jumlah</th>
                <th>Tgl Pinjam</th>
                <th>Aksi</th>
            </tr>

            <?php foreach ($data as $d): ?>
            <tr>
                <td><?= $d['nama_alat']; ?></td>
                <td><?= $d['jumlah']; ?></td>
                <td><?= $d['tanggal_pinjam']; ?></td>
                <td>
                    <?php if ($d['status'] == 'dipinjam'): ?>
                        <a href="?aksi=ajukan&id=<?= $d['id_peminjaman']; ?>" 
                           class="btn-ajukan" 
                           onclick="return confirm('Apakah Anda yakin ingin mengajukan pengembalian alat ini?')">
                           Ajukan Kembali
                        </a>
                    <?php else: ?>
                        <span class="status-tunggu">Menunggu Konfirmasi Petugas</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>

            <?php if (empty($data)): ?>
                <tr><td colspan="4">Tidak ada alat yang sedang dipinjam.</td></tr>
            <?php endif; ?>
        </table>
    
    <br>
    <a href="dashboard.php">← Kembali ke Dashboard</a>
    </div>

</body>
</html>