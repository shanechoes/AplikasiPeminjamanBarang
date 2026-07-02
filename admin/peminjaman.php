<?php
session_start();
include "../config/koneksi.php";

// Cek login admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

/* =========================
   TAMBAH PEMINJAMAN
========================= */
if (isset($_POST['tambah'])) {
    try {
        $koneksi->beginTransaction();

        // 1️⃣ Insert ke tabel peminjaman (HEADER)
        $stmt = $koneksi->prepare("
            INSERT INTO peminjaman (id_user, tanggal_pinjam, status)
            VALUES (?, ?, 'menunggu')
        ");
        $stmt->execute([
            $_POST['id_user'],
            $_POST['tanggal_pinjam']
        ]);

        $id_peminjaman = $koneksi->lastInsertId();

        // 2️⃣ Insert ke detail_peminjaman (DETAIL)
        $stmt = $koneksi->prepare("
            INSERT INTO detail_peminjaman (id_peminjaman, id_alat, jumlah)
            VALUES (?, ?, ?)
        ");
        $stmt->execute([
            $id_peminjaman,
            $_POST['id_alat'],
            $_POST['jumlah']
        ]);

        $koneksi->commit();
        header("Location: peminjaman.php");
        exit;

    } catch (Exception $e) {
        $koneksi->rollBack();
        echo "Gagal menambah peminjaman: " . $e->getMessage();
    }
}


/* =========================
   UPDATE STATUS
========================= */
if (isset($_POST['update'])) {
    $stmt = $koneksi->prepare("
        UPDATE peminjaman SET status=?
        WHERE id_peminjaman=?
    ");
    $stmt->execute([
        $_POST['status'],
        $_POST['id_peminjaman']
    ]);
    header("Location: peminjaman.php");
    exit;
}

/* =========================
   HAPUS
========================= */
if (isset($_GET['hapus'])) {
    try {
        $koneksi->beginTransaction();

        $koneksi->prepare("
            DELETE FROM detail_peminjaman WHERE id_peminjaman=?
        ")->execute([$_GET['hapus']]);

        $koneksi->prepare("
            DELETE FROM peminjaman WHERE id_peminjaman=?
        ")->execute([$_GET['hapus']]);

        $koneksi->commit();
        header("Location: peminjaman.php");
        exit;
    } catch (Exception $e) {
        $koneksi->rollBack();
        echo "Gagal menghapus data";
    }
}

/* =========================
   DATA
========================= */
$users = $koneksi->query("
    SELECT id_user, username FROM users WHERE role='peminjam'
")->fetchAll(PDO::FETCH_ASSOC);

$alat = $koneksi->query("
    SELECT * FROM alat
")->fetchAll(PDO::FETCH_ASSOC);

$data = $koneksi->query("
    SELECT p.*, u.username, a.nama_alat, d.jumlah
    FROM peminjaman p
    JOIN users u ON p.id_user=u.id_user
    JOIN detail_peminjaman d ON p.id_peminjaman=d.id_peminjaman
    JOIN alat a ON d.id_alat=a.id_alat
    ORDER BY p.id_peminjaman DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Peminjaman</title>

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

<h2>Data Peminjaman</h2>

<form method="post">
    <select name="id_user" required>
        <option value="">-- Pilih Peminjam --</option>
        <?php foreach ($users as $u): ?>
            <option value="<?= $u['id_user'] ?>">
                <?= $u['username'] ?>
            </option>
        <?php endforeach; ?>
    </select>

    <select name="id_alat" required>
        <option value="">-- Pilih Alat --</option>
        <?php foreach ($alat as $a): ?>
            <option value="<?= $a['id_alat'] ?>">
                <?= $a['nama_alat'] ?>
            </option>
        <?php endforeach; ?>
    </select>

    <input type="number" name="jumlah" placeholder="Jumlah" required>
    <input type="date" name="tanggal_pinjam" required>

    <button name="tambah">Simpan</button>
</form>

<hr>

<table>
<tr>
    <th>No</th>
    <th>Peminjam</th>
    <th>Alat</th>
    <th>Jumlah</th>
    <th>Tanggal</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>

<?php $no=1; foreach ($data as $d): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $d['username'] ?></td>
    <td><?= $d['nama_alat'] ?></td>
    <td><?= $d['jumlah'] ?></td>
    <td><?= $d['tanggal_pinjam'] ?></td>
    <td>
        <form method="post" style="display:inline;">
            <input type="hidden" name="id_peminjaman" value="<?= $d['id_peminjaman'] ?>">
            <select name="status">
                <option value="menunggu" <?= $d['status']=='menunggu'?'selected':'' ?>>menunggu</option>
                <option value="dipinjam" <?= $d['status']=='dipinjam'?'selected':'' ?>>dipinjam</option>
                <option value="ditolak" <?= $d['status']=='ditolak'?'selected':'' ?>>ditolak</option>
                <option value="selesai" <?= $d['status']=='selesai'?'selected':'' ?>>selesai</option>
            </select>
            <button name="update">Update</button>
        </form>
    </td>
    <td>
        <a href="?hapus=<?= $d['id_peminjaman'] ?>" class="hapus"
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
