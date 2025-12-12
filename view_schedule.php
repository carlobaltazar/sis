<?php include('header.php'); ?>
<?php include('db_connect.php'); ?>

<?php
if (isset($_GET['id'])) {
  $id = intval($_GET['id']);
  $student_query = mysqli_query($conn, "SELECT * FROM students WHERE id = '$id'");
  $student = mysqli_fetch_assoc($student_query);

  if (!$student) {
    echo "<p style='color:red; text-align:center;'>⚠️ Student not found.</p>";
    exit();
  }

  $schedule_result = mysqli_query($conn, "SELECT * FROM schedules WHERE student_id = '$id'");
  $schedule = (mysqli_num_rows($schedule_result) > 0)
    ? json_decode(mysqli_fetch_assoc($schedule_result)['schedule'], true)
    : [];
?>
<div class="page-container">
  <h2 class="page-title">Class Schedule</h2>

  <div class="info-box">
    <p><strong>Student ID:</strong> <?= htmlspecialchars($student['student_id']); ?></p>
    <p><strong>Name:</strong> <?= htmlspecialchars($student['name']); ?></p>
    <p><strong>Section:</strong> <?= htmlspecialchars($student['section']); ?></p>
  </div>

  <div class="table-container">
    <table class="schedule-table">
      <thead>
        <tr>
          <th>Subject</th>
          <th>Day</th>
          <th>Time</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($schedule)): ?>
          <?php foreach ($schedule as $row): ?>
            <tr>
              <td><?= htmlspecialchars($row['subject']); ?></td>
              <td><?= htmlspecialchars($row['day']); ?></td>
              <td><?= htmlspecialchars($row['time']); ?></td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="3" style="text-align:center;">Click edit schedule to add schedule.<br>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <div class="button-container">
    <a href="edit_schedule.php?id=<?= $student['id']; ?>" class="edit-btn">Edit Schedule</a>
    <a href="class_schedule.php" class="back-btn">Back</a>
  </div>
</div>

<style>
  body { background-color: #f4f6f8; font-family: Arial, sans-serif; margin: 0; }
  .page-container { padding: 20px 40px; }
  .page-title { color: #2d89ef; text-align: center; margin-bottom: 25px; }
  .info-box, .table-container {
    background: white; padding: 15px; border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1); width: 80%;
    margin: 0 auto 20px auto;
  }
  table { width: 100%; border-collapse: collapse; }
  th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
  th { background-color: #2d89ef; color: white; }
  .button-container { text-align: center; margin-top: 20px; }
  .edit-btn, .back-btn {
    color: white; padding: 10px 20px; border-radius: 6px;
    text-decoration: none; margin: 5px;
  }
  .edit-btn { background-color: #ff9800; }
  .edit-btn:hover { background-color: #e68900; }
  .back-btn { background-color: #2d89ef; }
  .back-btn:hover { background-color: #1b5fbf; }
</style>
<?php
} else {
  echo "<p>Invalid request.</p>";
}
?>
