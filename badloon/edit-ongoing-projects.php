<?php 
session_start();
include('includes/config.php');
error_reporting(0);

if(strlen($_SESSION['login'])==0) { 
    header('location:index');
} else {
    if(isset($_POST['update'])) {
        $projecttitle = $_POST['projecttitle'];
        $location = $_POST['location'];
        $startdate = $_POST['start-date'];
        $enddate = $_POST['end-date'];
        $project_details = $_POST['project_details'];
        $status = $_POST['status'];
        $isactive = 1;
        $project_id = intval($_GET['pid']); // Assuming you get this from the URL

        // Update query
        $query = mysqli_query($con, "UPDATE projects SET 
            ProjectTitle = '$projecttitle', 
            location = '$location', 
            startdate = '$startdate', 
            enddate = '$enddate', 
            project_details = '$project_details', 
            status = '$status', 
            isActive = '$isactive' 
            WHERE id = '$project_id'");

        if($query) {
            $msg = "Changes Saved.";
            header('location:manage-ongoing-projects');
            exit(); // Important: make sure to exit after redirecting to prevent further code execution
        } else {
            $error = "Not Saved.";    
        }
    }
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <meta name="description" content="Danish Sherzad Logistics " />
        <meta name="keywords" coent="Danish Sherzad Logistics Company is a growing logistics firm based in Afghanistan, founded by [Farid Danish] in [2020]. Since its establishment, our activities have spanned across all 34 provinces of Afghanistan">
          <title> ANGELS International | Edit OG Projects  </title>
        <link rel="icon" href="assets/images/favicon.png">

        <!-- App favicon -->
        <link rel="shortcut icon" href="assets/images/favicon.png">
        <!-- App title -->

        <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.0/css/all.css" integrity="sha384-lZN37f5QGtY3VHgisS14W3ExzMWZxybE1SJSEsQp9S+oqd12jhcu+A56Ebc1zFSJ" crossorigin="anonymous">

        <!-- Summernote css -->
        <link href="../plugins/summernote/summernote.css" rel="stylesheet" />

        <!-- Select2 -->
        <link href="../plugins/select2/css/select2.min.css" rel="stylesheet" type="text/css" />

        <!-- Jquery filer css -->
        <link href="../plugins/jquery.filer/css/jquery.filer.css" rel="stylesheet" />
        <link href="../plugins/jquery.filer/css/themes/jquery.filer-dragdropbox-theme.css" rel="stylesheet" />

        <!-- App css -->
        <link href="assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
        <link href="assets/css/core.css" rel="stylesheet" type="text/css" />
        <link href="assets/css/components.css" rel="stylesheet" type="text/css" />
        <link href="assets/css/icons.css" rel="stylesheet" type="text/css" />
        <link href="assets/css/pages.css" rel="stylesheet" type="text/css" />
        <link href="assets/css/menu.css" rel="stylesheet" type="text/css" />
        <link href="assets/css/responsive.css" rel="stylesheet" type="text/css" />
		<link rel="stylesheet" href="../plugins/switchery/switchery.min.css">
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
            <div class="content-page">
                <!-- Start content -->
                <div class="content">
                    <div class="container">


                        <div class="row">
							<div class="col-xs-12">
								<div class="page-title-box">
                                    <h4 class="page-title">Edit Ongoing Project</h4>
                                    <div class="clearfix"></div>
                                </div>
							</div>
						</div>
                        <!-- end row -->

<div class="row">
<div class="col-sm-6 text-right" style="float: right;">  
<!---Success Message--->  
<?php if($msg){ ?>
<div class="alert alert-success" role="alert">
<strong>Successfull!</strong> <?php echo htmlentities($msg);?>
</div>
<?php } ?>

<!---Error Message--->
<?php if($error){ ?>
<div class="alert alert-danger" role="alert">
<strong>Error!</strong> <?php echo htmlentities($error);?></div>
<?php } ?>


</div>
</div>

<?php
$project_id=intval($_GET['pid']);
$query=mysqli_query($con,"select * from projects where id='$project_id' and status='ongoing' and isActive=1 ");
while($row=mysqli_fetch_array($query))
{
?>
                        <div class="row">
                            <div class="col-md-10 col-md-offset-1">
                                <div class="p-6">
                                    <div class="">
                                    <form name="addpost" onsubmit="clear()" method="post" enctype="multipart/form-data">
                                            <div class="form-group m-b-20 text-left">
                                                <label for="posttitle">Project Title</label>
                                                <input type="text" class="form-control" id="projecttitle" value="<?php  echo $row['projectTitle'];  ?>" name="projecttitle" placeholder="Project Title" required>
                                            </div>
                                            <div class="row">
                                                <div class="col-sm-12 m-b-20 text-left">
                                                    <label for="sliderText">Location</label>
                                                    <input type="text" class="form-control" id="location" value="<?php  echo $row['location'];  ?>"  name="location" placeholder="Project Location" required>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-sm-12 m-b-20 text-left">
                                                    <label for="sliderText">Start Date</label>
                                                    <input type="date" class="form-control" id="start-date" value="<?php  echo $row['startDate'];  ?>"  name="start-date" placeholder="Project Title" required>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-sm-12 m-b-20 text-left">
                                                    <label for="sliderText">End Date</label>
                                                    <input type="text" class="form-control" id="end-date" value="<?php  echo $row['endDate'];  ?>"  name="end-date" placeholder="Just End Date here as a Text" required>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <div class="card-box">
                                                        <h4 class="m-b-30 m-t-0 header-title">Project Details</h4>
                                                        <textarea class="summernote" name="project_details" required><?php  echo $row['project_details'];  ?></textarea>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-sm-12 m-b-20 text-left">
                                                    <label for="sliderText">Project Status</label>
                                                    <select class="form-control" id="status" name="status" required>
                                                <option value="select">Select Project Status </option>
                                                    <option value="<?php echo $row['status'];  ?>">Ongoing Project </option>
                                                    <option value="<?php echo $row['status'];  ?>">Completed Project</option>
                                                </select>
                                                </div>
                                            </div>
                                            <button type="submit" name="update" class="btn btn-success waves-effect waves-light" style="font-weight: bold;"><i class="fas fa-save"></i> Edit Project</button>
                                            <button type="button" class="btn btn-danger waves-effect waves-light" style="font-weight: bold;"><i class="fas fa-window-close"></i> Cancel</button>
                                        </form>
                                </div> <!-- end p-20 -->
                            </div> <!-- end col -->
                        </div>
                        <!-- end row -->

<?php   }  ?>

                    </div> <!-- container -->

                </div> <!-- content -->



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
        <script src="../plugins/switchery/switchery.min.js"></script>

        <!--Summernote js-->
        <script src="../plugins/summernote/summernote.min.js"></script>
        <!-- Select 2 -->
        <script src="../plugins/select2/js/select2.min.js"></script>
        <!-- Jquery filer js -->
        <script src="../plugins/jquery.filer/js/jquery.filer.min.js"></script>

        <!-- page specific js -->
        <script src="assets/pages/jquery.blog-add.init.js"></script>

        <!-- App js -->
        <script src="assets/js/jquery.core.js"></script>
        <script src="assets/js/jquery.app.js"></script>

        <script>

            jQuery(document).ready(function(){

                $('.summernote').summernote({
                    height: 240,                 // set editor height
                    minHeight: null,             // set minimum height of editor
                    maxHeight: null,             // set maximum height of editor
                    focus: false                 // set focus to editable area after initializing summernote
                });
                // Select2
                $(".select2").select2();

                $(".select2-limiting").select2({
                    maximumSelectionLength: 2
                });
            });
        </script>
  <script src="../plugins/switchery/switchery.min.js"></script>

        <!--Summernote js-->
        <script src="../plugins/summernote/summernote.min.js"></script>

    </body>
</html>
<?php } ?>