<?php
include('db_connect.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $id = $_POST['id'];
  $grades = $_POST['grades'];

  // Encode the grades array to JSON format
  $grades_json = json_encode($grades);

  // Update the student's grades in the database
  $query = "UPDATE students SET grades = '$grades_json' WHERE id = '$id'";

  if (mysqli_query($conn, $query)) {
    // Redirect back to view_grade.php for that student
    header("Location: view_grade.php?id=" . $id);
    exit();
  } else {
    echo "Error updating grades: " . mysqli_error($conn);
  }
} else {
  echo "Invalid request.";
}
?>
