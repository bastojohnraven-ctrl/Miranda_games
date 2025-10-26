<?php
include 'db_connect.php';

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get and sanitize input
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    // Basic validation
    if (empty($username) || empty($email) || empty($password)) {
        echo "<p style='color:red;'>All fields are required.</p>";
        exit;
    }

    // Hash the password for security
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Prepare SQL statement to prevent SQL injection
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