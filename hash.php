<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $plainPassword = trim($_POST['password']);
    if (!empty($plainPassword)) {
        $hashed = password_hash($plainPassword, PASSWORD_DEFAULT);
        echo "<h3>Generated Hash:</h3>";
        echo "<p><strong>Password:</strong> " . htmlspecialchars($plainPassword) . "</p>";
        echo "<p><strong>Hash:</strong> " . htmlspecialchars($hashed) . "</p>";
        echo "<hr><a href='hash.php'>Go back</a>";
        exit;
    } else {
        echo "Please enter a password.";
    }
}
?>

<h2>Password Hasher Tool</h2>
<form method="post">
    <label>Enter a password to hash:</label><br>
    <input type="text" name="password" required>
    <br><br>
    <button type="submit">Generate Hash</button>
</form>
