<?php include('header.php'); ?>
<?php include('db_connect.php'); ?>

<?php
if (isset($_GET['id'])) {
  $id = $_GET['id'];

  // Fetch student
  $student_query = mysqli_query($conn, "SELECT * FROM students WHERE id = '$id'");
  $student = mysqli_fetch_assoc($student_query);

  // Decode existing grades (if any)
  $grades = [];
  if (!empty($student['grades'])) {
    $grades = json_decode($student['grades'], true);
  }

  // Subjects
  $subjects = ["IT 111", "IT 112", "IT 113", "IT 114", "IT 115", "IT 116"];
?>
<div class="page-container">
  <h2 class="page-title">Edit Grades</h2>

  <div class="info-box">
    <p><strong>Student ID:</strong> <?php echo $student['student_id']; ?></p>
    <p><strong>Name:</strong> <?php echo $student['name']; ?></p>
    <p><strong>Section:</strong> <?php echo $student['section']; ?></p>
  </div>

  <form action="update_grade.php" method="POST" id="gradeForm">
    <input type="hidden" name="id" value="<?php echo $student['id']; ?>">

    <table class="grade-table">
      <thead>
        <tr>
          <th>Subject</th>
          <th>Grade</th>
          <th>Remarks</th>
        </tr>
      </thead>
      <tbody>
        <?php
        foreach ($subjects as $subject) {
          $gradeVal = isset($grades[$subject]['grade']) ? $grades[$subject]['grade'] : "";
          $remarkVal = isset($grades[$subject]['remarks']) ? $grades[$subject]['remarks'] : "";
          echo "
          <tr>
            <td>$subject</td>
            <td>
              <select name='grades[$subject][grade]' class='grade-select'>
                <option value='' disabled " . ($gradeVal == "" ? "selected" : "") . ">Select</option>
                <option value='1.00' " . ($gradeVal == '1.00' ? "selected" : "") . ">1.00</option>
                <option value='1.25' " . ($gradeVal == '1.25' ? "selected" : "") . ">1.25</option>
                <option value='1.50' " . ($gradeVal == '1.50' ? "selected" : "") . ">1.50</option>
                <option value='1.75' " . ($gradeVal == '1.75' ? "selected" : "") . ">1.75</option>
                <option value='2.00' " . ($gradeVal == '2.00' ? "selected" : "") . ">2.00</option>
                <option value='2.25' " . ($gradeVal == '2.25' ? "selected" : "") . ">2.25</option>
                <option value='2.50' " . ($gradeVal == '2.50' ? "selected" : "") . ">2.50</option>
                <option value='2.75' " . ($gradeVal == '2.75' ? "selected" : "") . ">2.75</option>
                <option value='3.00' " . ($gradeVal == '3.00' ? "selected" : "") . ">3.00</option>
                <option value='5.00' " . ($gradeVal == '5.00' ? "selected" : "") . ">5.00 (Failed)</option>
              </select>
            </td>
            <td><input type='text' name='grades[$subject][remarks]' class='remarks-field' value='$remarkVal' readonly></td>
          </tr>";
        }
        ?>
      </tbody>
    </table>

    <div class="button-container">
      <button type="submit" class="save-btn">Save</button>
      <a href="view_grade.php?id=<?php echo $student['id']; ?>" class="cancel-btn">Cancel</a>
    </div>
  </form>
</div>

<script>
  // Automatically update remarks based on grade
  document.querySelectorAll('.grade-select').forEach(select => {
    select.addEventListener('change', function() {
      const remarkField = this.closest('tr').querySelector('.remarks-field');
      const grade = parseFloat(this.value);
      if (grade <= 3.00) {
        remarkField.value = "Passed";
      } else {
        remarkField.value = "Failed";
      }
    });
  });
</script>

<style>
  body {
    font-family: Arial, sans-serif;
    background-color: #f4f6f8;
    margin: 0;
  }

  .page-container {
    padding: 20px 40px;
  }

  .page-title {
    color: #2d89ef;
    text-align: center;
    margin-bottom: 25px;
  }

  .info-box {
    background-color: white;
    width: 60%;
    margin: 0 auto 25px auto;
    padding: 15px;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
  }

  .grade-table {
    width: 80%;
    margin: 0 auto;
    border-collapse: collapse;
    background-color: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
  }

  .grade-table th, .grade-table td {
    border: 1px solid #ddd;
    padding: 10px;
    text-align: center;
  }

  .grade-table th {
    background-color: #2d89ef;
    color: white;
  }

  .grade-select {
    padding: 6px;
    border-radius: 6px;
  }

  .remarks-field {
    border: none;
    background: #f9f9f9;
    text-align: center;
    font-weight: bold;
    color: #333;
  }

  .button-container {
    text-align: center;
    margin-top: 20px;
  }

  .save-btn, .cancel-btn {
    padding: 10px 20px;
    border-radius: 6px;
    text-decoration: none;
    color: white;
    margin: 0 5px;
  }

  .save-btn {
    background-color: #2d89ef;
    border: none;
    cursor: pointer;
  }

  .cancel-btn {
    background-color: #f44336;
  }

  .save-btn:hover {
    background-color: #1b5fbf;
  }

  .cancel-btn:hover {
    background-color: #d32f2f;
  }
</style>

</body>
</html>

<?php
} else {
  echo "<p>Invalid request.</p>";
}
?>
