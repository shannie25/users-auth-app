<?php
session_start();
require_once __DIR__ . '/../includes/db_connect.php';
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../includes/rbac_check.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    echo "Error: No user ID provided.";
    exit;
}


$stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo "Error: User not found.";
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $role     = $_POST['userRole'];

    if (empty($username)) {
        $errors[] = "Username is required.";
    }
    if (empty($email)) {
        $errors[] = "Email is required.";
    }
    if (empty($role)) {
        $errors[] = "Role is required.";
    }

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("UPDATE users SET username=?, email=?, user_role=? WHERE user_id=?");
            $stmt->execute([$username, $email, $role, $id]);

            // Redirect with success flag
            header("Location: index.php?updated=1");
            exit;
        } catch (PDOException $e) {
            $errors[] = "Database error: " . htmlspecialchars($e->getMessage());
        }
    }
}
?>

<h2>Edit User</h2>

<?php 
if (!empty($errors)) {
    echo "<ul style='color:red'>";
    foreach ($errors as $err) {
        echo "<li>$err</li>";
    }
    echo "</ul>";
}
?>

<form action="?id=<?= htmlspecialchars($id) ?>" method="post">
    <label>Username: </label><br>
    <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" required><br><br>

    <label>Email: </label><br>
    <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required><br><br>

    <label>Role Assignment: </label><br>
    <select name="userRole" required>
        <option value="Admin" <?= $user['user_role']=='Admin'?'selected':'' ?>>Admin</option>
        <option value="Manager" <?= $user['user_role']=='Manager'?'selected':'' ?>>Manager</option>
        <option value="Staff" <?= $user['user_role']=='Staff'?'selected':'' ?>>Staff</option>
    </select><br><br>

    <button type="submit">Update</button>
</form>
