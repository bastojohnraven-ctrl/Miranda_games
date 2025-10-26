<?php
session_start();
include 'db_connect.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "<main><section class='admin-section'><div class='admin-card'><h2>Access Denied</h2><p>You must be logged in to view this page.</p><a href='login.php' class='admin-btn'>Login</a></div></section></main>";
    include 'footer.php';
    exit;
}

// Validate user ID
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    echo "<main><section class='admin-section'><div class='admin-card'><h2>Invalid User</h2><p>User ID not found.</p><a href='manage_users.php' class='admin-btn'>Back</a></div></section></main>";
    include 'footer.php';
    exit;
}

// Process update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);

    // Basic validation
    if (empty($username) || empty($email)) {
        $error = "Username and Email cannot be empty.";
    } else {
        $stmt = $conn->prepare("UPDATE users SET username = ?, email = ? WHERE id = ?");
        $stmt->bind_param("ssi", $username, $email, $id);
        if ($stmt->execute()) {
            $success = "User updated successfully!";
        } else {
            $error = "Failed to update user. Email might already be in use.";
        }
        $stmt->close();
    }
}

// Fetch user data
$stmt = $conn->prepare("SELECT username, email, created_at FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($username, $email, $created_at);
$stmt->fetch();
$stmt->close();
?>

<main>
<link rel="stylesheet" href="admin_users.css">
  <section class="admin-section">
    <div class="admin-card">
      <h2><i class="fas fa-user-edit" style="color:#dd2476;"></i> Update User</h2>
      <?php if (isset($success)): ?>
        <div class="success-msg">
          <i class="fas fa-check-circle"></i> <?php echo $success; ?>
        </div>
      <?php elseif (isset($error)): ?>
        <div class="error-msg">
          <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
        </div>
      <?php endif; ?>
      <form method="post" class="update-user-form">
        <div class="update-row">
          <label for="username"><i class="fas fa-user"></i> Username:</label>
          <input type="text" name="username" id="username" value="<?php echo htmlspecialchars($username); ?>" required>
        </div>
        <div class="update-row">
          <label for="email"><i class="fas fa-envelope"></i> Email:</label>
          <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($email); ?>" required>
        </div>
        <div class="update-row">
          <label><i class="fas fa-calendar-alt"></i> Joined:</label>
          <span><?php echo date("M d, Y", strtotime($created_at)); ?></span>
        </div>
        <button type="submit" class="update-btn"><i class="fas fa-save"></i> Save Changes</button>
        <a href="manage_users.php" class="admin-btn">Cancel</a>
      </form>
    </div>
  </section>
</main>
<?php
$conn->close();
include 'footer.php';
?>