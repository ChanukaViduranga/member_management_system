<?php
session_start();
require_once '../includes/auth_check.php';
require_once '../includes/db_connection.php';

// Fetch all members from the database
$stmt = $conn->prepare("SELECT id, username, email, created_at FROM users ORDER BY created_at DESC");
$stmt->execute();
$members = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include '../includes/header.php'; ?>

<div class="members-container">
    <h2>Members List</h2>
    <a href="add.php" class="btn">Add New Member</a>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Registered On</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($members) > 0): ?>
                <?php foreach ($members as $member): ?>
                    <tr>
                        <td><?= htmlspecialchars($member['id']) ?></td>
                        <td><?= htmlspecialchars($member['username']) ?></td>
                        <td><?= htmlspecialchars($member['email']) ?></td>
                        <td><?= htmlspecialchars($member['created_at']) ?></td>
                        <td>
                            <a href="view.php?id=<?= $member['id'] ?>" class="btn small">View</a>
                            <a href="edit.php?id=<?= $member['id'] ?>" class="btn small">Edit</a>
                            <a href="delete.php?id=<?= $member['id'] ?>" class="btn small danger" onclick="return confirm('Are you sure you want to delete this member?');">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="5">No members found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
    <a href="../dashboard.php" class="btn">Back to Dashboard</a>
</div>

<?php include '../includes/footer.php'; ?>
