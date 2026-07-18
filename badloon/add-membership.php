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
    $imgfile = $_FILES["memberimage"]["name"];
    $status = 1;

    // get the image extension
    $extension = strtolower(pathinfo($imgfile, PATHINFO_EXTENSION));

    // allowed extensions
    $allowed_extensions = array("jpg", "jpeg", "png", "gif", "webp", "mp4", "mkv");

    if (!in_array($extension, $allowed_extensions)) {
        echo "<script>alert('Invalid format. Only jpg / jpeg/ png /gif/webp allowed');</script>";
    } else {
        // rename image file
        $imgnewfile = md5(time() . $imgfile) . "." . $extension;

        // move image
        if (move_uploaded_file($_FILES["memberimage"]["tmp_name"], "membership/" . $imgnewfile)) {
            // Prepare query
            $query = $con->prepare("INSERT INTO tblmembership (image, status) VALUES (?, ?)");
            
            if ($query === false) {
                die("Query preparation failed: " . $con->error);
            }

            // Bind parameters
            $query->bind_param("si", $imgnewfile, $status);

            // Execute and check success
            if ($query->execute()) {
                $msg = "Image Added Successfully.";
            } else {
                $error = "Image has not been added.";
            }

            $query->close();
        } else {
            echo "<script>alert('File upload failed.');</script>";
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
        <meta name="description" content="Humanitarian organization for advocay & development" />
        <meta name="keywords" content="HOAD is a voluntary non-political, non-profitable humanitarian organization primarily established in 2003 as a society to respond to the need of the Afghan people in order to sustain, strengthen and promote peace & tolerance culture, advocate human rights, tackle humanitarian issues, and facilitate good governance initiatives. HOAD is managed by independent non-partisan indigenous as well expatriate professionals who have been experiencing practically & technically in various fields of capacity buildings of humanitarian sectors and community development in the region.">
        <title> ANGELS International | Add Membership or Donor </title>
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
        <link rel='stylesheet' id='droidarabicnaskh-css'  href='https://fonts.googleapis.com/earlyaccess/droidarabicnaskh' type='text/css' media='all' />
        <link rel='stylesheet' id='Droid+Sans-css'  href='https://fonts.googleapis.com/css?family=Droid+Sans%3Aregular%2C700' type='text/css' media='all' />
    </head>

    <body class="fixed-right">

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

                        <div class="row">
							<div class="col-xs-12">
                                <ul class="breadcrumb wizard">
                                    <li class="completed"><a href="dashboard">Dashboard</a></li>
                                    <li class="completed"><a href="javascript:void(0);">Add New Member</a></li>
                                </ul>
							</div>
						</div>
                        <!-- end row -->

                        <div class="row">
                            <div class="col-md-10 col-md-offset-1 text-right">
                                <div class="p-6">
                                    <div class="">
                                        <form name="add-member" method="post" enctype="multipart/form-data">
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <div class="card-box text-left">
                                                        <h4 class="m-b-30 m-t-0 header-title"><b> Image</b></h4>
                                                        <input type="file" class="form-control" id="image" name="memberimage"  required>
                                                    </div>
                                                </div>
                                                
                                           
                                            <button type="submit" name="submit" class="btn btn-success waves-effect waves-light" style="font-weight: bold;"><i class="fas fa-save"></i>Add Member</button>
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
<?php   }  ?>