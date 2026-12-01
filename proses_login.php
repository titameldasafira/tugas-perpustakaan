<?php
/* 
Nama  : Tita Melda Safira
NIM   : 250102095
Kelas : TI-2C
*/
session_start();
require_once "koneksi.php";

// Mencegah akses langsung tanpa melalui form (POST)
if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST["login"])) {
    header("Location: login.php");
    exit;
}

// Menampung data username dan password dari login.php
$username = isset($_POST["username"]) ? trim($_POST["username"]) : "";
$password = isset($_POST["password"]) ? $_POST["password"] : "";

// Memeriksa jika username atau password kosong
if ($username === "" || $password === "") {
    $_SESSION['login_error'] = "Username dan password wajib diisi.";
    header("Location: login.php");
    exit;
}

// Menampilkan data yang sudah ditampung (dinonaktifkan agar header Location tidak error)
// echo "<p>Username: " . htmlspecialchars($username) . "</p>";
// echo "<p>Password: " . htmlspecialchars($password) . "</p>";

// Mencari user berdasarkan username di database
$query = "SELECT id, username, password, nama_lengkap FROM users WHERE username = ?";
$stmt  = mysqli_prepare($koneksi, $query);
$user  = null;

if ($stmt) {
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user   = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);
}
mysqli_close($koneksi);

// Verifikasi password dan simpan data ke session
if ($user && password_verify($password, $user['password'])) {
    // Cegah session fixation
    session_regenerate_id(true);

    $_SESSION['user_id']      = $user['id'];
    $_SESSION['username']     = $user['username'];
    $_SESSION['nama_lengkap'] = $user['nama_lengkap'];

    header("Location: data.php");
    exit;
} else {
    $_SESSION['login_error'] = "Username atau password salah.";
    header("Location: login.php");
    exit;
}