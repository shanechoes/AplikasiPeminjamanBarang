<?php
$allowed_roles = ['peminjam'];
include "../auth/cek_akses.php";
include "../config/koneksi.php";

$sql = "SELECT alat.*, kategori.nama_kategori
        FROM alat
        JOIN kategori ON alat.id_kategori = kategori.id_kategori";
$data = $koneksi->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Alat</title>

    <style>
        body {
            margin: 0;
            min-height: 100vh;
            background-color: #6fb7e9; /* biru pastel */
            font-family: 'Segoe UI', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .content-card {
            background-color: #fff3e0; /* cream */
            width: 700px;
            padding: 30px;
            border-radius: 25px;
            box-shadow: 6px 6px 0 #333;
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
            background-color: #ffd54f; /* kuning pastel */
            padding: 12px;
            border-radius: 18px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        th {
            background-color: #f8bbd0; /* pink pastel */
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
            background-color: #e3f2fd; /* biru muda */
        }

        a {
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
        <h2>Daftar Alat</h2>

        <table>
            <tr>
                <th>Nama Alat</th>
                <th>Kategori</th>
                <th>Stok</th>
            </tr>

            <?php foreach ($data as $a): ?>
            <tr>
                <td><?= $a['nama_alat']; ?></td>
                <td><?= $a['nama_kategori']; ?></td>
                <td><?= $a['stok']; ?></td>
            </tr>
            <?php endforeach; ?>
        </table>

<br>
<a href="dashboard.php">← Kembali ke Dashboard</a>

    </div>

</body>
</html>
