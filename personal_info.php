<?php include('header.php'); ?>
<?php include('back_button.php'); ?>

<div class="page-container">
  <h2 class="page-title">Personal Information</h2>

  <div class="table-container">
    <h3>Student Info</h3>

    <div class="add-button-container">
      <a href="add_student.php" class="add-btn">+ Add Student</a>
    </div>

    <table>
      <thead>
        <tr>
          <th>No.</th>
          <th>Student ID</th>
          <th>Name</th>
          <th>Sex</th>
          <th>Section</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
<?php
include('db_connect.php');
$result = mysqli_query($conn, "SELECT * FROM students");

// start counter
$no = 1;

while ($row = mysqli_fetch_assoc($result)) {
    echo "
    <tr>
        <td>" . $no++ . "</td>  <!-- This will count 1, 2, 3, ... -->
        <td>{$row['student_id']}</td>
        <td>{$row['name']}</td>
        <td>{$row['sex']}</td>
        <td>{$row['section']}</td>
        <td class='actions'>
            <a href='edit_student.php?id={$row['id']}' class='edit-btn'>Edit</a>
            <a href='delete.php?id={$row['id']}' class='delete-btn' onclick=\"return confirm('Are you sure you want to delete this student?');\">Delete</a>
            <a href='view_student.php?id={$row['id']}' class='view-btn'>View More</a>
        </td>
    </tr>";
}
?>


        <!-- Rows will appear here after adding students -->
      </tbody>
    </table>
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
  }

  .table-container {
    background-color: white;
    width: 80%;
    max-width: 900px;
    margin: 0 auto;
    padding: 20px 25px;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
  }

  .table-container h3 {
    margin-bottom: 20px;
    color: #333;
    text-align: center;
  }

  .add-button-container {
    text-align: right;
    margin-bottom: 10px;
  }

  .add-btn {
    background-color: #2d89ef;
    color: white;
    padding: 8px 15px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 0.95rem;
    transition: background-color 0.2s;
  }

  .add-btn:hover {
    background-color: #1b5fbf;
  }

  table {
    width: 100%;
    border-collapse: collapse;
  }

  th, td {
    padding: 12px;
    border-bottom: 1px solid #ddd;
    text-align: center;
  }

  th {
    background-color: #2d89ef;
    color: white;
  }

  tr:hover {
    background-color: #f1f5ff;
  }

  .actions a {
    text-decoration: none;
    color: white;
    padding: 6px 12px;
    border-radius: 6px;
    margin: 0 3px;
    font-size: 0.9rem;
  }

  .edit-btn {
    background-color: #4CAF50;
  }

  .edit-btn:hover {
    background-color: #3e8e41;
  }

  .delete-btn {
    background-color: #f44336;
  }

  .delete-btn:hover {
    background-color: #d32f2f;
  }

  .actions a {
  text-decoration: none;
  padding: 6px 12px;
  border-radius: 5px;
  color: white;
  margin-right: 5px;
  font-size: 0.9rem;
}

.edit-btn {
  background-color: #ffc107;
}

.delete-btn {
  background-color: #dc3545;
}

.view-btn {
  background-color: #28a745;
}

.edit-btn:hover {
  background-color: #e0a800;
}

.delete-btn:hover {
  background-color: #c82333;
}

.view-btn:hover {
  background-color: #218838;
}


</style>

</body>
</html>
