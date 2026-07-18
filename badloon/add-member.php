<?php 
session_start();
include('includes/config.php');
error_reporting(0);
if(strlen($_SESSION['login'])==0)
  { 
header('location:index');
}
else{
 ?>
<!DOCTYPE html>
<html>
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="kewords" content="OSK Consulting & Engineers" />
    <meta name="description" content="OSK Consulting Engineers is a team of passionate structural engineers who bring experience from working with some of the industry’s leading firms and on prominent projects across the country.">
      <title> ANGELS International | Add Active Member </title>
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
                                    <li class="completed"><a href="javascript:void(0);">Add New Image</a></li>
                                </ul>
							</div>
						</div>
                        <!-- end row -->

                        <div class="row">
                            <div class="col-md-10 col-md-offset-1 text-right">
                                <div class="p-6">
                                    <div class="">
                                    <div class="shadow-custom">
                                        <form name="addmember" action="add-member-code" onsubmit="clear()" method="post" enctype="multipart/form-data">
                                            <div class="row">

                                                <div class="col-sm-4 form-group m-b-20 text-left">
                                                    <label for="posttitle">Member Name</label>
                                                    <input type="text" class="form-control" id="project_title" name="name" placeholder="Member Name" required>
                                                </div>
                                                <div class="col-sm-4 m-b-20 text-left">
                                                    <label for="sliderText">Title</label>
                                                    <input type="text" class="form-control" id="location" name="title" placeholder="Title" required>
                                                </div>
                                                <div class="col-sm-4 m-b-20 text-left">
                                                    <label for="sliderText">Gender</label>
                                                    <select name="gender" class="form-control" required>
                                                        <option value="">Select gender</option>
                                                        <option value="Male">Male</option>
                                                        <option value="Female">Female</option>
                                                        <option value="Other">Other</option>
                                                    </select>                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-sm-12 m-b-20 text-left">
                                                    <label for="sliderText">Email</label>
                                                    <input type="text" class="form-control" id="funded_by" name="email" placeholder="Email" required>
                                                </div>
                                            </div>
                                            

                                            <button type="submit" name="submit" class="btn btn-success waves-effect waves-light" style="font-weight: bold;"><i class="fas fa-save"></i> Add Project</button>
                                            <button type="button" class="btn btn-danger waves-effect waves-light" style="font-weight: bold;"><i class="fas fa-window-close"></i> Cancel</button>
                                        </form>
                                    </div>
                                           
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