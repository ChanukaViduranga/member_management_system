<?php
include 'includes/db_connection.php';
include 'includes/functions.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username && $email && $password) {
        if (registerUser($username, $email, $password, $conn)) {
            $message = "✅ Registration successful. You can now <a href='login.php'>login</a>.";
        } else {
            $message = "❌ Registration failed. Try a different email.";
        }
    } else {
        $message = "⚠️ Please fill in all fields.";
    }
}
?>

<?php include 'includes/header.php'; ?>
<h2>Register</h2>

<?php if ($message): ?>
    <p style="color: red;"><?php echo $message; ?></p>
<?php endif; ?>

<form method="post" style="max-width: 400px;">
    <label>Username:</label><br>
    <input type="text" name="username" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Password:</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Register</button> 
    <br><br>
    <a href="index.php" style="display:inline-block; margin-left: 10px; padding: 8px 12px; background-color: #28a745; color: white; text-decoration: none; border-radius: 5px;">🏠 Back to Home</a>
</form>




<?php include 'includes/footer.php'; ?>
