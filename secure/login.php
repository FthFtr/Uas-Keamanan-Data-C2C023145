<?php
session_start();
include 'csrf.php';

$max_attempt = 3;
if (!isset($_SESSION['attempt'])) {
    $_SESSION['attempt'] = 0;
}

// Simulasi password tersimpan (hash bcrypt)
$stored_user = "admin";
$stored_hash = password_hash("admin123", PASSWORD_BCRYPT);

if (isset($_POST['login'])) {

    // CSRF validation
    if ($_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("CSRF token tidak valid");
    }

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Validasi input
    if ($username === "" || $password === "") {
        die("Input tidak boleh kosong");
    }

    if ($_SESSION['attempt'] >= $max_attempt) {
        die("Akun terkunci sementara");
    }

    if ($username === $stored_user && password_verify($password, $stored_hash)) {
        echo "Login aman berhasil";
        $_SESSION['attempt'] = 0;
    } else {
        $_SESSION['attempt']++;
        echo "Login gagal";
    }
}
?>

<form method="POST">
    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token']; ?>">
    Username: <input type="text" name="username"><br>
    Password: <input type="password" name="password"><br>
    <button name="login">Login</button>
</form>
