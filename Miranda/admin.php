<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo "<main><section class='admin-section'><div class='admin-card'><h2>Access Denied</h2><p>You must be logged in as an <b>admin</b> to view this page.</p><a href='admin_login.php' class='admin-btn'>Admin Login</a></div></section></main>"; 
    exit;
}

// You can add more checks here (e.g., admin role verification if needed)
?>
 <main>
  <link rel="stylesheet" href="admin.css">
  <section class="admin-section">
    <div class="admin-card">
      <h2>Admin Dashboard</h2>
      <p>Welcome, <strong><?php echo htmlspecialchars($_SESSION['admin_username']); ?></strong>!</p>
      <ul class="admin-menu">
        <li><a href="manage_users.php">Manage Users</a></li>
        <li><a href="manage_posts.php">Manage Posts</a></li>
        <li><a href="logout.php" class="admin-btn">Logout</a></li>
      </ul>
    </div>
  </section>
</main>

<?php include 'footer.php'; ?>