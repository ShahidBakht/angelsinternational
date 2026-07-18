<?php 
session_start();
include('includes/config.php');
error_reporting(0);
if(strlen($_SESSION['login'])==0)
  { 
header('location:index');
}
else{
    $vid=$_GET['vid'];

if(isset($_POST['update']))
{
$vdescription=$_POST['vdescription'];
$videoLink=$_POST['videoLink'];
$query=mysqli_query($con,"update videos set vdescription='$vdescription',vlink='$videoLink' where id='$vid'");
if($query)
{
$msg="تغیرات په بریالیتوب سره ثبت شول.";
header('location:manage-videos');
}
else{
$error="تغیرات ثبت نشول.";    
} 

}
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta charset="UTF-8">
        <meta name="description" content="Social Justice and Development Organization (SJDO) is Independent non-allied, non-political, non-profitable, non-governmental civil society organization established on March 3, 2009 in Afghanistan and registered with the Ministry of Justice license No. 1425." />
        <meta name="keywords" content="SJCDO,sjcdo, SJCDO afghanistan,sjcdo.org,Social Justice & Capacity Development Organization, Development,Justice, justice, capacity, Social Justice & Capacity Development Organization organization afghanistan">
        <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
<meta name="kewords" content="OPN, NGO, ngo, Charity, Need, need, Humanitarian, People, Afghanistan, non profit, Shpoul, Education, water, Nutirition" />
    <meta name="description" content="The Organization of People in Need (OPN) is a national, non-governmental, non-profit organization established in 2017 in Afghanistan with the purpose of assisting individuals and communities affected by poverty, conflict, natural disasters and social fragmentation.">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <link rel="icon" href="../img/admin.jpg">
        <!-- App favicon -->
         <title> ANGELS International | Edit Video </title>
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
                                    <h4 class="page-title">ویډیو اصلاح کول</h4>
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
$query=mysqli_query($con,"select * from videos where status=1 and videos.id='$vid'");
while($row=mysqli_fetch_array($query))
{
?>
                        <div class="row">
                            <div class="col-md-10 col-md-offset-1">
                                <div class="p-6">
                                    <div class="">
                                        <form name="edit-video" method="post">
                                            <div class="row">
                                                <div class="col-sm-12 m-b-20">
                                                    <label for="vdescription">Short Description</label>
                                                    <textarea class="form-control" id="vdescription" name="vdescription" placeholder="Short Description " required><?php echo htmlentities($row['vdescription']);?></textarea>
                                                </div>
                                            </div>

                                            <div class="form-group m-b-20">
                                                <label for="videoLink">Video Link</label>
                                                <input type="text" class="form-control" id="videoLink" name="videoLink" value="<?php echo htmlentities($row['vlink']);?>" required>
                                            </div>

                                         
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <div class="card-box">
                                                        <h4 class="m-b-30 m-t-0 header-title"><b>Image</b></h4>
                                                        <img src="video-images/<?php echo htmlentities($row['vimage']);?>" width="300"/>
                                                        <br />
                                                        <a href="change-video-image?vid=<?php echo htmlentities($row['id']);?>">Upload new Image</a>
                                                    </div>
                                                </div>
                                            </div>

<?php } ?>

<button type="submit" name="update" class="btn btn-success waves-effect waves-light" style="font-weight: bold;"><i class="fas fa-save"></i> Save Changes</button>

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

    </body>
</html>
<?php } ?>