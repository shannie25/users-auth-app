<?php
session_start();
$receipt = $_SESSION['receipt'];

echo "<h2>RECEIPT</h2><hr>";
foreach ($receipt['cart'] as $item) {
    $subtotal = $item['price'] * $item['quantity'];
    echo "{$item['name']} - {$item['quantity']} pcs - ₱{$subtotal}<br>";
}
echo "<hr>";
echo "Grand Total: ₱{$receipt['total']}<br>";
echo "Payment: ₱{$receipt['payment']}<br>";
echo "Change: ₱{$receipt['change']}<br>";