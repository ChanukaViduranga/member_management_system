<?php
session_start();
require_once 'includes/auth_check.php';
require_once 'includes/db_connection.php';

$message = "";
$user_id = $_SESSION['user_id'];

// Fetch current user data
$stmt = $conn->prepare("SELECT username, email FROM users WHERE id = :id");
$stmt->execute(['id' => $user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    header("Location: logout.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($username) || empty($email)) {
        $message = "Username and email are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email.";
    } else {
        // Check if email is used by another user
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = :email AND id != :id");
        $stmt->execute(['email' => $email, 'id' => $user_id]);
        if ($stmt->rowCount() > 0) {
            $message = "Email is already taken.";
        } else {
            // Update username and email
            $stmt = $conn->prepare("UPDATE users SET username = :username, email = :email WHERE id = :id");
            $stmt->execute(['username' => $username, 'email' => $email, 'id' => $user_id]);

            // Handle password change if requested
            if (!empty($current_password) || !empty($new_password) || !empty($confirm_password)) {
                // Fetch current hashed password
                $stmt = $conn->prepare("SELECT password FROM users WHERE id = :id");
                $stmt->execute(['id' => $user_id]);
                $user_pass = $stmt->fetchColumn();

                if (!password_verify($current_password, $user_pass)) {
                    $message = "Current password is incorrect.";
                } elseif ($new_password !== $confirm_password) {
                    $message = "New passwords do not match.";
                } elseif (strlen($new_password) < 6) {
                    $message = "New password must be at least 6 characters.";
                } else {
                    $hashed_new_pass = password_hash($new_password, PASSWORD_DEFAULT);
                    $stmt = $conn->prepare("UPDATE users SET password = :password WHERE id = :id");
                    $stmt->execute(['password' => $hashed_new_pass, 'id' => $user_id]);
                    $message = "Profile and password updated successfully.";
                }
            } else {
                $message = "Profile updated successfully.";
            }
        }
    }
}

// Reload updated data for form
$stmt = $conn->prepare("SELECT username, email FROM users WHERE id = :id");
$stmt->execute(['id' => $user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

?>

<?php include 'includes/header.php'; ?>

<div class="form-container">
    <h2>My Profile</h2>
    <?php if (!empty($message)) echo "<p class='success'>$message</p>"; ?>
    <form method="POST" action="">
        <input type="text" name="username" placeholder="Username" value="<?= htmlspecialchars($user['username']) ?>" required><br>
        <input type="email" name="email" placeholder="Email" value="<?= htmlspecialchars($user['email']) ?>" required><br>

        <h3>Change Password</h3>
        <input type="password" name="current_password" placeholder="Current Password"><br>
        <input type="password" name="new_password" placeholder="New Password"><br>
        <input type="password" name="confirm_password" placeholder="Confirm New Password"><br>

        <input type="submit" value="Update Profile">
    </form>
</div>

<?php include 'includes/footer.php'; ?>
