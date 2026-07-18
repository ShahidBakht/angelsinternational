<?php
include('includes/config.php');

$id = $_GET['id'];
mysqli_query($con,"delete from contact WHERE id = '$id' ");

echo "<script>window.open('contact-data','_self');</script>";


?>