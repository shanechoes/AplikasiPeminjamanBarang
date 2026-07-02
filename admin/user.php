<?php
$allowed_roles = ['admin'];
include "../auth/cek_akses.php";
include "../config/koneksi.php";

// 1. LOGIKA PROSES (TAMBAH, HAPUS, EDIT)
if (isset($_GET['aksi'])) {

    // PROSES TAMBAH
    if ($_GET['aksi'] == 'tambah') {
        $username = $_POST['username'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $role     = $_POST['role'];

        $stmt = $koneksi->prepare("INSERT INTO users (username, password, role) VALUES (?,?,?)");
        $stmt->execute([$username, $password, $role]);
        header("Location: user.php"); // Refresh agar input tidak double saat reload
    }

    // PROSES HAPUS
    if ($_GET['aksi'] == 'hapus') {
        $stmt = $koneksi->prepare("DELETE FROM users WHERE id_user=?");
        $stmt->execute([$_GET['id']]);
        header("Location: user.php");
    }

    // PROSES UPDATE (EDIT)
    if ($_GET['aksi'] == 'update') {
        $id_user  = $_POST['id_user'];
        $username = $_POST['username'];
        $role     = $_POST['role'];

        if (!empty($_POST['password'])) {
            // Jika ganti password
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $stmt = $koneksi->prepare("UPDATE users SET username=?, password=?, role=? WHERE id_user=?");
            $stmt->execute([$username, $password, $role, $id_user]);
        } else {
            // Jika password dikosongkan (tidak ingin ganti password)
            $stmt = $koneksi->prepare("UPDATE users SET username=?, role=? WHERE id_user=?");
            $stmt->execute([$username, $role, $id_user]);
        }
        header("Location: user.php");
    }
}

// 2. AMBIL DATA UNTUK FORM EDIT (JIKA ADA ID DI URL)
$edit_data = null;
if (isset($_GET['edit_id'])) {
    $stmt = $koneksi->prepare("SELECT * FROM users WHERE id_user = ?");
    $stmt->execute([$_GET['edit_id']]);
    $edit_data = $stmt->fetch();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data User</title>
    <style>
        /* Style tetap sama seperti milikmu */
        body { margin: 0; min-height: 100vh; background-color: #6fb7e9; font-family: 'Segoe UI', sans-serif; display: flex; justify-content: center; align-items: center; }
        .content-card { background-color: #fff3e0; width: 900px; padding: 30px; border-radius: 25px; box-shadow: 6px 6px 0 #333; }
        h2 { text-align: center; background-color: #ffd54f; padding: 12px; border-radius: 18px; margin-bottom: 25px; color: #333; }
        form { display: flex; gap: 10px; margin-bottom: 20px; flex-wrap: wrap; }
        input, select { padding: 10px; border-radius: 12px; border: 2px solid #333; font-size: 14px; }
        button { padding: 10px 16px; border-radius: 14px; border: none; background-color: #c5e1a5; font-weight: bold; cursor: pointer; box-shadow: 3px 3px 0 #333; }
        button.btn-edit { background-color: #ffd54f; }
        hr { border: none; height: 2px; background-color: #333; margin: 20px 0; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th { background-color: #f8bbd0; padding: 10px; border: 2px solid #333; }
        td { padding: 10px; border: 2px solid #333; text-align: center; background-color: #fff; }
        tr:nth-child(even) td { background-color: #e3f2fd; }
        .hapus { color: #d32f2f; font-weight: bold; }
        .edit { color: #1976d2; font-weight: bold; margin-right: 10px; }
    </style>
</head>
<body>

<div class="content-card">
    <h2>Data User</h2>

    <form method="POST" action="?aksi=<?= $edit_data ? 'update' : 'tambah' ?>">
        
        <?php if ($edit_data): ?>
            <input type="hidden" name="id_user" value="<?= $edit_data['id_user'] ?>">
        <?php endif; ?>

        <input type="text" name="username" placeholder="Username" 
               value="<?= $edit_data['username'] ?? '' ?>" required>
        
        <input type="password" name="password" 
               placeholder="<?= $edit_data ? 'Kosongkan jika tak ubah pass' : 'Password' ?>" 
               <?= $edit_data ? '' : 'required' ?>>

        <select name="role">
            <?php $r = $edit_data['role'] ?? ''; ?>
            <option value="admin" <?= $r == 'admin' ? 'selected' : '' ?>>Admin</option>
            <option value="petugas" <?= $r == 'petugas' ? 'selected' : '' ?>>Petugas</option>
            <option value="peminjam" <?= $r == 'peminjam' ? 'selected' : '' ?>>Peminjam</option>
        </select>

        <?php if ($edit_data): ?>
            <button type="submit" class="btn-edit">Update User</button>
            <a href="user.php" style="padding-top:10px;">Batal</a>
        <?php else: ?>
            <button type="submit">Simpan</button>
        <?php endif; ?>
    </form>

    <hr>

    <table>
        <tr>
            <th>No</th>
            <th>Username</th>
            <th>Role</th>
            <th>Aksi</th>
        </tr>
        <?php
        $no = 1;
        $data = $koneksi->query("SELECT * FROM users");
        foreach ($data as $u) {
            echo "<tr>
                <td>$no</td>
                <td>{$u['username']}</td>
                <td>{$u['role']}</td>
                <td>
                    <a class='edit' href='?edit_id={$u['id_user']}'>Edit</a>|
                    <a class='hapus' href='?aksi=hapus&id={$u['id_user']}' onclick='return confirm(\"Hapus user?\")'>Hapus</a>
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