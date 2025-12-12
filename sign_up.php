<?php include('header.php'); ?>

<div class="container">
  <div class="signup-box">
    <h2>Create Account</h2>
    <!-- Removed form submission for now, replaced with direct link to index -->
    <form>
      <input type="text" name="name" placeholder="Enter Name" required>
      <input type="password" name="password" placeholder="Enter Password" required>
      <input type="password" name="confirm_password" placeholder="Confirm Password" required>
      <a href="index.php" class="signup-button">Sign Up</a>
    </form>

    <div class="login-link">
      Already have an account? <a href="index.php">Login</a>
    </div>
  </div>
</div>

<style>
  body {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: 100vh;
    background-color: #f4f6f8;
  }

  .container {
    display: flex;
    justify-content: center;
    align-items: center;
    flex: 1;
    width: 100%;
  }

  .signup-box {
    background-color: white;
    width: 350px;
    padding: 30px 25px;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    text-align: center;
    margin-top: 30px;
  }

  .signup-box h2 {
    margin-bottom: 25px;
    color: #333;
  }

  .signup-box input[type="text"],
  .signup-box input[type="password"] {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 1rem;
  }

  .signup-button {
    display: block;
    text-align: center;
    width: 100%;
    background-color: #2d89ef;
    color: white;
    padding: 10px;
    border-radius: 6px;
    font-size: 1rem;
    cursor: pointer;
    transition: background-color 0.2s;
    text-decoration: none;
  }

  .signup-button:hover {
    background-color: #1b5fbf;
  }

  .login-link {
    margin-top: 15px;
    font-size: 0.9rem;
  }

  .login-link a {
    color: #2d89ef;
    text-decoration: none;
    font-weight: 600;
  }

  .login-link a:hover {
    text-decoration: underline;
  }
</style>

</body>
</html>
