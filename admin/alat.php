<?php
$allowed_roles = ['admin'];
include "../auth/cek_akses.php";
include "../config/koneksi.php";

// --- LOGIKA PROSES ---
if (isset($_GET['aksi'])) {

    // TAMBAH
    if ($_GET['aksi'] == 'tambah') {
        $nama = $_POST['nama'];
        $kategori = $_POST['kategori'];
        $stok = $_POST['stok'];

        $stmt = $koneksi->prepare("INSERT INTO alat (nama_alat, id_kategori, stok) VALUES (?,?,?)");
        $stmt->execute([$nama, $kategori, $stok]);
        header("Location: alat.php"); // Ganti alat.php sesuai nama file ini
    }

    // UPDATE (EDIT)
    if ($_GET['aksi'] == 'update') {
        $id_alat = $_POST['id_alat'];
        $nama = $_POST['nama'];
        $kategori = $_POST['kategori'];
        $stok = $_POST['stok'];

        $stmt = $koneksi->prepare("UPDATE alat SET nama_alat=?, id_kategori=?, stok=? WHERE id_alat=?");
        $stmt->execute([$nama, $kategori, $stok, $id_alat]);
        header("Location: alat.php");
    }

    // HAPUS
    if ($_GET['aksi'] == 'hapus') {
        $stmt = $koneksi->prepare("DELETE FROM alat WHERE id_alat=?");
        $stmt->execute([$_GET['id']]);
        header("Location: alat.php");
    }
}

// --- AMBIL DATA UNTUK EDIT ---
$edit_data = null;
if (isset($_GET['edit_id'])) {
    $stmt = $koneksi->prepare("SELECT * FROM alat WHERE id_alat = ?");
    $stmt->execute([$_GET['edit_id']]);
    $edit_data = $stmt->fetch();
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Data Alat</title>
    <style>
        /* Style tetap sama dengan milikmu */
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
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        input,
        select {
            padding: 10px;
            border-radius: 12px;
            border: 2px solid #333;
            font-size: 14px;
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

        .btn-update {
            background-color: #ffd54f;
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

        a {
            color: #333;
            font-weight: bold;
            text-decoration: none;
        }

        .hapus {
            color: #d32f2f;
            margin-left: 10px;
        }

        .edit {
            color: #1976d2;
        }
    </style>
</head>

<body>

    <div class="content-card">
        <h2>Data Alat</h2>

        <form method="POST" action="?aksi=<?= $edit_data ? 'update' : 'tambah' ?>">

            <?php if ($edit_data): ?>
                <input type="hidden" name="id_alat" value="<?= $edit_data['id_alat'] ?>">
            <?php endif; ?>

            <input type="text" name="nama" placeholder="Nama Alat"
                value="<?= $edit_data['nama_alat'] ?? '' ?>" required>

            <select name="kategori">
                <?php
                $kat = $koneksi->query("SELECT * FROM kategori");
                foreach ($kat as $k) {
                    $selected = ($edit_data && $edit_data['id_kategori'] == $k['id_kategori']) ? 'selected' : '';
                    echo "<option value='{$k['id_kategori']}' $selected>{$k['nama_kategori']}</option>";
                }
                ?>
            </select>

            <input type="number" name="stok" placeholder="Stok"
                value="<?= $edit_data['stok'] ?? '' ?>" required>

            <?php if ($edit_data): ?>
                <button type="submit" class="btn-update">Update Alat</button>
                <a href="alat.php" style="margin-top:10px">Batal</a>
            <?php else: ?>
                <button type="submit">Simpan</button>
            <?php endif; ?>
        </form>

        <hr>

        <table>
            <tr>
                <th>No</th>
                <th>Nama Alat</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>

            <?php
            $no = 1;
            $data = $koneksi->query(
                "SELECT alat.*, kategori.nama_kategori 
             FROM alat JOIN kategori 
             ON alat.id_kategori = kategori.id_kategori"
            );

            foreach ($data as $a) {
                echo "<tr>
                <td>$no</td>
                <td>{$a['nama_alat']}</td>
                <td>{$a['nama_kategori']}</td>
                <td>{$a['stok']}</td>
                <td>
                    <a class='edit' href='?edit_id={$a['id_alat']}'>Edit</a>  |
                    <a class='hapus' href='?aksi=hapus&id={$a['id_alat']}'
                       onclick='return confirm(\"Hapus alat?\")'>Hapus</a>
                </td>
            </tr>";
                $no++;
            }
            ?>
        </table>

        <br>
        <a href="dashboard.php">← Kembali ke Dashboard</a>
    </div>

</body>

</html>