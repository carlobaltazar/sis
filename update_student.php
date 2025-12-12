<?php
include('db_connect.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $id = intval($_POST['id']);
  $student_id = mysqli_real_escape_string($conn, $_POST['student_id']);
  $name = mysqli_real_escape_string($conn, $_POST['name']);
  $sex = mysqli_real_escape_string($conn, $_POST['sex']);
  $section = mysqli_real_escape_string($conn, $_POST['section']);
  $address = mysqli_real_escape_string($conn, $_POST['address']);
  $birthdate = mysqli_real_escape_string($conn, $_POST['birthdate']);
  $age = intval($_POST['age']);
  $religion = mysqli_real_escape_string($conn, $_POST['religion']);
  $dialect = mysqli_real_escape_string($conn, $_POST['dialect']);

  // Update the student record
  $query = "
    UPDATE students 
    SET 
      student_id = '$student_id',
      name = '$name',
      sex = '$sex',
      section = '$section',
      address = '$address',
      birthdate = '$birthdate',
      age = '$age',
      religion = '$religion',
      dialect = '$dialect'
    WHERE id = '$id'
  ";

  if (mysqli_query($conn, $query)) {
    // Redirect back to student list or info page
    header("Location: personal_info.php?success=1");
    exit();
  } else {
    echo "<p style='color:red; text-align:center;'>Error updating record: " . mysqli_error($conn) . "</p>";
  }
} else {
  echo "<p>Invalid request.</p>";
}
?>
