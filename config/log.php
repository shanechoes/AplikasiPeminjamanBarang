<?php
function simpanLog($koneksi, $id_user, $aktivitas) {
    $stmt = $koneksi->prepare(
        "INSERT INTO log_aktivitas (id_user, aktivitas, waktu)
         VALUES (?, ?, NOW())"
    );
    $stmt->execute([$id_user, $aktivitas]);
}
