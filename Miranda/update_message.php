<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    echo "<main><section class='admin-section'><div class='admin-card'><h2>Access Denied</h2><p>You must be logged in to view this page.</p><a href='login.php' class='admin-btn'>Login</a></div></section></main>";
    exit;
}

$id = intval($_GET['id']);
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $message = trim($_POST['message']);
    $stmt = $conn->prepare("UPDATE guestbook_messages SET message = ? WHERE id = ?");
    $stmt->bind_param("si", $message, $id);
    $stmt->execute();
    $stmt->close();
    header("Location: manage_posts.php");
    exit;
}

$stmt = $conn->prepare("SELECT username, message FROM guestbook_messages WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($username, $message);
$stmt->fetch();
$stmt->close();
?>
<main>
<link rel="stylesheet" href="admin_update.css">
  <section class="admin-section">
    <div class="admin-card">
      <h2>Update Guestbook Message</h2>
      <form method="post" class="update-form">
        <div class="update-row">
          <label>Username:</label>
          <span><?php echo htmlspecialchars($username); ?></span>
        </div>
        <div class="update-row">
          <label for="message">Message:</label>
          <textarea name="message" id="message" required><?php echo htmlspecialchars($message); ?></textarea>
        </div>
        <button type="submit" class="update-btn"><i class="fas fa-save"></i> Save Changes</button>
        <a href="manage_posts.php" class="admin-btn">Cancel</a>
      </form>
    </div>
  </section>
</main>
<?php
$conn->close();

?>