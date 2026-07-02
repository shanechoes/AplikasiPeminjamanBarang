<?php
$allowed_roles = ['admin'];
include "../auth/cek_akses.php";
include "../config/koneksi.php";

$sql = "SELECT log_aktivitas.*, users.username
        FROM log_aktivitas
        LEFT JOIN users ON log_aktivitas.id_user = users.id_user
        ORDER BY waktu DESC";
$data = $koneksi->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Log Aktivitas Sistem</title>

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
            width: 900px;
            padding: 30px;
            border-radius: 25px;
            box-shadow: 6px 6px 0 #333;
        }

        h2 {
            text-align: center;
            background-color: #ffd54f; /* kuning pastel */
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

        .unknown {
            font-style: italic;
            color: #777;
        }
    </style>
</head>
<body>

<div class="content-card">
    <h2>Log Aktivitas Sistem</h2>

    <table>
        <tr>
            <th>User</th>
            <th>Aktivitas</th>
            <th>Waktu</th>
        </tr>

        <?php foreach ($data as $d): ?>
        <tr>
            <td class="<?= $d['username'] ? '' : 'unknown'; ?>">
                <?= $d['username'] ?? 'Unknown'; ?>
            </td>
            <td><?= $d['aktivitas']; ?></td>
            <td><?= $d['waktu']; ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

<br>
<a href="dashboard.php">← Kembali ke Dashboard</a>

</div>

</body>
</html>
