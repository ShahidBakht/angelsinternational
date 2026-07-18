<?php 
session_start();
include('includes/config.php');
error_reporting(0);
if(strlen($_SESSION['login'])==0)
  { 
header('location:index');
}
else{

// For adding post  
if(isset($_POST['submit']))
{
$vdescription=$_POST['vdescription'];
$imgfile=$_FILES["videoImage"]["name"];
$videoLink=$_POST['videoLink'];
// get the image extension
$extension = substr($imgfile,strlen($imgfile)-4,strlen($imgfile));
// allowed extensions
$allowed_extensions = array(".jpg",".JPG",".JPEG",".jpg","PNG",".png",".gif");
// Validation for allowed extensions .in_array() function searches an array for a specific value.
if(!in_array($extension,$allowed_extensions))
{
echo "<script>alert('Invalid format. Only jpg / jpeg/ png /gif format allowed');</script>";
}
else
{
$imgnewfile=$imgfile;
$imgnewfile=$videoName.$imgnewfile;
//rename the image file
$imgnewfile=md5($imgnewfile).$extension;
// Code for move image into directory
move_uploaded_file($_FILES["videoImage"]["tmp_name"],"video-images/".$imgnewfile);

$query=mysqli_query($con,"insert into videos(vdescription,vimage,vlink) values('$vdescription','$imgnewfile','$videoLink')");
if($query)
{
$msg="Video Uploaded";
}
else{
$error="Video not Uplaoded.";    
} 

}
}
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description" content="Social Justice and Development Organization (SJDO) is Independent non-allied, non-political, non-profitable, non-governmental civil society organization established on March 3, 2009 in Afghanistan and registered with the Ministry of Justice license No. 1425." />
    <meta name="keywords" content="SJCDO,sjcdo, SJCDO afghanistan,sjcdo.org,Social Justice & Capacity Development Organization, Development,Justice, justice, capacity, Social Justice & Capacity Development Organization organization afghanistan">
     <title> ANGELS International | Add Video </title>
        <link rel="icon" href="assets/images/favicon.png">

        <!-- Jquery filer css -->
        <link href="../plugins/jquery.filer/css/jquery.filer.css" rel="stylesheet" />
        <link href="../plugins/jquery.filer/css/themes/jquery.filer-dragdropbox-theme.css" rel="stylesheet" />

        <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.0/css/all.css" integrity="sha384-lZN37f5QGtY3VHgisS14W3ExzMWZxybE1SJSEsQp9S+oqd12jhcu+A56Ebc1zFSJ" crossorigin="anonymous">

        <!-- App css -->
        <link href="assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
        <link href="assets/css/core.css" rel="stylesheet" type="text/css" />
        <link href="assets/css/components.css" rel="stylesheet" type="text/css" />
        <link href="assets/css/icons.css" rel="stylesheet" type="text/css" />
        <link href="assets/css/pages.css" rel="stylesheet" type="text/css" />
        <link href="assets/css/menu.css" rel="stylesheet" type="text/css" />
        <link href="assets/css/responsive.css" rel="stylesheet" type="text/css" />
        <script src="assets/js/modernizr.min.js"></script>
 
    </head>

    <body class="fixed-left">

        <!-- Begin page -->
        <div id="wrapper">

            <!-- Top Bar Start -->
           <?php include('includes/topheader.php');?>
            <!-- ========== Left Sidebar Start ========== -->
             <?php include('includes/leftsidebar.php');?>
            <!-- Left Sidebar End -->



            <!-- ============================================================== -->
            <!-- Start right Content here -->
            <!-- ============================================================== -->
            <div class="content-page" style="margin-bottom:50px;">
                <!-- Start content -->
                <div class="content">
                    <div class="container">

                        <div class="row ">
							<div class="col-xs-12 text-left">
								<div class="page-title-box ">
                                    <h4 class="page-title">Upload Video</h4>
                                    <div class="clearfix"></div>
                                </div>
							</div>
						</div>
                        <!-- end row -->

<div class="row">
<div class="col-sm-6 text-right" style="float: right;">  
<!---Success Message--->  
<?php if($msg){ ?>
<div class="alert alert-success text-right float-right" role="alert">
<strong>Successfull!</strong> <?php echo htmlentities($msg);?>
</div>
<?php } ?>

<!---Error Message--->
<?php if($error){ ?>
<div class="alert alert-danger text-right" role="alert">
<strong>Error!</strong> <?php echo htmlentities($error);?></div>
<?php } ?>


</div>
</div>

                        <div class="row">
                            <div class="col-md-10 col-md-offset-1 text-right">
                                <div class="p-6">
                                    <div class="shadow-custom">
                                        <form name="addvideo" method="post" enctype="multipart/form-data">
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <div class="card-box text-left">
                                                        <h4 class="m-b-30 m-t-0 header-title"><b>Video Image</b></h4>
                                                        <input type="file" class="form-control" id="videoImage" name="videoImage"  required>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-sm-12 m-b-20 text-left">
                                                    <label for="vdescription">Short Description</label>
                                                    <textarea class="form-control" id="vdescription" name="vdescription" placeholder="Short Description about video" required></textarea>
                                                </div>
                                            </div>

                                            <div class="form-group m-b-20 text-left">
                                                <label for="videoLink">Video Link</label>
                                                <input type="text" class="form-control" id="videoLink" name="videoLink" placeholder="Youtube ID like : cajSxnjQC00" required>
                                            </div>
                                            <button type="submit" name="submit" class="btn btn-success waves-effect waves-light" style="font-weight: bold;"><i class="fas fa-save"></i>Upload Video</button>
                                            <button type="button" class="btn btn-danger waves-effect waves-light" style="font-weight: bold;"><i class="fas fa-window-close"></i> Cancel </button>
                                        </form>
                                    </div>
                                </div> <!-- end p-20 -->
                            </div> <!-- end col -->
                        </div>
                        <!-- end row -->

                    </div> <!-- container -->

                </div> <!-- content -->

  

            </div>

            <!-- ============================================================== -->
            <!-- End Right content here -->
            <!-- ============================================================== -->


        </div>
        <!-- END wrapper -->

        <script>
            var resizefunc = [];
        </script>

        <!-- jQuery  -->
        <script src="assets/js/jquery.min.js"></script>
        <script src="assets/js/bootstrap.min.js"></script>
        <script src="assets/js/detect.js"></script>
        <script src="assets/js/fastclick.js"></script>
        <script src="assets/js/jquery.blockUI.js"></script>
        <script src="assets/js/waves.js"></script>
        <script src="assets/js/jquery.slimscroll.js"></script>
        <script src="assets/js/jquery.scrollTo.min.js"></script>

        <!-- App js -->
        <script src="assets/js/jquery.core.js"></script>
        <script src="assets/js/jquery.app.js"></script>

    </body>
</html>
<?php } ?>