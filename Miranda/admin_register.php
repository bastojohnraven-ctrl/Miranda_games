<?php
session_start();
include 'db_connect.php';

// If already logged in as admin, redirect to admin dashboard
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: admin.php");
    exit;
}

// Handle admin registration
// ... existing code above ...

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $admin_username = trim($_POST['admin_username']);
    $admin_password = $_POST['admin_password'];
    $admin_confirm = $_POST['admin_confirm'];

    // Basic validation
    if (empty($admin_username) || empty($admin_password) || empty($admin_confirm)) {
        $error = "All fields are required.";
    } elseif ($admin_password !== $admin_confirm) {
        $error = "Passwords do not match.";
    } else {
        // Check if username already exists
        $stmt_check = $conn->prepare("SELECT id FROM admins WHERE username = ?");
        $stmt_check->bind_param("s", $admin_username);
        $stmt_check->execute();
        $stmt_check->store_result();
        if ($stmt_check->num_rows > 0) {
            $error = "Username already exists. Please choose another.";
        } else {
            // Username is available, proceed to register
            $hashed_password = password_hash($admin_password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
            if ($stmt) {
                $stmt->bind_param("ss", $admin_username, $hashed_password);
                if ($stmt->execute()) {
                    $success = "Admin account created! You may now log in.";
                } else {
                    $error = "Failed to register admin. Please try again.";
                }
                $stmt->close();
            } else {
                $error = "Database error: " . $conn->error;
            }
        }
        $stmt_check->close();
    }
}
?>

<main>
<link rel="stylesheet" href="admin_login.css">
  <section class="admin-section">
    <div class="admin-card">
      <h2><i class="fas fa-user-plus" style="color:#ff512f;"></i> Admin Registration</h2>
      <?php if (isset($success)): ?>
        <div class="success-msg">
          <i class="fas fa-check-circle"></i> <?php echo $success; ?>
        </div>
      <?php elseif (isset($error)): ?>
        <div class="error-msg">
          <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
        </div>
      <?php endif; ?>
      <form class="admin-login-form" method="post" action="">
        <div class="input-group">
          <span class="input-icon"><i class="fas fa-user"></i></span>
          <input type="text" name="admin_username" placeholder="Admin Username" required>
        </div>
        <div class="input-group">
          <span class="input-icon"><i class="fas fa-lock"></i></span>
          <input type="password" name="admin_password" placeholder="Password" required>
        </div>
        <div class="input-group">
          <span class="input-icon"><i class="fas fa-lock"></i></span>
          <input type="password" name="admin_confirm" placeholder="Confirm Password" required>
        </div>
        <button type="submit" class="login-btn">
          <span>Register</span> <i class="fas fa-user-plus"></i>
        </button>
      </form>
      <p class="admin-register-link">Already have an admin account? <a href="admin_login.php">Login here</a></p>
    </div>
  </section>
</main>
<?php
include 'footer.php';
?>