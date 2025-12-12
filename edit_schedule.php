<?php include('header.php'); ?>
<?php include('db_connect.php'); ?>

<?php
if (isset($_GET['id'])) {
  $id = intval($_GET['id']);

  // Fetch student info
  $student = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM students WHERE id = '$id'"));
  if (!$student) {
    echo "<p style='color:red; text-align:center;'>⚠️ Student not found.</p>";
    exit();
  }

  // Fetch schedule record
  $result = mysqli_query($conn, "SELECT * FROM schedules WHERE student_id = '$id'");
  if (mysqli_num_rows($result) > 0) {
    $schedule_row = mysqli_fetch_assoc($result);
    $schedule = json_decode($schedule_row['schedule'], true);
  } else {
    // Default subjects
    $subjects = ["IT 111", "IT 112", "IT 113", "IT 114", "IT 115", "IT 116"];
    $schedule = [];
    foreach ($subjects as $subject) {
      $schedule[] = ["subject" => $subject, "day" => "", "time" => ""];
    }
  }
?>
<div class="page-container">
  <h2 class="page-title">Edit Class Schedule</h2>

  <div class="info-box">
    <p><strong>Student ID:</strong> <?= htmlspecialchars($student['student_id']); ?></p>
    <p><strong>Name:</strong> <?= htmlspecialchars($student['name']); ?></p>
    <p><strong>Section:</strong> <?= htmlspecialchars($student['section']); ?></p>
  </div>

  <form action="update_schedule.php" method="POST">
    <input type="hidden" name="student_id" value="<?= $student['id']; ?>">

    <table class="schedule-table">
      <thead>
        <tr>
          <th>Subject</th>
          <th>Day</th>
          <th>Time</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($schedule as $index => $row): ?>
          <tr>
            <td><input type="text" name="schedule[<?= $index ?>][subject]" value="<?= $row['subject'] ?>" readonly></td>
            <td>
              <select name="schedule[<?= $index ?>][day]" required>
                <option value="">Select Day</option>
                <?php
                  $days = ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday"];
                  foreach ($days as $day) {
                    $selected = ($row['day'] == $day) ? "selected" : "";
                    echo "<option value='$day' $selected>$day</option>";
                  }
                ?>
              </select>
            </td>
            <td><input type="text" name="schedule[<?= $index ?>][time]" value="<?= $row['time'] ?>" placeholder="e.g. 8 AM - 11 AM" required></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <div class="button-container">
      <button type="submit" class="save-btn">Save Changes</button>
      <a href="view_schedule.php?id=<?= $student['id'] ?>" class="cancel-btn">Cancel</a>
    </div>
  </form>
</div>

<style>
  body { background-color: #f4f6f8; font-family: Arial, sans-serif; }
  .page-container { padding: 20px 40px; }
  .page-title { color: #2d89ef; text-align: center; margin-bottom: 20px; }
  .info-box { background: white; padding: 15px; width: 60%; margin: 0 auto 20px auto; border-radius: 10px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); }
  table { width: 100%; border-collapse: collapse; background: white; }
  th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
  th { background-color: #2d89ef; color: white; }
  input, select { padding: 6px; border-radius: 6px; border: 1px solid #ccc; }
  .button-container { text-align: center; margin-top: 20px; }
  .save-btn, .cancel-btn {
    padding: 10px 20px; border-radius: 6px; text-decoration: none; color: white;
  }
  .save-btn { background-color: #2d89ef; border: none; cursor: pointer; }
  .cancel-btn { background-color: #f44336; }
  .save-btn:hover { background-color: #1b5fbf; }
  .cancel-btn:hover { background-color: #d32f2f; }
</style>
<?php
} else {
  echo "<p>Invalid request.</p>";
}
?>
