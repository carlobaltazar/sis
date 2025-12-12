<?php include('header.php'); ?>

<div class="page-container">
  <h2 class="page-title">Add New Student</h2>

  <div class="form-container">
    <form action="save_student.php" method="POST">
      <div class="form-group">
        <label for="student_id">Student ID</label>
        <input type="text" id="student_id" name="student_id" placeholder="Enter Student ID" required>
      </div>

      <div class="form-group">
        <label for="name">Full Name</label>
        <input type="text" id="name" name="name" placeholder="Enter Full Name" required>
      </div>

      <div class="form-group">
        <label for="sex">Sex</label>
        <input type="text" id="sex" name="sex" placeholder="Enter Sex (Male/Female)" required>
      </div>

      <div class="form-group">
        <label for="section">Section</label>
        <select id="section" name="section" required>
          <option value="">-- Select Section --</option>
          <option value="11-EMERALD">11 - EMERALD</option>
          <option value="11-PERLISIAN">11 - PERLISIAN</option>
          <option value="11-JADE">11 - JADE</option> <!-- ✅ Added new section -->
        </select>
      </div>

      <div class="form-group">
        <label for="address">Address</label>
        <input type="text" id="address" name="address" placeholder="Enter Address" required>
      </div>

      <div class="form-group">
        <label for="birthdate">Birthdate</label>
        <input type="date" id="birthdate" name="birthdate" required>
      </div>

      <div class="form-group">
        <label for="age">Age</label>
        <input type="number" id="age" name="age" placeholder="Enter Age" required>
      </div>

      <div class="form-group">
        <label for="religion">Religion</label>
        <input type="text" id="religion" name="religion" placeholder="Enter Religion" required>
      </div>

      <div class="form-group">
        <label for="dialect">Dialect</label>
        <input type="text" id="dialect" name="dialect" placeholder="Enter Dialect" required>
      </div>

      <div class="button-container">
        <button type="submit" class="save-btn">Save</button>
        <a href="personal_info.php" class="cancel-btn">Cancel</a>
      </div>
    </form>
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
  .form-container { 
    background-color: white; 
    width: 60%; 
    max-width: 650px; 
    margin: 0 auto; 
    padding: 25px; 
    border-radius: 10px; 
    box-shadow: 0 2px 8px rgba(0,0,0,0.1); 
  }
  .form-group { 
    margin-bottom: 20px; 
  }
  label { 
    display: block; 
    font-weight: bold; 
    margin-bottom: 8px; 
    color: #333; 
  }
  input, select { 
    width: 100%; 
    padding: 10px; 
    border: 1px solid #ccc; 
    border-radius: 6px; 
    font-size: 1rem; 
  }
  .button-container { 
    display: flex; 
    justify-content: space-between; 
    align-items: center; 
  }
  .save-btn { 
    background-color: #2d89ef; 
    color: white; 
    padding: 10px 20px; 
    border: none; 
    border-radius: 6px; 
    cursor: pointer; 
    font-size: 1rem; 
  }
  .save-btn:hover { 
    background-color: #1b5fbf; 
  }
  .cancel-btn { 
    background-color: #f44336; 
    color: white; 
    padding: 10px 20px; 
    border-radius: 6px; 
    text-decoration: none; 
    font-size: 1rem; 
  }
  .cancel-btn:hover { 
    background-color: #d32f2f; 
  }
</style>

</body>
</html>
