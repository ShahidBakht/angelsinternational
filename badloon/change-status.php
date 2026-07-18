<?php
include('includes/config.php');

$id = $_GET['pid'];
mysqli_query($con,"update projects set status='completed' where id = '$id' ");

echo "<script>window.open('manage-ongoing-projects','_self');</script>";


?>