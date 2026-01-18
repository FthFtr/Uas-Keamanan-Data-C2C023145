<?php
include 'csrf.php';

if (isset($_POST['kirim'])) {

    if ($_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("CSRF token tidak valid");
    }

    $komentar = trim($_POST['komentar']);
    $aman = htmlspecialchars($komentar, ENT_QUOTES, 'UTF-8');

    if ($aman === "") {
        echo "Komentar tidak boleh kosong";
    } else {
        echo "Komentar aman: " . $aman;
    }
}
?>

<form method="POST">
    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token']; ?>">
    <textarea name="komentar"></textarea><br>
    <button name="kirim">Kirim</button>
</form>
