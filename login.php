<?php
require_once 'includes/db_connection.php';
require_once 'includes/auth.php';

session_start();

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (loginUser($email, $password)) {
        $_SESSION['email'] = $email;
        header("Location: dashboard.php");
        exit();
    } else {
        $message = "Login failed. Please check your email or password.";
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="form-container">
    <h2>Login</h2>
    <?php if (!empty($message)) echo "<p class='error'>$message</p>"; ?>
    <form method="POST" action="">
        <input type="email" name="email" placeholder="Email Address" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <input type="submit" value="Login">
    </form>
    <p>Don't have an account? <a href="register.php">Register here</a></p>

    <!-- Back to home button -->
    <a href="index.php" class="btn-home">🏠 Back to Home</a>
</div>

<?php include 'includes/footer.php'; ?>
