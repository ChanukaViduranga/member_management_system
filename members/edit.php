<?php
session_start();
require_once '../includes/auth_check.php';
require_once '../includes/db_connection.php';

$message = "";

// Get member ID from query string
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: list.php");
    exit();
}

$id = (int)$_GET['id'];

// Fetch existing member data
$stmt = $conn->prepare("SELECT id, username, email FROM users WHERE id = :id");
$stmt->execute(['id' => $id]);
$member = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$member) {
    header("Location: list.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validate input
    if (empty($username) || empty($email)) {
        $message = "Username and email are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
    } elseif (!empty($password) && $password !== $confirm_password) {
        $message = "Passwords do not match.";
    } else {
        // Check if email is used by another user
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = :email AND id != :id");
        $stmt->execute(['email' => $email, 'id' => $id]);
        if ($stmt->rowCount() > 0) {
            $message = "Email is already in use by another member.";
        } else {
            // Update user data
            if (!empty($password)) {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE users SET username = :username, email = :email, password = :password WHERE id = :id");
                $stmt->execute([
                    'username' => $username,
                    'email' => $email,
                    'password' => $hashed_password,
                    'id' => $id
                ]);
            } else {
                $stmt = $conn->prepare("UPDATE users SET username = :username, email = :email WHERE id = :id");
                $stmt->execute([
                    'username' => $username,
                    'email' => $email,
                    'id' => $id
                ]);
            }
            header("Location: list.php?msg=Member updated successfully");
            exit();
        }
    }
}
?>

<?php include '../includes/header.php'; ?>

<div class="form-container">
    <h2>Edit Member</h2>
    <?php if (!empty($message)) echo "<p class='error'>$message</p>"; ?>
    <form method="POST" action="">
        <input type="text" name="username" placeholder="Username" value="<?= htmlspecialchars($member['username']) ?>" required><br>
        <input type="email" name="email" placeholder="Email" value="<?= htmlspecialchars($member['email']) ?>" required><br>
        <input type="password" name="password" placeholder="New Password (leave blank to keep current)"><br>
        <input type="password" name="confirm_password" placeholder="Confirm New Password"><br>
        <input type="submit" value="Update Member">
    </form>
    <a href="list.php" class="btn">Back to Members List</a>
</div>

<?php include '../includes/footer.php'; ?>
