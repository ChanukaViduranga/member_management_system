<?php
session_start();
require_once '../includes/auth_check.php';
require_once '../includes/db_connection.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: list.php");
    exit();
}

$id = (int)$_GET['id'];

// Fetch member details
$stmt = $conn->prepare("SELECT id, username, email, created_at FROM users WHERE id = :id");
$stmt->execute(['id' => $id]);
$member = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$member) {
    header("Location: list.php");
    exit();
}
?>

<?php include '../includes/header.php'; ?>

<div class="member-view-container">
    <h2>Member Details</h2>
    <table>
        <tr>
            <th>ID:</th>
            <td><?= htmlspecialchars($member['id']) ?></td>
        </tr>
        <tr>
            <th>Username:</th>
            <td><?= htmlspecialchars($member['username']) ?></td>
        </tr>
        <tr>
            <th>Email:</th>
            <td><?= htmlspecialchars($member['email']) ?></td>
        </tr>
        <tr>
            <th>Registered On:</th>
            <td><?= htmlspecialchars($member['created_at']) ?></td>
        </tr>
    </table>
    <a href="list.php" class="btn">Back to Members List</a>
</div>

<?php include '../includes/footer.php'; ?>
