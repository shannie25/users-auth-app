<?php
session_start();
require_once __DIR__ . '/../includes/db_connect.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    echo("Error: No user ID provided.");
}


$stmt = $pdo->prepare("UPDATE users SET is_active = '0' WHERE user_id = ?");
$stmt->execute([$id]);


header("Location: index.php");
exit;
?>