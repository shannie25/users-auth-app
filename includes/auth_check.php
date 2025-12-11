<?php
if (!isset($_SESSION['username'])) {
    echo "Access denied. Please log in first.";
    header("Location: /users_auth_app/login.php");

    exit;
}
?>
