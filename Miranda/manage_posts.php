<?php
session_start();
include 'db_connect.php';

// Check if user is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo "<main><section class='admin-section'><div class='admin-card'><h2>Access Denied</h2><p>You must be logged in as an <b>admin</b> to view this page.</p><a href='admin_login.php' class='admin-btn'>Admin Login</a></div></section></main>";
    include 'footer.php';
    exit;
}

// Handle delete message
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $del_id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM guestbook_messages WHERE id = ?");
    $stmt->bind_param("i", $del_id);
    $stmt->execute();
    $stmt->close();
    echo "<script>window.location='manage_posts.php';</script>";
    exit;
}

// Fetch guestbook messages
$result = $conn->query("SELECT id, username, message, posted_at FROM guestbook_messages ORDER BY posted_at DESC");
?>

<main>
<link rel="stylesheet" href="admin_posts.css">
  <section class="admin-section">
    <div class="admin-card">
      <h2>Manage Guestbook Messages</h2>
      <table class="posts-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Message</th>
            <th>Posted At</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php while($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?php echo $row['id']; ?></td>
            <td><span class="post-icon"><i class="fas fa-user"></i></span> <?php echo htmlspecialchars($row['username']); ?></td>
            <td class="post-excerpt">
              <?php echo htmlspecialchars(substr($row['message'], 0, 50)) . (strlen($row['message']) > 50 ? "..." : ""); ?>
            </td>
            <td><?php echo date("M d, Y H:i", strtotime($row['posted_at'])); ?></td>
            <td>
            <a href="update_message.php?id=<?php echo $row['id']; ?>" class="update-btn">
                 <i class="fas fa-edit"></i> Update
                </a>
                 <a href="manage_posts.php?delete=<?php echo $row['id']; ?>" class="delete-btn" onclick="return confirm('Delete this message?');">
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