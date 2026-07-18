<?php
include('includes/config.php');

$id = $_GET['id'];
mysqli_query($con,"update rfqs set status=0 where id = '$id' ");

echo "<script>window.open('manage-rfq','_self');</script>";


?>