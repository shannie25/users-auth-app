<?php
session_start();
require_once __DIR__ . '/../includes/db_connect.php';
require_once __DIR__ . '/../includes/auth_check.php'; // ensure user is logged in
require_once __DIR__ . '/../includes/rbac_check.php'; // role-based access control


if (isset($_GET['success']) && $_GET['success'] == 1) {
    echo "<p style='color: green;'>User registered successfully!</p>";
}


$stmt = $pdo->prepare("SELECT user_id, username, email, user_role, created_at FROM users WHERE is_active = '1' ORDER BY user_id");
$stmt->execute();
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Management</title>
    <style>
        table {
            border-collapse: collapse;
            width: 80%;
        }
        th, td {
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
        }
        th {
            background: #f2f2f2;
        }
        .actions a {
            margin-right: 8px;
        }
    </style>
</head>
<body>

<h2>Registered Users</h2>

<table>
    <tr>
        <th>Username</th>
        <th>Email</th>
        <th>Role</th>
        <th>Created At</th>
        <th>Actions</th>
    </tr>
    <?php foreach ($users as $user): ?>
    <tr>
        <td><?= htmlspecialchars($user['username']) ?></td>
        <td><?= htmlspecialchars($user['email']) ?></td>
        <td><?= htmlspecialchars($user['user_role']) ?></td>
        <td><?= htmlspecialchars($user['created_at']) ?></td>
        <td class="actions">
            <?php if ($_SESSION['user_role'] === 'Admin'): ?>
                <a href="edit.php?id=<?= $user['user_id'] ?>">Edit</a>
                <a href="delete.php?id=<?= $user['user_id'] ?>" 
                   onclick="return confirm('Are you sure you want to deactivate this user?');">Delete</a>
            <?php endif; ?>
            <a href="change_password.php?id=<?= $user['user_id'] ?>">Change Password</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<br>
<a href="add.php">Add New User</a>

</body>
</html>
