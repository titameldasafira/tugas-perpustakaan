<?php
/*
Nama  : Tita Melda Safira
NIM   : 250102095
Kelas : TI-2C
*/
session_start();

// Hanya boleh lewat POST (tombol Logout)
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: data.php");
    exit;
}

$_SESSION = [];

// Hapus cookie session (PHPSESSID) di browser.
// session_destroy() hanya menghapus data session di server,
// sedangkan cookie di browser harus dihapus sendiri.
if (ini_get("session.use_cookies")) {         // cek apakah session menggunakan cookie
    $p = session_get_cookie_params();         // ambil pengaturan cookie session
    setcookie(
        session_name(),                       // nama cookie, biasanya PHPSESSID
        '',                                   // isi cookie dikosongkan
        time() - 42000,                       // waktu kedaluwarsa di masa lalu
        $p['path'],                           // path harus sama dengan cookie lama
        $p['domain'],                         // domain harus sama dengan cookie lama
        $p['secure'],                         // true jika cookie hanya via HTTPS
        $p['httponly']                        // true jika cookie tidak bisa diakses JS
    );
}

session_destroy();
header("Location: login.php?status=logout");
exit;