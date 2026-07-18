<?php
session_start();
include ('includes/config.php');
error_reporting(0);
if (strlen($_SESSION['login']) == 0) {
    header('location:index');
} else {
    if (isset($_POST['submit'])) {
        //Current Password hashing 
        $password = $_POST['password'];
        $options = ['cost' => 12];
        $hashedpass = password_hash($password, PASSWORD_BCRYPT, $options);
        $adminid = $_SESSION['login'];
        // new password hashing 
        $newpassword = $_POST['newpassword'];
        $newhashedpass = password_hash($newpassword, PASSWORD_BCRYPT, $options);
        date_default_timezone_set('Asia/Kolkata');// change according timezone
        $currentTime = date('d-m-Y h:i:s A', time());
        $sql = mysqli_query($con, "SELECT AdminPassword FROM tbladmin where AdminUserName='$adminid' || AdminEmailId='$adminid'");
        $num = mysqli_fetch_array($sql);
        if ($num > 0) {
            $dbpassword = $num['AdminPassword'];

            if (password_verify($password, $dbpassword)) {

                $sql = mysqli_query($con, "update tbladmin set AdminPassword='$newhashedpass', updationDate='$currentTime' where AdminUserName='$adminid'");

                $msg = "Password Changed Successfully.";
            }

        } else {
            $error = "Old Password is inconrrect.";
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
        <meta name="keywords"
            content="Danish Sherzad Logistics Company is a growing logistics firm based in Afghanistan, founded by [Farid Danish] in [2020]. Since its establishment, our activities have spanned across all 34 provinces of Afghanistan">
        <link rel="icon" href="assets/images/favicon.png">
        <title>DSH.Logistic | Change Password</title>

        <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.0/css/all.css"
            integrity="sha384-lZN37f5QGtY3VHgisS14W3ExzMWZxybE1SJSEsQp9S+oqd12jhcu+A56Ebc1zFSJ" crossorigin="anonymous">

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
        <script type="text/javascript">
            function valid() {
                if (document.chngpwd.password.value == "") {
                    alert("Old Password not enterd");
                    document.chngpwd.password.focus();
                    return false;
                }
                else if (document.chngpwd.newpassword.value == "") {
                    alert("Enter your new password");
                    document.chngpwd.newpassword.focus();
                    return false;
                }
                else if (document.chngpwd.confirmpassword.value == "") {
                    alert("Re enter your new password");
                    document.chngpwd.confirmpassword.focus();
                    return false;
                }
                else if (document.chngpwd.newpassword.value != document.chngpwd.confirmpassword.value) {
                    alert("Passwords not matched");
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
            <?php include ('includes/topheader.php'); ?>
            <!-- Top Bar End -->


            <!-- ========== Left Sidebar Start ========== -->
            <?php include ('includes/leftsidebar.php'); ?>
            <!-- Left Sidebar End -->

            <div class="content-page">
                <!-- Start content -->
                <div class="content">
                    <div class="container">





                        <div class="row">
                            <div class="col-sm-12 text-right float-right">
                                <div class="card-box">
                                    <h4 class="m-t-0 header-title"><b>Change Password</b></h4>
                                    <hr />



                                    <div class="row">
                                        <div class="col-sm-6 text-right" style="float: right;">
                                            <!---Success Message--->
                                        <?php if ($msg) { ?>
                                        <div class="alert alert-success" role="alert">
                                            <strong>Successfull!</strong>
                                            <?php echo htmlentities($msg); ?>
                                        </div>
                                        <?php } ?>

                                        <!---Error Message--->
                                        <?php if ($error) { ?>
                                        <div class="alert alert-danger" role="alert">
                                            <strong>Error!</strong>
                                            <?php echo htmlentities($error); ?>
                                        </div>
                                        <?php } ?>


                                    </div>
                                </div>



                                <div class="row">
                                    <div class="col-md-6 col-sm-12 formDiv text-right" style="float: right;">
                                        <form class="form-horizontal" name="chngpwd" method="post"
                                            onSubmit="return valid();">

                                            <div class="form-group">
                                                <div>
                                                    <input type="text" class="form-control" value="" onchange="valid()"
                                                        name="password" placeholder="Current Password" required>
                                                </div>
                                            </div>


                                            <div class="form-group">
                                                <div>
                                                    <input type="text" class="form-control" value="" onchange="valid()"
                                                        name="newpassword" placeholder="New Password" required>
                                                </div>
                                            </div>


                                            <div class="form-group">
                                                <div>
                                                    <input type="text" class="form-control" value="" onchange="valid()"
                                                        name="confirmpassword" placeholder="Confirm New Password"
                                                        required>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-md-4 control-label">&nbsp;</label>
                                                <div class="col-md-8">

                                                    <button type="submit"
                                                        class="btn btn-info waves-effect waves-light btn-md"
                                                        name="submit" style="font-weight: bold;"><i
                                                            class="fas fa-save"></i>Save Changes</button>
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