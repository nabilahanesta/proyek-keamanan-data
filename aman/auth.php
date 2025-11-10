    <?php
function require_login() {
    if (!isset($_SESSION['user_id_aman'])) {
        header('Location: login.php');
        exit();
    }
}
?>