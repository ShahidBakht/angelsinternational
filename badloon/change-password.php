<?php
session_start();
error_reporting(0);
if(strlen($_SESSION['login']) == 0)
  { 
header('location:index');
}
else{
    
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Establish database connection (replace with your actual connection code)
        $con = mysqli_connect("localhost", "root", "", "boostbuilder");
    
        // Check if connection is successful
        if (!$con) {
            die("Connection failed: " . mysqli_connect_error());
        }
    
        // Retrieve form data
        $currentPassword = $_POST["password"];
        $newPassword = $_POST["newpassword"];
        $confirmPassword = $_POST["confirmpassword"];
        $adminid = $_SESSION['login'];
    
        // Check if new password and confirm password match
        if ($newPassword != $confirmPassword) {
            $error = "New & Confirm Password do not match.";
        } else {
            // Hash the current password
            $currentPasswordHash = sha1($currentPassword);
    
            // Query to retrieve stored password hash
            $query = "SELECT AdminPassword FROM tbladmin WHERE AdminUserName = '$adminid'";
            $result = mysqli_query($con, $query);
    
            // Check if user exists
            if (mysqli_num_rows($result) > 0) {
                $row = mysqli_fetch_assoc($result);
                $storedPasswordHash = $row['AdminPassword'];
    
                // Verify current password
                if ($currentPasswordHash == $storedPasswordHash) {
                    // Hash the new password
                    $newPasswordHash = sha1($newPassword);
    
                    // Update the password in the database
                    $updateQuery = "UPDATE tbladmin SET AdminPassword = '$newPasswordHash' WHERE AdminUserName = '$adminid'";
                    if (mysqli_query($con, $updateQuery)) {
                        $msg = "Password Updated successfully.";
                    } else {
                        $error = "Error updating password: " . mysqli_error($con);
                    }
                } else {
                    $error = "Current password is incorrect.";
                }
            } else {
                $error = "User not found.";
            }
        }
    
        // Close database connection
        mysqli_close($con);
    }
    ?>
    


<!DOCTYPE html>
<html>
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="kewords" content="OSK Consulting & Engineers" />
    <meta name="description" content="OSK Consulting Engineers is a team of passionate structural engineers who bring experience from working with some of the industry’s leading firms and on prominent projects across the country.">
    <title> ANGELS International | Change Password </title>
        <link rel="icon" href="assets/images/favicon.png">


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
        <link rel='stylesheet' id='droidarabicnaskh-css'  href='https://fonts.googleapis.com/earlyaccess/droidarabicnaskh' type='text/css' media='all' />
    <link rel='stylesheet' id='Droid+Sans-css'  href='https://fonts.googleapis.com/css?family=Droid+Sans%3Aregular%2C700' type='text/css' media='all' />
    <script type="text/javascript">
function valid()
{
if(document.chngpwd.password.value=="")
{
alert("Enter old password");
document.chngpwd.password.focus();
return false;
}
else if(document.chngpwd.newpassword.value=="")
{
alert("Enter new password");
document.chngpwd.newpassword.focus();
return false;
}
else if(document.chngpwd.confirmpassword.value=="")
{
alert("confirm new password");
document.chngpwd.confirmpassword.focus();
return false;
}
else if(document.chngpwd.newpassword.value!= document.chngpwd.confirmpassword.value)
{
alert("Passwords do not matched.");
document.chngpwd.confirmpassword.focus();
return false;
}
return true;
}
</script>


    </head>


    <body class="fixed-left">

        <!-- Begin page -->
        <div id="wrapper">

<!-- Top Bar Start -->
 <?php include('includes/topheader.php');?>
<!-- Top Bar End -->


<!-- ========== Left Sidebar Start ========== -->
           <?php include('includes/leftsidebar.php');?>
 <!-- Left Sidebar End -->

            <div class="content-page">
                <!-- Start content -->
                <div class="content">
                    <div class="container">


                        <div class="row">
							<div class="col-xs-12">
                                <ul class="breadcrumb wizard">
                                    <li class="completed"><a href="dashboard">Dashboard</a></li>
                                    <li class="completed"><a href="javascript:void(0);">Change Password </a></li>
                                </ul>
							</div>
						</div>
                        <!-- end row -->


                        <div class="row">
                            <div class="col-sm-12">
                                <div class="card-box">
                                    <h4 class="m-t-0 header-title"><b>Change Password</b></h4>
                                    <hr />
                        		


<div class="row">
<div class="col-sm-6 ">  
<!---Success Message--->  
<?php if($msg){ ?>
<div class="alert alert-success" role="alert">
<strong>Success</strong> <?php echo htmlentities($msg);?>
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
<div class="col-md-6 col-sm-12 formDiv ">
<form class="form-horizontal" name="chngpwd" method="post" onSubmit="return valid();">

<div class="form-group">
<div>   
    <input type="password" class="form-control" value="" name="password" placeholder="Current Password" required>
</div>
</div>
	                                     

<div class="form-group">
<div>
<input type="password" class="form-control" value="" name="newpassword" placeholder="New Password" required>
</div>
</div>


<div class="form-group">
<div>
<input type="password" class="form-control" value="" name="confirmpassword" placeholder="Confirm New Password" required>
</div>
</div>

 <div class="form-group">
<label class="col-md-4 control-label">&nbsp;</label>
<div class="col-md-8">
                                                  
<button type="submit" class="btn btn-info waves-effect waves-light btn-md" name="submit" style="font-weight: bold;"><i class="fas fa-save"></i>
                                                    Update
                                                </button>
                                                    </div>
                                                </div>

	                                        </form>
                        				</div>


                        			</div>


                        			




           
                       


                                </div>
                            </div>
                        </div>
                        <!-- end row -->


                    </div> <!-- container -->

                </div> <!-- content -->

<?php include('includes/footer.php');?>

            </div>
        </div>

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

        <!-- App js -->
        <script src="assets/js/jquery.core.js"></script>
        <script src="assets/js/jquery.app.js"></script>

    </body>
</html>
<?php } ?>