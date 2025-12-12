<?php
include('db_connect.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $student_id = intval($_POST['student_id']);
  $schedule = json_encode($_POST['schedule'], JSON_PRETTY_PRINT);

  if (!$student_id) {
    die("❌ Invalid student ID.");
  }

  // Check if schedule exists
  $check = mysqli_query($conn, "SELECT * FROM schedules WHERE student_id = '$student_id'");
  if (mysqli_num_rows($check) > 0) {
    $query = "UPDATE schedules SET schedule = '$schedule' WHERE student_id = '$student_id'";
  } else {
    $query = "INSERT INTO schedules (student_id, schedule) VALUES ('$student_id', '$schedule')";
  }

  if (mysqli_query($conn, $query)) {
    echo "
    <html>
      <head>
        <meta http-equiv='refresh' content='2;url=view_schedule.php?id=$student_id'>
        <style>
          body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            flex-direction: column;
          }
          .message-box {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
          }
          .success {
            color: #2e7d32;
            font-size: 1.2rem;
            margin-bottom: 10px;
          }
          .note {
            font-size: 0.9rem;
            color: #555;
          }
        </style>
      </head>
      <body>
        <div class='message-box'>
          <div class='success'>✅ Schedule updated successfully!</div>
          <div class='note'>Redirecting to your schedule...</div>
        </div>
      </body>
    </html>
    ";
  } else {
    echo "❌ Error: " . mysqli_error($conn);
  }
} else {
  echo "Invalid request.";
}
?>
