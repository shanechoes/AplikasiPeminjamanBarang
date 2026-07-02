<?php
$allowed_roles = ['admin'];
include "../auth/cek_akses.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>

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

        .dashboard-card {
            background-color: #fff3e0; /* cream */
            width: 500px;
            padding: 30px;
            border-radius: 25px;
            box-shadow: 6px 6px 0 #333;
        }

        h1 {
            text-align: center;
            background-color: #ffd54f; /* kuning pastel */
            padding: 12px;
            border-radius: 18px;
            margin-bottom: 15px;
            color: #333;
        }

        .welcome {
            text-align: center;
            margin-bottom: 20px;
            font-size: 15px;
        }

        hr {
            border: none;
            height: 2px;
            background-color: #333;
            margin: 20px 0;
        }

        ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        li {
            margin-bottom: 12px;
        }

        a {
            display: block;
            padding: 12px;
            text-decoration: none;
            font-weight: 600;
            color: #333;
            border-radius: 15px;
            background-color: #dcedc8; /* hijau pastel (admin beda dikit) */
            box-shadow: 4px 4px 0 #333;
            transition: 0.2s ease;
        }

        a:hover {
            background-color: #c5e1a5;
            transform: translateY(-2px);
        }

        .logout {
            background-color: #ffab91; /* orange pastel */
        }

        .logout:hover {
            background-color: #ff8a65;
        }
    </style>
</head>
<body>

    <div class="dashboard-card">
        <h1>Dashboard Admin</h1>

        <p class="welcome">
            Selamat datang, <b><?= $_SESSION['username']; ?></b>
        </p>

        <hr>

        <ul>
            <li><a href="user.php">👤 Kelola User</a></li>
            <li><a href="alat.php">🛠️ Kelola Alat</a></li>
            <li><a href="kategori.php">📂 Kelola Kategori</a></li>
            <li><a href="peminjaman.php">📋 Kelola Peminjaman</a></li>
            <li><a href="pengembalian.php">🔄 Kelola Pengembalian</a></li>
            <li><a href="log.php">📝 Log Aktivitas</a></li>
            <li><a href="../auth/logout.php" class="logout">🚪 Logout</a></li>
        </ul>
    </div>

</body>
</html>
