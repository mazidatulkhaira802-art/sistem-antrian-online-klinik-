
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Pastikan session admin benar-benar aktif
if (
    !isset($_SESSION['admin']) ||
    $_SESSION['admin'] !== true ||
    !isset($_SESSION['username'])
) {
    $_SESSION = [];
    session_destroy();

    header("Location: ../pasien/login.php");
    exit;
}
?>
