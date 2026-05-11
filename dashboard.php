<?php
session_start();
include 'includes/auth_check.php';
include 'includes/db_connection.php';
include 'includes/functions.php';

$user = getLoggedInUser($conn);
?>

<?php include 'includes/header.php'; ?>

<div class="dashboard-container">
    <h2>Welcome, <?php echo htmlspecialchars($user['username']); ?> 👋</h2>
    <p>Email: <?php echo htmlspecialchars($user['email']); ?></p>

    <div class="dashboard-cards">
        <div class="card">
            <h3>➕ Add Member</h3>
            <p>Create a new member profile</p>
            <a href="members/add.php" class="btn">Add</a>
        </div>

        <div class="card">
            <h3>📋 View Members</h3>
            <p>See all registered members</p>
            <a href="members/list.php" class="btn">View</a>
        </div>

        <div class="card">
            <h3>👤 Profile</h3>
            <p>Manage your profile info</p>
            <a href="profile.php" class="btn">Profile</a>
        </div>
    </div>

    <div style="margin-top: 30px;">
        <a href="logout.php" class="logout-btn">🚪 Logout</a>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
