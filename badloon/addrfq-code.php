<?php
include('includes/config.php');
if(isset($_POST['submit']))
{
    $title = $_POST['title'];
    $description = $_POST['description'];
    $closing_date = $_POST['closing_date'];
    $url = $_POST['url'];

  
    $sql="INSERT INTO rfqs(title,description,closing_date,url) VALUES('$title','$description','$closing_date','$url')";
    mysqli_query($con,$sql);

    if($sql){
        header('location:add-rfq');
    }
    else{
        echo "not";
    }
    
}
?>

