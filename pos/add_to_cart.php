
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once __DIR__ . '/../db.php';

$product_id = $_POST['product_id'];
$quantity   = (int)$_POST['quantity'];


if (!preg_match("/^[A-Z]{3}-[0-9]{5}$/", $product_id)) {
    die("Error: Invalid Product ID format");
}


$stmt = $pdo->prepare("SELECT * FROM items WHERE product_id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    echo("Error: Product not found");
}


if ($quantity > $product['quantity']) {
    echo("Error: Insufficient stock");
}


if (!isset($_SESSION['cart'][$product_id])) {

    $_SESSION['cart'][$product_id] = [
        "name"     => $product['name'],
        "price"    => $product['price'],
        "quantity" => $quantity
    ];
} else {

    $_SESSION['cart'][$product_id]['quantity'] += $quantity;

  
    if ($_SESSION['cart'][$product_id]['quantity'] > $product['quantity']) {
        $_SESSION['cart'][$product_id]['quantity'] = $product['quantity'];
        echo("Error: Stock limit reached");
    }
}


header("Location: pos.php");
exit;
?>

