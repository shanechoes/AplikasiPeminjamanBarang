<?php
$allowed_roles = ['petugas', 'admin'];
include "../auth/cek_akses.php";
include "../config/koneksi.php";

$sql = "SELECT p.*, u.username, a.nama_alat, d.jumlah
        FROM peminjaman p
        JOIN users u ON p.id_user = u.id_user
        JOIN detail_peminjaman d ON p.id_peminjaman = d.id_peminjaman
        JOIN alat a ON d.id_alat = a.id_alat
        WHERE p.status = 'menunggu'
        ORDER BY p.id_peminjaman DESC";
$data = $koneksi->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Persetujuan Peminjaman</title>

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
            width: 950px;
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
            padding: 6px 14px;
            background-color: #c5e1a5;
            border-radius: 12px;
            box-shadow: 2px 2px 0 #333;
            font-weight: bold;
            text-decoration: none;
            color: #333;
        }

        .aksi:hover {
            background-color: #aed581;
        }

        .aksi.tolak {
            background-color: #ff8a80;
            /* merah pastel */
        }

        .aksi.tolak:hover {
            background-color: #ff5252;
        }
    </style>
</head>

<body>

    <div class="content-card">

        <h2>Persetujuan Peminjaman</h2>

        <table>
            <tr>
                <th>User</th>
                <th>Alat</th>
                <th>Jumlah</th>
                <th>Tgl Pinjam</th>
                <th>Aksi</th>
            </tr>

            <?php foreach ($data as $d): ?>
                <tr>
                    <td><?= $d['username']; ?></td>
                    <td><?= $d['nama_alat']; ?></td>
                    <td><?= $d['jumlah']; ?></td>
                    <td><?= $d['tanggal_pinjam']; ?></td>
                    <td>
                        <a class="aksi"
                            href="setujui.php?id=<?= $d['id_peminjaman']; ?>"
                            onclick="return confirm('Setujui peminjaman ini?')">
                            Setujui
                        </a>
                        <a class="aksi tolak"
                            href="tolak.php?id=<?= $d['id_peminjaman']; ?>"
                            onclick="return confirm('Tolak peminjaman ini?')">
                            Tolak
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