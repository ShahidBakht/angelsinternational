<?php
include('includes/config.php');
if(isset($_POST['submit']))
{
    $image = $_FILES["image"]["name"];
    $status = 1;

    $query = "insert into organogram (image,status) VALUES ('$image','$status')";

    $run_query = mysqli_query($con, $query);

    if($run_query)
    {
        move_uploaded_file($_FILES["image"]["tmp_name"],"organogram/".$image);
        header('location:add-organogram');
    }
    else
    {
        echo '<script>alert("not inserted");</script>';
    }
    
    header('location:addImage');
}

?>