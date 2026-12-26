<?php
// Konfigurasi database dibaca dari environment variable.
// Default di bawah hanya untuk pengembangan lokal (misalnya XAMPP),
// bukan kredensial produksi. Jangan menulis password asli di file ini.

$server = getenv("DB_HOST") ?: "localhost";
$user = getenv("DB_USER") ?: "root";
$password = getenv("DB_PASS") ?: "";
$nama_database = getenv("DB_NAME") ?: "php_crud";

$ch = mysqli_connect($server, $user, $password, $nama_database);

if (!$ch) {
    die("Koneksi database gagal. Periksa konfigurasi environment database.");
}

function hapus($id) {
    global $ch;
    $stmt = mysqli_prepare($ch, "DELETE FROM calon_siswa WHERE id = ?");
    if (!$stmt) {
        return 0;
    }
    $id = (int) $id;
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $affected = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);
    return $affected;
}
?>
