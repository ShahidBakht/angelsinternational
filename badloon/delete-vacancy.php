<?php
include('includes/config.php');

$id = $_GET['id'];
mysqli_query($con,"update vacancies set status=0 where id = '$id' ");

echo "<script>window.open('manage-vaccancy','_self');</script>";


?>