<?php
// Taruh di BARIS PERTAMA setiap halaman yang harus login:
//   <?php require_once "auth.php";
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?status=harus_login");
    exit;
}