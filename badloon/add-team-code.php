<?php
include('includes/config.php');
if(isset($_POST['submit']))
{
    $image = $_FILES["image"]["name"];
    $name = $_POST['name'];
    $position = $_POST['position'];
    $details = $_POST['details'];
    $facebook = $_POST['facebook'];

    $query = "insert into team (image,name,position,details,facebook) VALUES ('$image','$name','$position','$details','$facebook')";

    $run_query = mysqli_query($con, $query);

    if($run_query)
    {
        move_uploaded_file($_FILES["image"]["tmp_name"],"team/".$image);
        $msg="Record  Inserted.";
    }
    else
    {
        echo '<script>alert("not inserted");</script>';
        $error="Record not Inserted.";
    }
    
    header('location:add-team');
}

?>