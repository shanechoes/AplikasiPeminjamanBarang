<?php
$allowed_roles = ['peminjam'];
include "../auth/cek_akses.php";
include "../config/koneksi.php";

$id_user = $_SESSION['id_user'];

// QUERY DENGAN LEFT JOIN KE TABEL PENGEMBALIAN
$sql = "
SELECT 
    p.id_peminjaman,
    p.tanggal_pinjam,
    p.status,
    a.nama_alat,
    d.jumlah,
    k.tanggal_kembali
FROM peminjaman p
JOIN detail_peminjaman d ON d.id_peminjaman = p.id_peminjaman
JOIN alat a ON a.id_alat = d.id_alat
LEFT JOIN pengembalian k ON k.id_peminjaman = p.id_peminjaman
WHERE p.id_user = ?
ORDER BY p.tanggal_pinjam DESC
";

$stmt = $koneksi->prepare($sql);
$stmt->execute([$id_user]);
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Peminjaman</title>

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
            margin-bottom: 25px;
            color: #333;
            background-color: #ffd54f;
            padding: 12px;
            border-radius: 18px;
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
            background-color: #ffffff;
            text-align: center;
        }

        tr:nth-child(even) td {
            background-color: #e3f2fd;
        }

        .status {
            font-weight: bold;
            text-transform: capitalize;
        }

        .status.menunggu {
            color: #f57c00;
        }

        .status.disetujui,
        .status.dipinjam {
            color: #1976d2;
        }

        .status.dikembalikan {
            color: #388e3c;
        }

        .status.ditolak {
            color: #d32f2f;
        }

        a {
            display: inline-block;
            margin-top: 20px;
            color: #333;
            font-weight: bold;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="content-card">
    <h2>Riwayat Peminjaman</h2>

    <table>
        <tr>
            <th>Nama Alat</th>
            <th>Jumlah</th>
            <th>Tanggal Pinjam</th>
            <th>Tanggal Kembali</th>
            <th>Status</th>
        </tr>

        <?php if (count($data) > 0): ?>
            <?php foreach ($data as $d): ?>
                <tr>
                    <td><?= htmlspecialchars($d['nama_alat']); ?></td>
                    <td><?= $d['jumlah']; ?></td>
                    <td><?= $d['tanggal_pinjam']; ?></td>
                    <td><?= $d['tanggal_kembali'] ?: '<span style="color:gray;">-</span>'; ?></td>
                    <td class="status <?= str_replace(' ', '-', $d['status']); ?>">
                        <?= $d['status']; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="5">Belum ada data peminjaman</td>
            </tr>
        <?php endif; ?>
    </table>

    <a href="dashboard.php">← Kembali ke Dashboard</a>
</div>

</body>
</html>
