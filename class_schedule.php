<?php include('header.php'); ?>
<?php include('back_button.php'); ?>
<?php include('db_connect.php'); ?>

<div class="page-container">
  <h2 class="page-title">Class Schedule</h2>

  <div class="table-container">
    <table>
      <thead>
        <tr>
          <th>No.</th>
          <th>Student ID</th>
          <th>Name</th>
          <th>Section</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $result = mysqli_query($conn, "SELECT id, student_id, name, section FROM students");
        $no = 1;
        while ($row = mysqli_fetch_assoc($result)) {
          echo "
          <tr>
            <td>" . $no++ . "</td>
            <td>{$row['student_id']}</td>
            <td>{$row['name']}</td>
            <td>{$row['section']}</td>
            <td>
              <a href='view_schedule.php?id={$row['id']}' class='view-btn'>View</a>
              
            </td>
          </tr>";
        }
        ?>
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
    margin-bottom: 25px;
  }

  .table-container {
    background-color: white;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    overflow: hidden;
  }

  table {
    width: 100%;
    border-collapse: collapse;
  }

  th, td {
    padding: 12px 16px;
    border-bottom: 1px solid #ddd;
    text-align: left;
  }

  th {
    background-color: #2d89ef;
    color: white;
  }

  tr:hover {
    background-color: #f1f1f1;
  }

  .view-btn {
    display: inline-block;
    background-color: #2d89ef;
    color: white;
    padding: 8px 12px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 0.9rem;
  }

  .view-btn:hover {
    background-color: #1b5fbf;
  }

  /* .edit-btn {
    display: inline-block;
    background-color: #ff9800;
    color: white;
    padding: 8px 12px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 0.9rem;
    margin-left: 5px;
  }

  .edit-btn:hover {
    background-color: #e68900;
  } */
</style>

</body>
</html>
