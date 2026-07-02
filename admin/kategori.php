<?php
$allowed_roles = ['admin'];
include "../auth/cek_akses.php";
include "../config/koneksi.php";

/* =====================
   PROSES TAMBAH / EDIT
===================== */
if (isset($_POST['simpan'])) {
    $nama = $_POST['nama_kategori'];

    if ($_POST['id_kategori'] == "") {
        // TAMBAH
        $stmt = $koneksi->prepare("INSERT INTO kategori (nama_kategori) VALUES (?)");
        $stmt->execute([$nama]);
    } else {
        // EDIT
        $id = $_POST['id_kategori'];
        $stmt = $koneksi->prepare(
            "UPDATE kategori SET nama_kategori=? WHERE id_kategori=?"
        );
        $stmt->execute([$nama, $id]);
    }

    header("Location: kategori.php");
    exit;
}

/* =====================
   PROSES HAPUS
===================== */
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $stmt = $koneksi->prepare("DELETE FROM kategori WHERE id_kategori=?");
    $stmt->execute([$id]);
    header("Location: kategori.php");
    exit;
}

/* =====================
   DATA EDIT
===================== */
$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $koneksi->prepare("SELECT * FROM kategori WHERE id_kategori=?");
    $stmt->execute([$_GET['edit']]);
    $edit = $stmt->fetch(PDO::FETCH_ASSOC);
}

/* =====================
   DATA TABEL
===================== */
$data = $koneksi->query("SELECT * FROM kategori")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kelola Kategori Alat</title>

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

        form {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        input {
            padding: 10px;
            border-radius: 12px;
            border: 2px solid #333;
            font-size: 14px;
            min-width: 200px;
        }

        button {
            padding: 10px 16px;
            border-radius: 14px;
            border: none;
            background-color: #c5e1a5;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 3px 3px 0 #333;
        }

        button:hover {
            background-color: #aed581;
        }

        hr {
            border: none;
            height: 2px;
            background-color: #333;
            margin: 20px 0;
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
/*tambahkan tombol kembali ke dashboard*/
        a {
            color: #333;
            font-weight: bold;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        .hapus {
            color: #d32f2f;
        }
    </style>
</head>
<body>

<div class="content-card">

<h2>Kelola Kategori Alat</h2>

<form method="post">
    <input type="hidden" name="id_kategori" value="<?= $edit['id_kategori'] ?? '' ?>">
    <input type="text" name="nama_kategori" placeholder="Nama Kategori" required
           value="<?= $edit['nama_kategori'] ?? '' ?>">

    <button type="submit" name="simpan">
        <?= $edit ? 'Update' : 'Simpan' ?>
    </button>

    <a href="kategori.php">Reset</a>
</form>

<hr>

<table>
    <tr>
        <th>No</th>
        <th>Nama Kategori</th>
        <th>Aksi</th>
    </tr>

    <?php $no = 1; ?>
    <?php foreach ($data as $row): ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= $row['nama_kategori'] ?></td>
        <td>
            <a href="?edit=<?= $row['id_kategori'] ?>">Edit</a> |
            <a href="?hapus=<?= $row['id_kategori'] ?>" class="hapus"
               onclick="return confirm('Hapus kategori ini?')">
               Hapus
            </a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<!--tambahkan tombol kembali ke dashboard-->
<br>
<a href="dashboard.php">← Kembali ke Dashboard</a>

</div>

</body>
</html>
