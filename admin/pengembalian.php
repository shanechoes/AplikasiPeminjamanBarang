<?php
session_start();
include "../config/koneksi.php";

// Cek admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

/* =========================
   TAMBAH PENGEMBALIAN
========================= */
if (isset($_POST['tambah'])) {
    try {
        $koneksi->beginTransaction();

        $stmt = $koneksi->prepare("
            INSERT INTO pengembalian (id_peminjaman, tanggal_kembali, kondisi, denda)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([
            $_POST['id_peminjaman'],
            $_POST['tanggal_kembali'],
            $_POST['kondisi'],
            $_POST['denda']
        ]);

        $stmt = $koneksi->prepare("
            UPDATE peminjaman SET status='selesai'
            WHERE id_peminjaman=?
        ");
        $stmt->execute([$_POST['id_peminjaman']]);

        $koneksi->commit();
        header("Location: pengembalian.php");
        exit;
    } catch (Exception $e) {
        $koneksi->rollBack();
        echo "Gagal menyimpan pengembalian";
    }
}

/* =========================
   UPDATE
========================= */
if (isset($_POST['update'])) {
    $stmt = $koneksi->prepare("
        UPDATE pengembalian
        SET kondisi=?, denda=?
        WHERE id_pengembalian=?
    ");
    $stmt->execute([
        $_POST['kondisi'],
        $_POST['denda'],
        $_POST['id_pengembalian']
    ]);
    header("Location: pengembalian.php");
    exit;
}

/* =========================
   HAPUS
========================= */
if (isset($_GET['hapus'])) {
    try {
        $koneksi->beginTransaction();

        $stmt = $koneksi->prepare("
            SELECT id_peminjaman FROM pengembalian
            WHERE id_pengembalian=?
        ");
        $stmt->execute([$_GET['hapus']]);
        $id_peminjaman = $stmt->fetchColumn();

        $koneksi->prepare("
            DELETE FROM pengembalian WHERE id_pengembalian=?
        ")->execute([$_GET['hapus']]);

        $koneksi->prepare("
            UPDATE peminjaman SET status='dipinjam'
            WHERE id_peminjaman=?
        ")->execute([$id_peminjaman]);

        $koneksi->commit();
        header("Location: pengembalian.php");
        exit;
    } catch (Exception $e) {
        $koneksi->rollBack();
        echo "Gagal menghapus data";
    }
}

/* =========================
   DATA
========================= */
$peminjaman = $koneksi->query("
    SELECT p.id_peminjaman, u.username, a.nama_alat
    FROM peminjaman p
    JOIN users u ON p.id_user=u.id_user
    JOIN detail_peminjaman d ON p.id_peminjaman=d.id_peminjaman
    JOIN alat a ON d.id_alat=a.id_alat
    WHERE p.status='dipinjam'
")->fetchAll(PDO::FETCH_ASSOC);

$data = $koneksi->query("
    SELECT pg.*, u.username, a.nama_alat
    FROM pengembalian pg
    JOIN peminjaman p ON pg.id_peminjaman=p.id_peminjaman
    JOIN users u ON p.id_user=u.id_user
    JOIN detail_peminjaman d ON p.id_peminjaman=d.id_peminjaman
    JOIN alat a ON d.id_alat=a.id_alat
    ORDER BY pg.id_pengembalian DESC
")->fetchAll(PDO::FETCH_ASSOC);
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
        }

        form {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        input, select {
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

<h2>Data Pengembalian</h2>

<form method="post">
    <select name="id_peminjaman" required>
        <option value="">-- Pilih Peminjaman --</option>
        <?php foreach ($peminjaman as $p): ?>
            <option value="<?= $p['id_peminjaman'] ?>">
                <?= $p['username'] ?> - <?= $p['nama_alat'] ?>
            </option>
        <?php endforeach; ?>
    </select>

    <input type="date" name="tanggal_kembali" required>

    <select name="kondisi">
        <option value="baik">Baik</option>
        <option value="rusak">Rusak</option>
        <option value="hilang">Hilang</option>
    </select>

    <input type="number" name="denda" value="0" placeholder="Denda">

    <button name="tambah">Simpan</button>
</form>

<hr>

<table>
<tr>
    <th>No</th>
    <th>Peminjam</th>
    <th>Alat</th>
    <th>Tgl Kembali</th>
    <th>Kondisi</th>
    <th>Denda</th>
    <th>Aksi</th>
</tr>

<?php $no=1; foreach ($data as $d): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $d['username'] ?></td>
    <td><?= $d['nama_alat'] ?></td>
    <td><?= $d['tanggal_kembali'] ?></td>
    <td><?= $d['kondisi'] ?></td>
    <td><?= $d['denda'] ?></td>
    <td>
        <form method="post" style="display:inline;">
    <input type="hidden" name="id_pengembalian" value="<?= $d['id_pengembalian'] ?>">
    
    <select name="kondisi" style="width:100px; padding: 5px; border-radius: 8px;">
        <option value="Baik" <?= $d['kondisi'] == 'Baik' ? 'selected' : '' ?>>Baik</option>
        <option value="Rusak" <?= $d['kondisi'] == 'Rusak' ? 'selected' : '' ?>>Rusak</option>
        <option value="Hilang" <?= $d['kondisi'] == 'Hilang' ? 'selected' : '' ?>>Hilang</option>
    </select>

    <input type="number" name="denda" value="<?= $d['denda'] ?>" style="width:80px" placeholder="Denda">
    
    <button name="update">Update</button>
</form>
        |
        <a href="?hapus=<?= $d['id_pengembalian'] ?>" class="hapus"
           onclick="return confirm('Hapus data?')">
           Hapus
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
