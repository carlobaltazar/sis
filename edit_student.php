<?php include('header.php'); ?> 
<?php include('db_connect.php'); ?>

<?php
if (isset($_GET['id'])) {
  $id = intval($_GET['id']);
  $query = "SELECT * FROM students WHERE id = '$id'";
  $result = mysqli_query($conn, $query);

  if ($row = mysqli_fetch_assoc($result)) {
?>

<div class="page-container">
  <h2 class="page-title">Edit Student Information</h2>

  <div class="form-container">
    <!-- Form start -->
    <form action="update_student.php" method="POST">

      <!-- ✅ Hidden input for the student’s database ID -->
      <input type="hidden" name="id" value="<?php echo htmlspecialchars($row['id']); ?>">

      <div class="form-group">
        <label for="student_id">Student ID</label>
        <input type="text" id="student_id" name="student_id" value="<?php echo htmlspecialchars($row['student_id']); ?>" required>
      </div>

      <div class="form-group">
        <label for="name">Full Name</label>
        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($row['name']); ?>" required>
      </div>

      <div class="form-group">
        <label for="sex">Sex</label>
        <input type="text" id="sex" name="sex" value="<?php echo htmlspecialchars($row['sex']); ?>" required>
      </div>

      <!-- ✅ Section Dropdown -->
      <div class="form-group">
        <label for="section">Section</label>
        <select id="section" name="section" required>
          <option value="">-- Select Section --</option>
          <option value="11-EMERALD" <?php if($row['section'] == '11-EMERALD') echo 'selected'; ?>>11 - EMERALD</option>
          <option value="11-PERLISIAN" <?php if($row['section'] == '11-PERLISIAN') echo 'selected'; ?>>11 - PERLISIAN</option>
          <option value="11-JADE" <?php if($row['section'] == '11-JADE') echo 'selected'; ?>>11 - JADE</option>
        </select>
      </div>

      <div class="form-group">
        <label for="address">Address</label>
        <input type="text" id="address" name="address" value="<?php echo htmlspecialchars($row['address']); ?>" required>
      </div>

      <div class="form-group">
        <label for="birthdate">Birthdate</label>
        <input type="date" id="birthdate" name="birthdate" value="<?php echo htmlspecialchars($row['birthdate']); ?>" required>
      </div>

      <div class="form-group">
        <label for="age">Age</label>
        <input type="number" id="age" name="age" value="<?php echo htmlspecialchars($row['age']); ?>" required>
      </div>

      <div class="form-group">
        <label for="religion">Religion</label>
        <input type="text" id="religion" name="religion" value="<?php echo htmlspecialchars($row['religion']); ?>" required>
      </div>

      <div class="form-group">
        <label for="dialect">Dialect</label>
        <input type="text" id="dialect" name="dialect" value="<?php echo htmlspecialchars($row['dialect']); ?>" required>
      </div>

      <div class="button-container">
        <button type="submit" class="save-btn">Update</button>
        <a href="personal_info.php" class="cancel-btn">Cancel</a>
      </div>
    </form>
    <!-- Form end -->
  </div>
</div>

<style>
  body {
    margin: 0;
    font-family: Arial, Helvetica, sans-serif;
    background-color: #f4f6f8;
  }

  .page-container {
    padding: 20px 40px;
  }

  .page-title {
    color: #2d89ef;
    font-size: 1.5rem;
    margin-bottom: 30px;
    text-align: center;
  }

  .form-container {
    background-color: white;
    width: 60%;
    max-width: 650px;
    margin: 0 auto;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
  }

  .form-group {
    margin-bottom: 20px;
  }

  label {
    display: block;
    font-weight: bold;
    margin-bottom: 8px;
    color: #333;
  }

  input, select {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 1rem;
    background-color: white;
  }

  .button-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
  }

  .save-btn {
    background-color: #2d89ef;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 1rem;
  }

  .save-btn:hover {
    background-color: #1b5fbf;
  }

  .cancel-btn {
    background-color: #f44336;
    color: white;
    padding: 10px 20px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 1rem;
  }

  .cancel-btn:hover {
    background-color: #d32f2f;
  }
</style>

</body>
</html>

<?php
  } else {
    echo "<p style='color:red; text-align:center;'>⚠️ Student not found.</p>";
  }
} else {
  echo "<p style='color:red; text-align:center;'>⚠️ Invalid request.</p>";
}
?>
