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
$position_title=$_POST['position_title'];
$job_location=$_POST['job_location'];
$employment_type=$_POST['employment_type'];
$vaccancy_number=$_POST['vaccancy_number'];
$no_of_jobs=$_POST['no_of_jobs'];
$salary=$_POST['salary'];
$duration=$_POST['duration'];
$years_of_experience=$_POST['years_of_experience'];
$gender=$_POST['gender'];
$education=$_POST['education'];
$closing_date=$_POST['closing_date'];
$job_summary=$_POST['job_summary'];
$responsibilities=$_POST['responsibilities'];
$requirements=$_POST['requirements'];
$submission_guidelines=$_POST['submission_guidelines'];
$submission_email=$_POST['submission_email'];
$status=1;

$query = $con->prepare("INSERT INTO vacancies (position_title, job_location, employment_type, vaccancy_number,no_of_jobs,salary, duration, years_of_experience, gender, education, closing_date, job_summary, responsibilities, requirements, submission_guidelines, submission_email, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

// Bind parameters to the prepared statement
$query->bind_param("ssssssssssssssssi", $position_title, $job_location, $employment_type, $vaccancy_number, $no_of_jobs, $salary, $duration, $years_of_experience, $gender, $education, $closing_date, $job_summary, $responsibilities, $requirements, $submission_guidelines, $submission_email, $status);

// Execute the prepared statement
$exec = $query->execute();

if ($exec) {
    $msg = "Vacancy added successfully.";
} else {
    $error = "Vacancy has not been added.";    
}

// Close the prepared statement and database connection
$query->close();
$con->close();
}
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
           <title> ANGELS International | Add vacancies </title>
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
                                    <li class="completed"><a href="javascript:void(0);">Add New Vaccancy </a></li>
                                </ul>
							</div>
						</div>
                        <!-- end row -->

<div class="row">
<div class="col-sm-6">  
<!---Success Message--->  
<?php if($msg){ ?>
<div class="alert alert-success" role="alert">
<strong>Success</strong> <?php echo htmlentities($msg);?>
</div>
<?php } ?>

<!---Error Message--->
<?php if($error){ ?>
<div class="alert alert-danger" role="alert">
<strong>Error</strong> <?php echo htmlentities($error);?></div>
<?php } ?>

</div>
</div>
                        <div class="row">
                            <div class="col-md-10 col-md-offset-1">
                                <div class="p-6">
                                    <div class="shadow-custom">
                                        <form name="add-vaccancy" method="post">
                                           <div class="row">

                                            <div class="col-sm-4 form-group m-b-20">
                                                    <label for="posttitle">Position Title</label>
                                                    <input type="text" class="form-control" id="posttitle" name="position_title" placeholder="Post Title" required>
                                                </div>
                                                <div class="col-sm-4 m-b-20">
                                                    <label for="posttitle">Job Location</label>
                                                    <input type="text" class="form-control" id="posttitle" name="job_location" placeholder="Job Location" required>
                                                </div>
                                                <div class="col-sm-4 m-b-20">
                                                    <label for="posttitle">Employment Type</label>
                                                    <input type="text" class="form-control" id="posttitle" name="employment_type" placeholder="Employment Type" required>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-sm-4 m-b-20">
                                                    <label for="posttitle">Vaccancy Number</label>
                                                    <input type="text" class="form-control" id="posttitle" name="vaccancy_number" placeholder="Vaccancy Number" required>
                                                </div>
                                                <div class="col-sm-4 m-b-20">
                                                    <label for="posttitle">No of Jobs</label>
                                                    <input type="text" class="form-control" name="no_of_jobs" placeholder="No of Jobs" required>
                                                </div>
                                                <div class="col-sm-4 m-b-20">
                                                    <label for="posttitle">Salary</label>
                                                    <input type="text" class="form-control" name="salary" placeholder="salary" required>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-sm-4 m-b-20">
                                                    <label for="posttitle">Duration</label>
                                                    <input type="text" class="form-control" id="posttitle" name="duration" placeholder="duration" required>
                                                </div>
                                            
                                                <div class="col-sm-4 m-b-20">
                                                    <label for="posttitle">Years of Experience</label>
                                                    <input type="text" class="form-control" id="posttitle" name="years_of_experience" placeholder="Years of Experience" required>
                                                </div>
                                                <div class="col-sm-4 m-b-20">
                                                    <label for="posttitle">Gender</label>
                                                    <input type="text" class="form-control" id="posttitle" name="gender" placeholder="Gender" required>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-sm-6 m-b-20">
                                                    <label for="posttitle">Education</label>
                                                    <input type="text" class="form-control" id="posttitle" name="education" placeholder="Education" required>
                                                </div>
                                                <div class="col-sm-6 m-b-20">
                                                    <label for="posttitle">Closing Date</label>
                                                    <input type="date" class="form-control" id="posttitle" name="closing_date" placeholder="Closing Date" required>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <div class="card-box">
                                                        <h4 class="m-b-30 m-t-0 header-title"><b>Job Summary</b></h4>
                                                        <textarea class="summernote" name="job_summary" required></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <div class="card-box">
                                                        <h4 class="m-b-30 m-t-0 header-title"><b>Responsibilities</b></h4>
                                                        <textarea class="summernote" name="responsibilities" required></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <div class="card-box">
                                                        <h4 class="m-b-30 m-t-0 header-title"><b>Requirements</b></h4>
                                                        <textarea class="summernote" name="requirements" required></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <div class="card-box">
                                                        <h4 class="m-b-30 m-t-0 header-title"><b>Submission Guidelines</b></h4>
                                                        <textarea class="summernote" name="submission_guidelines" required></textarea>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-sm-12 m-b-20">
                                                    <label for="posttitle">Submission Email</label>
                                                    <input type="text" class="form-control" id="posttitle" name="submission_email" placeholder="Submission Email" required>
                                                </div>
                                            </div>

                                            <button type="submit" name="submit" class="btn btn-success waves-effect waves-light" style="font-weight: bold;"><i class="fas fa-save"></i> Upload Vacancy</button>
                                            <button type="button" class="btn btn-danger waves-effect waves-light" style="font-weight: bold;"><i class="fas fa-window-close"></i> Cancel</button>
                                        </form>
                                    </div>
                                </div> <!-- end p-20 -->
                            </div> <!-- end col -->
                        </div>
                        <!-- end row -->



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