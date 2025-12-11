<?php
session_start();
include '../db.php';

$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['quantity'];
}

$payment = $_POST['payment'];
if ($payment < $total) {
    echo("Error: Payment not enough");
}

$change = $payment - $total;

foreach ($_SESSION['cart'] as $id => $item) {
    $stmt = $pdo->prepare("UPDATE items SET quantity = quantity - ? WHERE product_id=?");
    $stmt->execute([$item['quantity'], $id]);
}


$stmt = $pdo->prepare("INSERT INTO sales(total_amount, payment, change_amount) VALUES (?, ?, ?)");
$stmt->execute([$total, $payment, $change]);


$_SESSION['receipt'] = [
    "cart" => $_SESSION['cart'],
    "total" => $total,
    "payment" => $payment,
    "change" => $change
];


$_SESSION['cart'] = [];

header("Location: receipt.php");