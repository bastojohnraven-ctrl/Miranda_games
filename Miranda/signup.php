<?php 
include 'db_connect.php';

// Check if form submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get and sanitize input
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    // Validate input (basic)
    if (empty($username) || empty($email) || empty($password)) {
        echo "<p style='color:red;'>All fields are required.</p>";
        exit;
    }

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Prepare SQL statement (prevents SQL injection)
    $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    if ($stmt) {
        $stmt->bind_param("sss", $username, $email, $hashed_password);

        // Execute and check result
        if ($stmt->execute()) {
            echo "<p style='color:green;'>Signup successful! You can now <a href='login.php'>login</a>.</p>";
        } else {
            // Duplicate email error
            if ($conn->errno == 1062) {
                echo "<p style='color:red;'>Email already registered.</p>";
            } else {
                echo "<p style='color:red;'>Signup failed: " . $conn->error . "</p>";
            }
        }
        $stmt->close();
    } else {
        echo "<p style='color:red;'>Database error: " . $conn->error . "</p>";
    }

    $conn->close();
}
?>
<main>
  <section class="signup-section">
    <link rel="stylesheet" href="signup.css">
    <div class="signup-card">
      <h2>Create Your Account</h2>
      <form class="signup-form" method="post" action="process_signup.php">
        <input type="text" name="username" placeholder="Username" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" class="signup-btn">Sign Up</button>
      </form>
      <p>Already have an account? <a href="login.php">Login</a></p>
    </div>
  </section>
</main>
<?php include 'footer.php'; ?>