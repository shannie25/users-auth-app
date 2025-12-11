<?php
session_start();
require_once __DIR__ . '/../includes/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username       = trim($_POST['username'] ?? '');
    $email          = trim($_POST['email'] ?? '');
    $password       = $_POST['password'] ?? '';
    $verifyPassword = $_POST['verifyPassword'] ?? '';
    $user_role      = $_POST['userRole'] ?? '';

  
    if (empty($username) || empty($email) || empty($password) || empty($verifyPassword) || empty($user_role)) {
        echo "Error: All fields are required.";
        exit;
    }


    if ($password !== $verifyPassword) {
        echo "Error: Passwords do not match.";
        exit;
    }

 
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    try {

        $stmt = $pdo->prepare("
            INSERT INTO users (username, email, password, user_role, is_active) 
            VALUES (?, ?, ?, ?, '1')
        ");
        $stmt->execute([$username, $email, $hashedPassword, $user_role]);


        header("Location: index.php?success=1");
        exit;
    } catch (PDOException $e) {
        
        echo "Database error: " . htmlspecialchars($e->getMessage());
        exit;
    }
}
?>

<h2>Add New User</h2>

<form action="add.php" method="post">
    <label>Username</label><br>
    <input type="text" name="username" required><br><br>

    <label>Email Address:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Password:</label><br>
    <input type="password" name="password" required><br><br>

    <label>Verify Password:</label><br>
    <input type="password" name="verifyPassword" required><br><br>

    <label>Role Assignment:</label><br>
    <select name="userRole" required>
        <option value="" disabled selected>--Choose Role--</option>
        <option value="Admin">Admin</option>
        <option value="Manager">Manager</option>
        <option value="Staff">Staff</option>
    </select>
    <br><br>

    <button type="submit">Register</button>
</form>
