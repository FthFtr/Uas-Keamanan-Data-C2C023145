<form method="POST">
    Komentar:<br>
    <textarea name="komentar"></textarea><br>
    <button name="kirim">Kirim</button>
</form>

<?php
if (isset($_POST['kirim'])) {
    echo "Komentar: " . $_POST['komentar'];
}
?>
