<?php
// Tidak ada require config.php karena akan di-panggil dari file yang sudah require
function require_login() {
    if (!isset($_SESSION['user_id_rentan'])) {
        header('Location: login.php');
        exit();
    }
}
?>