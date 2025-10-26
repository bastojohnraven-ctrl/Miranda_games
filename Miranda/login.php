<?php

?>
<main>
  <section class="login-section">
    <link rel="stylesheet" href="login.css">
    <div class="login-card">
      <h2><i class="fas fa-user-circle" style="color:#ff512f;"></i> Login to Your Account</h2>
      <form class="login-form" method="post" action="process_login.php">
        <div class="input-group">
          <span class="input-icon"><i class="fas fa-envelope"></i></span>
          <input type="email" name="email" placeholder="Email" required>
        </div>
        <div class="input-group">
          <span class="input-icon"><i class="fas fa-lock"></i></span>
          <input type="password" name="password" placeholder="Password" required>
        </div>
        <button type="submit" class="login-btn">
          <span>Login</span> <i class="fas fa-arrow-right"></i>
        </button>
      </form>
      <p>Don't have an account? <a href="signup.php">Sign Up</a></p>
    </div>
  </section>
</main>
<?php include 'footer.php'; ?>