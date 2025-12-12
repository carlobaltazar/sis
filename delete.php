<?php
include('db_connect.php');

if (isset($_GET['id'])) {
  $id = $_GET['id'];

  $query = "DELETE FROM students WHERE id = '$id'";
  $result = mysqli_query($conn, $query);

  if ($result) {
    header("Location: personal_info.php?msg=deleted");
    exit();
  } else {
    echo "Error deleting record: " . mysqli_error($conn);
  }
} else {
  echo "Invalid request.";
}
include('db_connect.php');

$id = $_GET['id'];

// Delete query
mysqli_query($conn, "DELETE FROM students WHERE id = '$id'");

// ✅ Redirect back to personal_info.php
header("Location: personal_info.php");
exit();
?>
