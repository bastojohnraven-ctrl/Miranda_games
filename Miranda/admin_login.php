<?php
session_start();
include 'db_connect.php';

// If already logged in as admin, redirect to admin dashboard
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: admin.php");
    exit;
}

// Handle admin login
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $admin_username = trim($_POST['admin_username']);
    $admin_password = $_POST['admin_password'];

    // Fetch admin from database
    $stmt = $conn->prepare("SELECT id, username, password FROM admins WHERE username = ?");
    $stmt->bind_param("s", $admin_username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($id, $username, $hashed_password);
        $stmt->fetch();

        if (password_verify($admin_password, $hashed_password)) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $id;
            $_SESSION['admin_username'] = $username;
            header("Location: admin.php");
            exit;
        } else {
            $error = "Invalid username or password.";
        }
    } else {
        $error = "Invalid username or password.";
    }
    $stmt->close();
}
?>

<main>
<link rel="stylesheet" href="admin_login.css">
  <section class="admin-section">
    <div class="admin-card">
      <h2><i class="fas fa-user-shield" style="color:#dd2476;"></i> Admin Login</h2>
      <?php if (isset($error)): ?>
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
          <input type="password" name="admin_password" placeholder="Admin Password" required>
        </div>
        <button type="submit" class="login-btn">
          <span>Login</span> <i class="fas fa-arrow-right"></i>
        </button>
      </form>
      <p class="admin-register-link">Want to create an admin account? <a href="admin_register.php">Register here</a></p>
    </div>
  </section>
</main>
