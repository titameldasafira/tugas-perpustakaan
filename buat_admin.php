<?php
// JALANKAN SEKALI SAJA lewat browser, lalu HAPUS file ini!
require_once "koneksi.php";

$username = "admin";
$password = "admin123"; 
$nama_lengkap = "Administrator";

// 1. Periksa apakah username sudah ada
$sql_cek  = "SELECT id FROM users WHERE username = ?";
$stmt_cek = mysqli_prepare($koneksi, $sql_cek);
mysqli_stmt_bind_param($stmt_cek, "s", $username);
mysqli_stmt_execute($stmt_cek);
$hasil_cek = mysqli_stmt_get_result($stmt_cek);
$sudah_ada = mysqli_num_rows($hasil_cek) > 0;
mysqli_stmt_close($stmt_cek);

if ($sudah_ada) {
    echo "Username '" . htmlspecialchars($username) . "' sudah ada, akun tidak ditambahkan lagi.";
} else {
    // 2. Hash password, lalu simpan
    $hash = password_hash($password, PASSWORD_DEFAULT);

    $query = "INSERT INTO users (username, password, nama_lengkap) VALUES (?, ?, ?)";
    $stmt  = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "sss", $username, $hash, $nama_lengkap);

    if (mysqli_stmt_execute($stmt)) {
        echo "User " . htmlspecialchars($username) . " berhasil dibuat. Silakan hapus file ini untuk keamanan.";
    } else {
        echo "Gagal: " . htmlspecialchars(mysqli_stmt_error($stmt));
    }
    mysqli_stmt_close($stmt);
}

mysqli_close($koneksi);