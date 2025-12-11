<?php
session_start();
require_once __DIR__ . '/../includes/db_connect.php';


$id = $_GET['id'];

$stmt = $pdo->prepare("DELETE FROM items WHERE product_id = ?");
$stmt->execute([$id]);

header("Location: index.php");
exit;
?>