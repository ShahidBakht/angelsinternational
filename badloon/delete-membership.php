<?php
include('includes/config.php');

$id = $_GET['id'];
mysqli_query($con,"delete from tblmembership where id = '$id' ");

echo "<script>window.open('manage-membership','_self');</script>";


?>