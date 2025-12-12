<?php include('header.php'); ?>

<div class="home-container">
  <nav class="menu">
    <ul>
      <li><a href="personal_info.php">Personal Information</a></li>
      <li><a href="grade.php">Student Grades</a></li>
      <li><a href="class_schedule.php">Class Schedule</a></li>

      <!-- ✅ Logout link with confirmation -->
      <li><a href="index.php" onclick="return confirmLogout()">Log Out</a></li>
    </ul>
  </nav>

  <div class="content">
    <h2>Welcome to the Student Information System</h2>
    <p>Select an option from the menu on the left.</p>
  </div>
</div>

<script>
  // ✅ Simple confirmation before logout
  function confirmLogout() {
    return confirm("Are you sure you want to log out?");
  }
</script>

<style>
  body {
    background-color: #f4f6f8;
    margin: 0;
    font-family: Arial, Helvetica, sans-serif;
  }

  .home-container {
    display: flex;
    height: 100vh;
  }

  /* Vertical menu on the left side */
  .menu {
    width: 250px;
    background-color: #ffffff;
    box-shadow: 2px 0 8px rgba(0, 0, 0, 0.1);
    padding: 40px 20px;
  }

  .menu ul {
    list-style: none;
    padding: 0;
    margin: 0;
  }

  .menu li {
    margin-bottom: 25px;
  }

  .menu li a {
    text-decoration: none;
    color: #2d89ef;
    font-weight: bold;
    font-size: 1.3rem;
    transition: color 0.2s;
  }

  .menu li a:hover {
    color: #1b5fbf;
  }

  /* Content area (right side) */
  .content {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 20px;
  }

  .content h2 {
    color: #444;
    font-size: 1.2rem;
    font-weight: 500;
    margin-bottom: 10px;
  }

  .content p {
    color: #666;
    font-size: 0.95rem;
  }
</style>

</body>
</html>
