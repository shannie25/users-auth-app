<?php
session_start();
require_once __DIR__ . '/includes/auth_check.php'; 
?>

<h2>Welcome, <?= htmlspecialchars($_SESSION['username']) ?>!</h2>
<p>Your role: <?= htmlspecialchars($_SESSION['user_role']) ?></p>

<hr>

<h3>Main Menu</h3>
<ul>
    <li><a href="inventory/index.php">Inventory Management</a></li>
    <li><a href="pos/pos.php">Point of Sale</a></li>
    <?php if ($_SESSION['user_role'] === 'Admin'): ?>
        <li><a href="users/index.php">User Management</a></li>
    <?php endif; ?>
    <li><a href="logout.php">Logout</a></li>
</ul>
