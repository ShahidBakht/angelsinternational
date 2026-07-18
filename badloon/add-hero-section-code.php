<?php
include('includes/config.php');
if(isset($_POST['submit']))
{
    $english_title = $_POST['english-title'];
    $pashto_title = $_POST['pashto-title'];
    $image = $_FILES["image"]["name"];
    $status = 1;

    $sql = "INSERT INTO hero_section(english_title,pashto_title,image,status) 
            VALUES('$english_title','$pashto_title','$image','$status')";
    $query = mysqli_query($con, $sql);

    if($query){
        move_uploaded_file($_FILES["image"]["tmp_name"],"hero/".$image);
        header('Location: add-hero-section'); // ✅ result based check
        exit; // مهمه ده چې header وروسته script ودریږي
    }
    else{
        echo "Error: " . mysqli_error($con); // ✅ error reason ښکاره کړه
    }
}
?>
