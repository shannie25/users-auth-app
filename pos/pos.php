<form method="POST" action="add_to_cart.php">
  Product ID: <input type="text" name="product_id" required>
  Quantity: <input type="number" name="quantity" min="1" required>
  <button type="submit">Add to Cart</button>
</form>

<?php
session_start();
$total = 0;
if (!empty($_SESSION['cart'])) {
  echo "<table><tr><th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th><th>Remove</th></tr>";
  foreach ($_SESSION['cart'] as $id => $item) {
    $subtotal = $item['price'] * $item['quantity'];
    $total += $subtotal;
    echo "<tr>
            <td>{$item['name']}</td>
            <td>{$item['price']}</td>
            <td>{$item['quantity']}</td>
            <td>{$subtotal}</td>
            <td><a href='remove_from_cart.php?id=$id'>Remove</a></td>
          </tr>";
  }
  echo "</table>";
}
echo "GRAND TOTAL: ₱$total";
?>
<form method="POST" action="checkout.php">
  Payment: <input type="number" name="payment" required>
  <button type="submit">Checkout</button>
</form>
