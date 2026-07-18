<?php
include('includes/config.php');

$id = $_GET['aid'];
mysqli_query($con,"update tblpost set Is_Active=0 WHERE id = '$id' ");

echo "<script>window.open('manage-activity','_self');</script>";


?>