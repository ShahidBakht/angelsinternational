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
$project_title=$_POST['project_title'];
$sector=$_POST['sector'];
$location=$_POST['location'];
$budget=$_POST['budget'];
$funded_by=$_POST['funded_by'];
$startdate=$_POST['start-date'];
$enddate=$_POST['end-date'];
$project_activity=$_POST['project_activity'];
$status=$_POST['status'];
$isactive= 1;
$query = mysqli_query($con, "INSERT INTO projects(project_title,sector, location, budget, funded_by, startDate, endDate, project_activity, status, isActive) 
VALUES('$project_title','$sector','$location','$budget','$funded_by','$startdate','$enddate','$project_activity','$status','$isactive')");

if ($query) {
    $msg = "Project Data inserted Successfully.";
} else {
    $error = "MySQL Error: " . mysqli_error($con);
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
    <meta name="keywords" content="Danish Sherzad Logistics Company is a growing logistics firm based in Afghanistan, founded by [Farid Danish] in [2020]. Since its establishment, our activities have spanned across all 34 provinces of Afghanistan">
      <title> ANGELS International | Add Project </title>
        <link rel="icon" href="assets/images/favicon.png">

        <!-- Summernote css -->
        <link href="../plugins/summernote/summernote.css" rel="stylesheet" />

        <!-- Select2 -->
        <link href="../plugins/select2/css/select2.min.css" rel="stylesheet" type="text/css" />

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
		<link rel="stylesheet" href="../plugins/switchery/switchery.min.css">
        <script src="assets/js/modernizr.min.js"></script>
 <script>
function getSubCat(val) {
  $.ajax({
  type: "POST",
  url: "get_subcategory",
  data:'catid='+val,
  success: function(data){
    $("#subcategory").html(data);
  }
  });
  }
  </script>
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
								<div class="page-title-box">
                                    <h4 class="page-title">Add Blogs</h4>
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
<strong>successfull!</strong> <?php echo htmlentities($msg);?>
</div>
<?php } ?>

<!---Error Message--->
<?php if($error){ ?>
<div class="alert alert-danger" role="alert">
<strong>Error!</strong> <?php echo htmlentities($error);?></div>
<?php } ?>


</div>
</div>


                        <div class="row">
                            <div class="col-md-10 col-md-offset-1 text-right">
                                <div class="p-6">
                                    <div class="shadow-custom">
                                        <form name="addpost" onsubmit="clear()" method="post" enctype="multipart/form-data">
                                            <div class="row">

                                                <div class="col-sm-4 form-group m-b-20 text-left">
                                                    <label for="posttitle">Project Tilte</label>
                                                    <input type="text" class="form-control" id="project_title" name="project_title" placeholder="Project Title" required>
                                                </div>
                                                <div class="col-sm-4 m-b-20 text-left">
                                                    <label for="sliderText">Sector</label>
                                                    <input type="text" class="form-control" id="sector" name="sector" placeholder="Project Sector" required>
                                                </div>
                                                <div class="col-sm-4 m-b-20 text-left">
                                                    <label for="sliderText">Location</label>
                                                    <input type="text" class="form-control" id="location" name="location" placeholder="Project Location" required>
                                                </div>
                                            </div>

                                            <div class="row">
                                                 <div class="col-sm-4 m-b-20 text-left">
                                                    <label for="sliderText">Budget</label>
                                                    <input type="text" class="form-control" id="budget" name="budget" placeholder="Budget" required>
                                                </div>
                                                <div class="col-sm-4 m-b-20 text-left">
                                                    <label for="sliderText">Donor</label>
                                                    <input type="text" class="form-control" id="funded_by" name="funded_by" placeholder="Donor" required>
                                                </div>
                                                <div class="col-sm-2 m-b-20 text-left">
                                                    <label for="sliderText">Start Date</label>
                                                    <input type="date" class="form-control" id="start-date" name="start-date" placeholder="Start Date" required>
                                                </div>
                                                <div class="col-sm-2 m-b-20 text-left">
                                                    <label for="sliderText">End Date</label>
                                                    <input type="text" class="form-control" id="end-date" name="end-date" placeholder="Just End Date here as a Text" required>
                                                </div>
                                            </div>
                                             <div class="col-sm-8 m-b-20 text-left">
                                                    <label for="sliderText">Project Activity</label>
                                                    <input type="text" class="form-control" id="project_activity" name="project_activity" placeholder="Project Activity" required>
                                                </div>
                                                <div class="col-sm-4 m-b-20 text-left">
                                                    <label for="sliderText">Project Status</label>
                                                    <select class="form-control" id="status" name="status" required>
                                                <option value="select">Select Project Status </option>
                                                    <option value="ongoing">Ongoing Project </option>
                                                    <option value="completed">Completed Project</option>
                                                </select>
                                                </div>

                                            <button type="submit" name="submit" class="btn btn-success waves-effect waves-light" style="font-weight: bold;"><i class="fas fa-save"></i> Add Project</button>
                                            <button type="button" class="btn btn-danger waves-effect waves-light" style="font-weight: bold;"><i class="fas fa-window-close"></i> Cancel</button>
                                        </form>
                                    </div>
                                </div> <!-- end p-20 -->
                            </div> <!-- end col -->
                        </div>
                        <!-- end row -->



                    </div> <!-- container -->
                </div> <!-- content -->
            </div>

        </div>
        <!-- END wrapper -->

        <script>
            var resizefunc = [];
        </script>
        <script>
            function clear(){
                document.getElementById("project_name").value = "";
            }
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