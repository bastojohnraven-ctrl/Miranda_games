<?php
session_start();
include 'db_connect.php';

// Check if user is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo "<main><section class='admin-section'><div class='admin-card'><h2>Access Denied</h2><p>You must be logged in as an <b>admin</b> to view this page.</p><a href='admin_login.php' class='admin-btn'>Admin Login</a></div></section></main>";
    include 'footer.php';
    exit;
}

// Handle delete user
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $del_id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $del_id);
    $stmt->execute();
    $stmt->close();
    echo "<script>window.location='manage_users.php';</script>";
    exit;
}

// Fetch users
$result = $conn->query("SELECT id, username, email, created_at FROM users ORDER BY created_at DESC");
?>

<main>
<link rel="stylesheet" href="admin_users.css">
  <section class="admin-section">
    <div class="admin-card">
      <h2>Manage Users</h2>
      <table class="users-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Email</th>
            <th>Joined</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php while($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?php echo $row['id']; ?></td>
            <td><span class="user-icon"><i class="fas fa-user"></i></span> <?php echo htmlspecialchars($row['username']); ?></td>
            <td><?php echo htmlspecialchars($row['email']); ?></td>
            <td><?php echo date("M d, Y", strtotime($row['created_at'])); ?></td>
            <td>
            <a href="update_user.php?id=<?php echo $row['id']; ?>" class="update-btn">
                <i class="fas fa-edit"></i> Update
                </a>
                <a href="manage_users.php?delete=<?php echo $row['id']; ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this user?');">
                  <i class="fas fa-trash"></i> Delete
                </a>
                </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
      <a href="admin.php" class="admin-btn">Back to Dashboard</a>
    </div>
  </section>
</main>
<?php
$conn->close();

?>