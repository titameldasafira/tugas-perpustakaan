<?php
/*
Nama  : Tita Melda Safira
NIM   : 250102095
Kelas : TI-2C
*/
session_start();

// Jika sudah login, langsung ke halaman data
if (isset($_SESSION['user_id'])) {
    header("Location: data.php");
    exit;
}

// Ambil pesan error (hanya tampil sekali)
$error = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);

$status = $_GET['status'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        h1 { color: #1f3864; }
        label { display: block; margin-top: 12px; font-weight: bold;}
        input[type="text"],
        input[type="password"] { width: 320px; padding: 6px; }
        button { margin-top: 16px; padding: 8px 20px; }
        .sukses { background: #e6f4ea; border-left: 5px solid #2e7d32; padding: 10px; width: 320px; }
        .gagal { background: #fdecea; border-left: 5px solid #c0392b; padding: 10px; width: 320px; }
    </style>
</head>
<body>
    <h1>Form Login</h1>

    <?php if ($error !== "") { ?>
        <p class="gagal"><?php echo htmlspecialchars($error); ?></p>
    <?php } elseif ($status === "logout") { ?>
        <p class="sukses">Anda berhasil logout.</p>
    <?php } elseif ($status === "harus_login") { ?>
        <p class="gagal">Silakan login terlebih dahulu.</p>
    <?php } ?>

    <form action="proses_login.php" method="post" autocomplete="off">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" maxlength="50" autocomplete="off" required autofocus>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" maxlength="100" autocomplete="new-password" required>

        <br>
        <button type="submit" name="login">Login</button>
    </form>
</body>
</html>