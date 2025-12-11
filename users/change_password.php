<?php
session_start();
require_once __DIR__ . '/../includes/db_connect.php';


$id = $_GET['id'] ?? null;
if (!$id) {
    echo("Error: No user ID provided.");
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo("Error: User not found.");
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newPass     = $_POST['newPassword'];
    $confirmPass = $_POST['confirmPassword'];

    if ($newPass !== $confirmPass) {
        $errors[] = "Passwords do not match.";
    }

    if (empty($newPass)) {
        $errors[] = "Password cannot be empty.";
    }

    if (empty($errors)) {
        $hashed = password_hash($newPass, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("UPDATE users SET password=? WHERE user_id=?");
        $stmt->execute([$hashed, $id]);

        header("Location: index.php");
        exit;
    }
}
?>

<h2>Change Password for <?= htmlspecialchars($user['username']) ?></h2>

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
    <label>New Password:</label><br>
    <input type="password" name="newPassword" required><br><br>

    <label>Confirm Password:</label><br>
    <input type="password" name="confirmPassword" required><br><br>

    <button type="submit">Update Password</button>
</form>