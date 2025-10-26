<?php
include 'db_connect.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    // Basic validation
    if (empty($email) || empty($password)) {
        echo "<p style='color:red;'>Both fields are required.</p>";
        exit;
    }

    // Prepare statement to get user
    $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE email = ?");
    if ($stmt) {
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        // If user exists
        if ($stmt->num_rows === 1) {
            $stmt->bind_result($id, $username, $hashed_password);
            $stmt->fetch();

            // Verify password
            if (password_verify($password, $hashed_password)) {
                // Set session variables
                $_SESSION['user_id'] = $id;
                $_SESSION['username'] = $username;
                // Redirect to index.php
                header("Location: index.php");
                exit;
            } else {
                echo "<p style='color:red;'>Invalid email or password.</p>";
            }
        } else {
            echo "<p style='color:red;'>Invalid email or password.</p>";
        }
        $stmt->close();
    } else {
        echo "<p style='color:red;'>Database error: " . $conn->error . "</p>";
    }
    $conn->close();
}
?>