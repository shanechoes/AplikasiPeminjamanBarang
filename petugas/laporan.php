<?php
$allowed_roles = ['petugas','admin'];
include "../auth/cek_akses.php";
include "../config/koneksi.php";

$sql = "SELECT 
            p.id_peminjaman,
            p.tanggal_pinjam,
            p.status,
            u.username,
            a.nama_alat,
            d.jumlah,
            pg.tanggal_kembali
        FROM peminjaman p
        JOIN users u ON p.id_user = u.id_user
        JOIN detail_peminjaman d ON p.id_peminjaman = d.id_peminjaman
        JOIN alat a ON d.id_alat = a.id_alat
        LEFT JOIN pengembalian pg ON p.id_peminjaman = pg.id_peminjaman
        ORDER BY p.tanggal_pinjam DESC";

$data = $koneksi->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>


<!DOCTYPE html>
<html>
<head>
    <title>Laporan Peminjaman</title>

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
            width: 1000px;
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

        button {
            padding: 10px 18px;
            border-radius: 14px;
            border: none;
            background-color: #c5e1a5;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 3px 3px 0 #333;
            margin-bottom: 15px;
        }

        button:hover {
            background-color: #aed581;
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

        /* PRINT */
        @media print {
            body {
                background: none;
                display: block;
            }

            .content-card {
                box-shadow: none;
                width: 100%;
            }

            button {
                display: none;
            }
        }
    </style>
</head>

<body>

<div class="content-card">

    <h2>Laporan Peminjaman</h2>

    <button onclick="window.print()">Cetak Laporan</button>

    <table>
        <tr>
            <th>User</th>
            <th>Alat</th>
            <th>Jumlah</th>
            <th>Tgl Pinjam</th>
            <th>Tgl Kembali</th>
            <th>Status</th>
        </tr>

        <?php foreach ($data as $d): ?>
        <tr>
            <td><?= $d['username']; ?></td>
            <td><?= $d['nama_alat']; ?></td>
            <td><?= $d['jumlah']; ?></td>
            <td><?= $d['tanggal_pinjam']; ?></td>
            <td><?= $d['tanggal_kembali']; ?></td>
            <td><?= $d['status']; ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

<br>
<a href="dashboard.php">← Kembali ke Dashboard</a>

</div>

</body>
</html>
