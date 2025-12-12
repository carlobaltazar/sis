<?php
include('db_connect.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = $_POST['student_id'];
    $name = $_POST['name'];
    $sex = $_POST['sex'];
    $section = $_POST['section'];
    $address = $_POST['address'];
    $birthdate = $_POST['birthdate'];
    $age = $_POST['age'];
    $religion = $_POST['religion'];
    $dialect = $_POST['dialect'];

    $sql = "INSERT INTO students (student_id, name, sex, section, address, birthdate, age, religion, dialect)
            VALUES ('$student_id', '$name', '$sex', '$section','$address', '$birthdate', '$age', '$religion', '$dialect')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Student added successfully!'); window.location='personal_info.php';</script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
?>
