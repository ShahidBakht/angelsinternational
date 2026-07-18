<?php 
session_start();
include('includes/config.php');
error_reporting(0);
if(strlen($_SESSION['login'])==0)
  { 
header('location:index');
}
else{

if($_GET['action']='del')
{
$vid=$_GET['vid'];
$query=mysqli_query($con,"UPDATE videos SET status=0 WHERE id='$vid'");
if($query)
{
$msg="Successfull";
}
else{
$error=" Error ";    
} 
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Social Justice and Development Organization (SJDO) is Independent non-allied, non-political, non-profitable, non-governmental civil society organization established on March 3, 2009 in Afghanistan and registered with the Ministry of Justice license No. 1425." />
    <meta name="keywords" content="SJCDO,sjcdo, SJCDO afghanistan,sjcdo.org,Social Justice & Capacity Development Organization, Development,Justice, justice, capacity, Social Justice & Capacity Development Organization organization afghanistan">
 <link rel="icon" href="assets/images/favicon.png">
        <title> ANGELS International | Manage Videos </title>

		<link rel="stylesheet" href="../plugins/morris/morris.css">

        <!-- jvectormap -->
        <link href="../plugins/jvectormap/jquery-jvectormap-2.0.2.css" rel="stylesheet" />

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
                                    <h4 class="page-title">Video Management </h4>
                                    <div class="clearfix"></div>
                                </div>
							</div>
						</div>
                        <!-- end row -->



                        <div class="row">
                            <div class="col-sm-12">
                            <div class="m-b-30">

                            <a href="addvideo">
                                    <button id="addToTable" class="btn btn-success waves-effect waves-light" style="font-weight: bold;"><i class="mdi mdi-plus-circle-outline" ></i>Upload New Video</button>
                                </a>
                            </div>
    
                            <div class="card-box">
                         
                            <div id="no-more-tables">
                                <table class="table table-bordered table-striped table-condensed cf dataTable" id="posts-table">
                                    <thead style="text-align: center !important">
                                    <tr>
                                    <th>Short Description</th>
                                    <th>Link</th>            
                                    <th>Image</th>
                                    <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>

                                    <?php
                                    $query=mysqli_query($con,"select * from videos where status=1");
                                    $rowcount=mysqli_num_rows($query);
                                    if($rowcount==0)
                                    {
                                    ?>
                                    <tr>

                                    <td colspan="4" align="center"><h3 style="color:red">Not Video Found</h3></td>
                                    <tr>
                                    <?php 
                                    } else {
                                    while($row=mysqli_fetch_array($query))
                                    {
                                    ?>
                                    <tr>
                                        <td><?php echo htmlentities($row['vdescription'])?></td>
                                        <td><?php echo htmlentities($row['vlink'])?></td>
                                        <td><img width="60" src="video-images/<?php echo $row['vimage'];?>" alt=""></td>

                                        <td><a href="edit-video?vid=<?php echo htmlentities($row['id']);?>"><i class="fa fa-pencil" style="color: #29b6f6;"></i></a> 
                                        &nbsp;<a href="manage-videos?vid=<?php echo htmlentities($row['id']);?>&&action=del" onclick="return confirm('Do you want?')"> <i class="fa fa-trash-o" style="color: #f05050"></i></a> </td>
                                    </tr>
                                    <?php } }?>
                                                                                
                                            </tbody>
                                        </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>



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
        <!-- DATATABLE -->
        <script type="text/JavaScript" src="https://cdn.datatables.net/1.10.18/js/jquery.dataTables.min.js"></script>
        <script type="text/JavaScript" src="https://cdn.datatables.net/1.10.18/js/dataTables.bootstrap4.min.js"></script>
        <script>
            $(document).ready(function() {
                $("#posts-table").dataTable();
            });
            $('#posts-table').dataTable( {
                "bInfo": false,
                language: {
                    search: "Search",
                    searchPlaceholder: "Search",
                    sLengthMenu: "Members Count _MENU_",
                    zeroRecords: "Not Found",
                    "paginate": {
                    "previous": "<<",
                    "next": ">>"
                    }
                }, 
            order: [4, 'desc']
            });
        </script>
        <!-- CounterUp  -->
        <script src="../plugins/waypoints/jquery.waypoints.min.js"></script>
        <script src="../plugins/counterup/jquery.counterup.min.js"></script>

        <!--Morris Chart-->
		<script src="../plugins/morris/morris.min.js"></script>
		<script src="../plugins/raphael/raphael-min.js"></script>

        <!-- Load page level scripts-->
        <script src="../plugins/jvectormap/jquery-jvectormap-2.0.2.min.js"></script>
        <script src="../plugins/jvectormap/jquery-jvectormap-world-mill-en.js"></script>
        <script src="../plugins/jvectormap/gdp-data.js"></script>
        <script src="../plugins/jvectormap/jquery-jvectormap-us-aea-en.js"></script>


        <!-- Dashboard Init js -->
		<script src="assets/pages/jquery.blog-dashboard.js"></script>

        <!-- App js -->
        <script src="assets/js/jquery.core.js"></script>
        <script src="assets/js/jquery.app.js"></script>

    </body>
</html>
<?php   } ?>