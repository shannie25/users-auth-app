<?php
if ($_SESSION['user_role'] !== 'Admin') {
    echo "Access denied. Only Admin can access this page.";
    header("Location: ../dashboard.php");
    exit;
}
?>
