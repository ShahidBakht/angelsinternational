<?php
include('includes/config.php');

$id = $_GET['id'];
mysqli_query($con,"update publications set status=0 where id = '$id' ");

echo "<script>window.open('manage-publication','_self');</script>";


?>