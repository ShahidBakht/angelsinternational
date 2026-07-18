<?php
include('includes/config.php'); // database connection file

if (isset($_POST['submit'])) {
    // Collect form data
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $title = mysqli_real_escape_string($con, $_POST['title']);
    $gender = mysqli_real_escape_string($con, $_POST['gender']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $status = 1;

    // Insert query
    $query = "INSERT INTO members (name, title, gender, email, status)
              VALUES ('$name', '$title', '$gender', '$email', '$status')";
    $run_query = mysqli_query($con, $query);

    if ($run_query) {
        echo "<script>alert('Member added successfully');</script>";
        echo "<script>window.open('add-member','_self');</script>";
    } else {
        echo "<script>alert('Failed to add member: " . mysqli_error($con) . "');</script>";
    }
}
?>