<?php
// Whitelist file
$allowed_files = ['halo.txt'];

if (isset($_GET['file'])) {
    $file = basename($_GET['file']); // cegah ../

    if (in_array($file, $allowed_files)) {
        include($file);
    } else {
        echo "Akses file ditolak";
    }
} else {
    echo "File belum dipilih";
}
?>
