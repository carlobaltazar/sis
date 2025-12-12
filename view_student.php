<?php include('header.php'); ?>

<div class="page-container">
  <h2 class="page-title">Student Information</h2>

  <div class="info-box">
    <?php
    // Include your database connection
    include('db_connect.php');

    if (isset($_GET['id'])) {
      $id = $_GET['id'];
      $query = "SELECT * FROM students WHERE id = '$id'";
      $result = mysqli_query($conn, $query);

      if ($row = mysqli_fetch_assoc($result)) {
        echo "
        <div class='info-group'><strong>Student ID:</strong> {$row['student_id']}</div>
        <div class='info-group'><strong>Name:</strong> {$row['name']}</div>
        <div class='info-group'><strong>Sex:</strong> {$row['sex']}</div>
        <div class='info-group'><strong>Address:</strong> {$row['address']}</div>
        <div class='info-group'><strong>Birthdate:</strong> {$row['birthdate']}</div>
        <div class='info-group'><strong>Age:</strong> {$row['age']}</div>
        <div class='info-group'><strong>Religion:</strong> {$row['religion']}</div>
        <div class='info-group'><strong>Dialect:</strong> {$row['dialect']}</div>
        ";
      } else {
        echo "<p>No student found.</p>";
      }
    } else {
      echo "<p>Invalid request.</p>";
    }
    ?>

    <div class="button-container">
      <a href="personal_info.php" class="back-btn">Back to List</a>
    </div>
  </div>
</div>

<style>
  body {
    margin: 0;
    font-family: Arial, Helvetica, sans-serif;
    background-color: #f4f6f8;
  }

  .page-container {
    padding: 30px 40px;
  }

  .page-title {
    color: #2d89ef;
    font-size: 1.6rem;
    margin-bottom: 25px;
  }

  .info-box {
    background-color: #fff;
    max-width: 600px;
    margin: 0 auto;
    padding: 25px 30px;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
  }

  .info-group {
    font-size: 1rem;
    margin-bottom: 12px;
    color: #333;
  }

  .info-group strong {
    color: #2d89ef;
  }

  .button-container {
    text-align: right;
    margin-top: 20px;
  }

  .back-btn {
    background-color: #2d89ef;
    color: white;
    padding: 10px 20px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: bold;
    transition: background-color 0.2s;
  }

  .back-btn:hover {
    background-color: #1b5fbf;
  }
</style>

</body>
</html>
