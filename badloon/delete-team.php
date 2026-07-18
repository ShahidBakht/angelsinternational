<?php
include('includes/config.php');

$id = $_GET['id'];
mysqli_query($con,"delete from team where id = '$id' ");

echo "<script>window.open('manage-team','_self');</script>";


?>