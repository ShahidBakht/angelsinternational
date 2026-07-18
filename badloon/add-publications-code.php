<?php
include('includes/config.php');
if(isset($_POST['submit']))
{
    $title = $_POST['title'];
    $publication_type = $_POST['publication_type'];
    $description = $_POST['description'];
    $url = $_POST['url'];
    $image = $_FILES["image"]["name"];

    $sql = "INSERT INTO publications(title,publication_type,description,url,image) 
            VALUES('$title','$publication_type','$description','$url','$image')";
    $query = mysqli_query($con, $sql);

    if($query){
        move_uploaded_file($_FILES["image"]["tmp_name"],"publications/".$image);
        header('Location: add-publication'); // ✅ result based check
        exit; // مهمه ده چې header وروسته script ودریږي
    }
    else{
        echo "Error: " . mysqli_error($con); // ✅ error reason ښکاره کړه
    }
}
?>
