<?php
$allowed_roles = ['petugas', 'admin'];
include "../auth/cek_akses.php";
include "../config/koneksi.php";

// QUERY DATA (Sama seperti sebelumnya)
$sql = "SELECT p.*, u.username, a.nama_alat, d.jumlah
        FROM peminjaman p
        JOIN users u ON p.id_user = u.id_user
        JOIN detail_peminjaman d ON p.id_peminjaman = d.id_peminjaman
        JOIN alat a ON d.id_alat = a.id_alat
        WHERE p.status = 'dipinjam'
        ORDER BY p.id_peminjaman DESC";
$data = $koneksi->query($sql)->fetchAll(PDO::FETCH_ASSOC);


// --- PROSES KEMBALIKAN (LOGIKA BARU DENGAN UPDATE STOK) ---
if (isset($_GET['id'])) {
    $id_peminjaman = $_GET['id'];
    $tanggal_sekarang = date('Y-m-d'); 

    try {
        $koneksi->beginTransaction();

        // 1. Ambil data alat dan jumlah yang dipinjam dari detail_peminjaman
        $stmt_detail = $koneksi->prepare("SELECT id_alat, jumlah FROM detail_peminjaman WHERE id_peminjaman = ?");
        $stmt_detail->execute([$id_peminjaman]);
        $detail = $stmt_detail->fetch(PDO::FETCH_ASSOC);

        if ($detail) {
            $id_alat = $detail['id_alat'];
            $jumlah = $detail['jumlah'];

            // 2. Tambah stok alat di tabel 'alat'
            $stmt_stok = $koneksi->prepare("UPDATE alat SET stok = stok + ? WHERE id_alat = ?");
            $stmt_stok->execute([$jumlah, $id_alat]);

            // 3. Update status di tabel peminjaman menjadi 'selesai'
            $stmt1 = $koneksi->prepare("UPDATE peminjaman SET status = 'selesai' WHERE id_peminjaman = ?");
            $stmt1->execute([$id_peminjaman]);

            // 4. Tambah data ke tabel pengembalian
            $stmt2 = $koneksi->prepare("
                INSERT INTO pengembalian (id_peminjaman, tanggal_kembali, kondisi, denda) 
                VALUES (?, ?, 'baik', 0)
            ");
            $stmt2->execute([$id_peminjaman, $tanggal_sekarang]);

            $koneksi->commit();
            header("Location: pengembalian_alat.php?status=sukses");
            exit;
        }

    } catch (Exception $e) {
        $koneksi->rollBack();
        echo "Gagal memproses pengembalian: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Pengembalian Alat</title>

    <style>
        body {
            margin: 0;
            min-height: 100vh;
            background-color: #6fb7e9;
            font-family: 'Segoe UI', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .content-card {
            background-color: #fff3e0;
            width: 900px;
            padding: 30px;
            border-radius: 25px;
            box-shadow: 6px 6px 0 #333;
        }

        h2 {
            text-align: center;
            background-color: #ffd54f;
            padding: 12px;
            border-radius: 18px;
            margin-bottom: 25px;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        th {
            background-color: #f8bbd0;
            padding: 10px;
            border: 2px solid #333;
        }

        td {
            padding: 10px;
            border: 2px solid #333;
            text-align: center;
            background-color: #fff;
        }

        tr:nth-child(even) td {
            background-color: #e3f2fd;
        }

        a {
            color: #333;
            font-weight: bold;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        .aksi {
            padding: 6px 12px;
            background-color: #c5e1a5;
            border-radius: 10px;
            box-shadow: 2px 2px 0 #333;
            font-weight: bold;
            text-decoration: none;
            color: #333;
        }

        .aksi:hover {
            background-color: #aed581;
        }
    </style>
</head>

<body>

    <div class="content-card">

        <h2>Pengembalian Alat</h2>

        <table>
            <tr>
                <th>User</th>
                <th>Alat</th>
                <th>Jumlah</th>
                <th>Aksi</th>
            </tr>

            <?php foreach ($data as $d): ?>
                <tr>
                    <td><?= $d['username']; ?></td>
                    <td><?= $d['nama_alat']; ?></td>
                    <td><?= $d['jumlah']; ?></td>

                    <td>
                        <a class="aksi"
                            href="?aksi=kembali&id=<?= $d['id_peminjaman'];?>"
                            onclick="return confirm('Yakin alat sudah dikembalikan?')">
                            Kembalikan
                        </a>
                    </td>

                </tr>
            <?php endforeach; ?>
        </table>

        <br>
        <a href="dashboard.php">← Kembali ke Dashboard</a>

    </div>

</body>

</html>