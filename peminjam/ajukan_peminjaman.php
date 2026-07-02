<?php
$allowed_roles = ['peminjam'];
include "../auth/cek_akses.php";
include "../config/koneksi.php";

$alat = $koneksi->query("SELECT * FROM alat WHERE stok > 0")
        ->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ajukan Peminjaman</title>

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

        .form-card {
            background-color: #fff3e0; /* cream */
            width: 420px;
            padding: 30px;
            border-radius: 25px;
            box-shadow: 6px 6px 0 #333;
        }

        h2 {
            text-align: center;
            background-color: #ffd54f; /* kuning pastel */
            padding: 12px;
            border-radius: 18px;
            margin-bottom: 15px;
        }

        label {
            font-weight: 600;
            color: #444;
        }

        select, input {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border-radius: 12px;
            border: 2px solid #333;
            font-size: 14px;
        }

        select:focus, input:focus {
            outline: none;
            border-color: #ff8a80;
        }

        button {
            margin-top: 20px;
            width: 100%;
            padding: 12px;
            border-radius: 15px;
            border: none;
            background-color: #c5e1f7; /* biru muda */
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 4px 4px 0 #333;
        }

        button:hover {
            background-color: #90caf9;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

    <div class="form-card">
        <h2>Ajukan Peminjaman</h2>

        <form action="proses_pinjam.php" method="POST">
            <label>Alat</label>
            <select name="id_alat" required>
                <?php foreach ($alat as $a): ?>
                    <option value="<?= $a['id_alat']; ?>">
                        <?= $a['nama_alat']; ?> (Stok: <?= $a['stok']; ?>)
                    </option>
                <?php endforeach; ?>
            </select><br><br>

            <label>Jumlah</label>
            <input type="number" name="jumlah" min="1" required>

            <button type="submit">Ajukan</button>
        </form>
    </div>

</body>
</html>
