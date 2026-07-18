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
<html lang="en">
    <head>
    <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <meta name="description" content="Danish Sherzad Logistics " />
        <meta name="keywords" content="Danish Sherzad Logistics Company is a growing logistics firm based in Afghanistan, founded by [Farid Danish] in [2020]. Since its establishment, our activities have spanned across all 34 provinces of Afghanistan">
           <title> ANGELS International | Dashboard </title>
        <link rel="icon" href="assets/images/favicon.png">

		<link rel="stylesheet" href="../plugins/morris/morris.css">

        <!-- App css -->
        <link href="assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
        <link href="assets/css/core.css" rel="stylesheet" type="text/css" />
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css" rel="stylesheet" type="text/css" />
        <link href="assets/css/components.css" rel="stylesheet" type="text/css" />
        <link href="assets/css/icons.css" rel="stylesheet" type="text/css" />
        <link href="assets/css/pages.css" rel="stylesheet" type="text/css" />
        <link href="assets/css/menu.css" rel="stylesheet" type="text/css" />
        <link href="assets/css/responsive.css" rel="stylesheet" type="text/css" />
		<link rel="stylesheet" href="../plugins/switchery/switchery.min.css">
        <script src="assets/js/modernizr.min.js"></script>

    </head>
    <body>

        <!-- Begin page -->
        <div id="wrapper">

            <!-- Top Bar Start -->
            <div class="topbar">

                <!-- LOGO -->
               
                <!-- Button mobile view to collapse sidebar menu -->
            <?php include('includes/topheader.php');?>
            </div>
            <!-- Top Bar End -->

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
                        <div class="row" style="margin:20px;"> 
                            <a href="manage-posts">    
                            <div class="col-md-3 col-sm-3 mb fadeInUp" data-wow-dealy="0.3s">
                                    <!-- REVENUE PANEL -->
                                    <div class="grey-panel pn">
                                        <div class="grey-header">
                                            <h5>Active Blog Posts</h5>
                                        </div>
                                        <div class="row">
                                            <div class="text-center">
                                                <img src="assets/images/articles.jpg" width="60px" alt="">
                                                <?php $query=mysqli_query($con,"select * from tblposts where Is_Active=1");
                                                    $countposts=mysqli_num_rows($query);
                                                    ?>
                                                <h2 class="text-dark"><?php echo htmlentities($countposts);?></h2>
                                            </div>
                                        </div>
                                    </div>
                                </div>  
                            </a>
                            <a href="manage-team"> 
                                <div class="col-md-3 col-sm-3 mb fadeInUp" data-wow-dealy="0.4s">
                                    <div class="grey-panel pn">
                                        <div class="grey-header">
                                            <h5>Team</h5>
                                        </div>
                                        <div class="row">
                                            <div class="text-center">
                                                <img src="assets/images/articles.jpg" width="60px" alt="">
                                                <?php $query=mysqli_query($con,"select * from team where status=1");
                                                $countposts=mysqli_num_rows($query);
                                                ?>
                                                <h2 class="text-dark"><?php echo htmlentities($countposts);?> <small></small></h2>
                                            </div>
                                        </div>
                                    </div>
                                    <!--  /darkblue panel -->
                                </div>              
                            </a> 
                          
                     
                            <a href="contact-data">    
                            <div class="col-md-3 col-sm-3 mb-4 fadeInUp" data-wow-dealy="0.8s">
                                    <!-- REVENUE PANEL -->
                                    <div class="grey-panel pn">
                                        <div class="grey-header">
                                            <h5>Ongoing Projects</h5>
                                        </div>
                                        <div class="row">
                                            <div class="text-center">
                                                <img src="assets/images/articles.jpg" width="60px" alt="">
                                                <?php $query=mysqli_query($con,"select * from projects where status='ongoing' && isActive=1 ");
                                                    $countposts=mysqli_num_rows($query);
                                                    ?>
                                                <h2 class="text-dark"><?php echo htmlentities($countposts);?></h2>
                                            </div>
                                        </div>
                                    </div>
                                </div>  
                            </a>


                            
                            <a href="contact-data">    
                            <div class="col-md-3 col-sm-3 mb-4 fadeInUp" data-wow-dealy="0.8s">
                                    <!-- REVENUE PANEL -->
                                    <div class="grey-panel pn">
                                        <div class="grey-header">
                                            <h5>Completed Projects</h5>
                                        </div>
                                        <div class="row">
                                            <div class="text-center">
                                                <img src="assets/images/articles.jpg" width="60px" alt="">
                                                <?php $query=mysqli_query($con,"select * from projects where status='completed' && isActive=0");
                                                    $countposts=mysqli_num_rows($query);
                                                    ?>
                                                <h2 class="text-dark"><?php echo htmlentities($countposts);?></h2>
                                            </div>
                                        </div>
                                    </div>
                                </div>  
                            </a>


                            
                            <a href="publications">    
                            <div class="col-md-3 col-sm-3 mb-4 fadeInUp" data-wow-dealy="0.8s">
                                    <!-- REVENUE PANEL -->
                                    <div class="grey-panel pn" style="margin-top:20px;">
                                        <div class="grey-header">
                                            <h5>Publications</h5>
                                        </div>
                                        <div class="row">
                                            <div class="text-center">
                                                <img src="assets/images/articles.jpg" width="60px" alt="">
                                                <?php $query=mysqli_query($con,"select * from publications where status = 1");
                                                    $countposts=mysqli_num_rows($query);
                                                    ?>
                                                <h2 class="text-dark"><?php echo htmlentities($countposts);?></h2>
                                            </div>
                                        </div>
                                    </div>
                                </div>  
                            </a>


                            
                            <a href="vacancies">    
                            <div class="col-md-3 col-sm-3 mb-4 fadeInUp" data-wow-dealy="0.8s">
                                    <!-- REVENUE PANEL -->
                                    <div class="grey-panel pn" style="margin-top:20px;" >
                                        <div class="grey-header">
                                            <h5>Active vacancies</h5>
                                        </div>
                                        <div class="row">
                                            <div class="text-center">
                                                <img src="assets/images/articles.jpg" width="60px" alt="">
                                                <?php $query=mysqli_query($con,"SELECT * FROM vacancies WHERE status='1' AND closing_date >= CURDATE()");
                                                    $countposts=mysqli_num_rows($query);
                                                    ?>
                                                <h2 class="text-dark"><?php echo htmlentities($countposts);?></h2>
                                            </div>
                                        </div>
                                    </div>
                                </div>  
                            </a>


                            
                            <a href="manage-images" >    
                            <div class="col-md-3 col-sm-3 mb-4 mt-2 fadeInUp" data-wow-dealy="0.8s">
                                    <!-- REVENUE PANEL -->
                                    <div class="grey-panel pn" style="margin-top:20px;">
                                        <div class="grey-header">
                                            <h5>Manage Images</h5>
                                        </div>
                                        <div class="row">
                                            <div class="text-center">
                                                <img src="assets/images/articles.jpg" width="60px" alt="">
                                                <?php $query=mysqli_query($con,"select * from images where status = 1");
                                                    $countposts=mysqli_num_rows($query);
                                                    ?>
                                                <h2 class="text-dark"><?php echo htmlentities($countposts);?></h2>
                                            </div>
                                        </div>
                                    </div>
                                </div>  
                            </a>

                        <a href="contact-data">    
                            <div class="col-md-3 col-sm-3 mb-4 fadeInUp" data-wow-dealy="0.8s">
                                    <!-- REVENUE PANEL -->
                                    <div class="grey-panel pn" style="margin-top:20px;" >
                                        <div class="grey-header">
                                            <h5>Contact Data</h5>
                                        </div>
                                        <div class="row">
                                            <div class="text-center">
                                                <img src="assets/images/articles.jpg" width="60px" alt="">
                                                <?php $query=mysqli_query($con,"select * from contact");
                                                    $countposts=mysqli_num_rows($query);
                                                    ?>
                                                <h2 class="text-dark"><?php echo htmlentities($countposts);?></h2>
                                            </div>
                                        </div>
                                    </div>
                                </div>  
                            </a>

                    </div> <!-- container -->

                </div> <!-- content -->
<?php include('includes/footer.php');?>

            </div>


            </div>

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

        <!-- Counter js  -->
        <script src="../plugins/waypoints/jquery.waypoints.min.js"></script>
        <script src="../plugins/counterup/jquery.counterup.min.js"></script>

        <!--Morris Chart-->
		<script src="../plugins/morris/morris.min.js"></script>
		<script src="../plugins/raphael/raphael-min.js"></script>

        <!-- Dashboard init -->
        <script src="assets/pages/jquery.dashboard.js"></script>

        <!-- App js -->
        <script src="assets/js/jquery.core.js"></script>
        <script src="assets/js/jquery.app.js"></script>

    </body>
</html>
<?php } ?>