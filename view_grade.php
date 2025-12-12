<?php include('header.php'); ?>
<?php include('db_connect.php'); ?>

<?php
if (isset($_GET['id'])) {
  $id = $_GET['id'];
  $query = "SELECT * FROM students WHERE id = '$id'";
  $result = mysqli_query($conn, $query);

  if ($row = mysqli_fetch_assoc($result)) {

    // Decode grades JSON from database
    $grades = [];
    if (!empty($row['grades'])) {
      $grades = json_decode($row['grades'], true);
    }

    // Default subjects (if no grades yet)
    $subjects = ["IT 111", "IT 112", "IT 113", "IT 114", "IT 115", "IT 116"];
?>

<div class="page-container">
  <h2 class="page-title">Student Grades</h2>

  <div class="info-box">
    <p><strong>Student ID:</strong> <?php echo $row['student_id']; ?></p>
    <p><strong>Name:</strong> <?php echo $row['name']; ?></p>
    <p><strong>Section:</strong> <?php echo $row['section']; ?></p>
  </div>

  <div class="table-container">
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
          $grade_value = isset($grades[$subject]['grade']) ? $grades[$subject]['grade'] : '-';
          $remarks = isset($grades[$subject]['remarks']) ? $grades[$subject]['remarks'] : '-';

          echo "
          <tr>
            <td>$subject</td>
            <td>$grade_value</td>
            <td>$remarks</td>
          </tr>";
        }
        ?>
      </tbody>
    </table>
  </div>

  <div class="button-container">
    <button onclick="window.print()" class="print-btn">Print</button>
    <a href="grade.php" class="back-btn">Back</a>
    <a href="edit_grade.php?id=<?php echo $row['id']; ?>" class="edit-btn">Edit Grades</a>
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
    font-size: 1.6rem;
    margin-bottom: 25px;
    text-align: center;
  }

  .info-box {
    background-color: white;
    width: 80%;
    margin: 0 auto 25px auto;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
  }

  .table-container {
    display: flex;
    justify-content: center;
  }

  .grade-table {
    width: 80%;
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

  .grade-table tr:nth-child(even) {
    background-color: #f9f9f9;
  }

  .grade-table tr:hover {
    background-color: #f1f1f1;
  }

  .button-container {
    text-align: center;
    margin-top: 25px;
  }

  .back-btn, .print-btn, .edit-btn {
    background-color: #2d89ef;
    color: white;
    padding: 10px 20px;
    border-radius: 6px;
    text-decoration: none;
    margin: 0 5px;
    cursor: pointer;
    border: none;
  }

  .edit-btn {
    background-color: #ff9800;
  }

  .back-btn:hover, .print-btn:hover, .edit-btn:hover {
    opacity: 0.85;
  }

  @media print {
    .button-container {
      display: none;
    }
  }
</style>

</body>
</html>

<?php
  } else {
    echo "<p>Student not found.</p>";
  }
} else {
  echo "<p>Invalid request.</p>";
}
?>
