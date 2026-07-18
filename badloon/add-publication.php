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
        <meta charset="UTF-8">
    <meta name="description" content="HHRD hhrdafghanistan hhrd.org">
    <meta name="keywords" content="  Helping Hand for Relief and Development (HHRD) is a global humanitarian relief and development organization responding to human sufferings in emergency and disaster situations anywhere ">
        <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
<meta name="kewords" content="OPN, NGO, ngo, Charity, Need, need, Humanitarian, People, Afghanistan, non profit, Shpoul, Education, water, Nutirition" />
    <meta name="description" content="The Organization of People in Need (OPN) is a national, non-governmental, non-profit organization established in 2017 in Afghanistan with the purpose of assisting individuals and communities affected by poverty, conflict, natural disasters and social fragmentation.">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
       <title> ANGELS International | Add Publication </title>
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

                        <div class="row">
							<div class="col-xs-12">
                                <ul class="breadcrumb wizard">
                                    <li class="completed"><a href="dashboard">Dashboard</a></li>
                                    <li class="completed"><a href="javascript:void(0);">Add Publications</a></li>
                                </ul>
							</div>
						</div>
                        <!-- end row -->

                       <div class="row">
  <div class="col-md-10 col-md-offset-1 text-left">
    <div class="p-6 shadow-custom">
      <form name="add-publications" method="post" action="add-publications-code" enctype="multipart/form-data">

        <!-- row 1: Title, Description, Closing Date -->
        <div class="row">
          <div class="col-md-4 form-group m-b-20">
            <label for="title">Title</label>
            <input type="text" class="form-control" id="title" name="title" placeholder="Title of Publication" required>
          </div>
           <div class="col-md-4 m-b-20 text-left">
              <label for="sliderText">Publication Type</label>
              <select name="publication_type" class="form-control" required>
                <option value="">Select Type</option>
                <option value="annual_reports">Annual Reports</option>
                <option value="project_completion_reports">Project Completion Reports</option>
                <option value="assesments_reports">Assessment Reports</option>
            </select>                                               
          </div>
          <div class="col-md-4 form-group m-b-20">
            <label for="description">Description</label>
            <input type="text" class="form-control" id="description" name="description" placeholder="Description" required>
          </div>

        
        <!-- row 2: File Link, Image -->
        <div class="row">
          <div class="col-md-6 form-group m-b-20">
            <label for="url">File Google Drive Link</label>
            <input type="text" class="form-control" id="url" name="url" placeholder="The file's Google Drive link" required>
          </div>

          <div class="col-md-6 form-group m-b-20">
            <label for="image">Image</label>
            <input type="file" class="form-control" id="image" name="image" required>
          </div>
        </div>

        <!-- buttons -->
        <div class="form-group mt-3">
          <button type="submit" name="submit" class="btn btn-success waves-effect waves-light" style="font-weight: bold;">
            <i class="fas fa-save"></i> Add Publication
          </button>
          <button type="button" class="btn btn-danger waves-effect waves-light" style="font-weight: bold;">
            <i class="fas fa-window-close"></i> Cancel
          </button>
        </div>
      </form>
    </div>
  </div>
</div>


                    </div> <!-- container -->

                </div> <!-- content -->

           <?php include('includes/footer.php');?>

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