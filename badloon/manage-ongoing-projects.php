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
$projectid=intval($_GET['pid']);
$query=mysqli_query($con,"update projects set isActive=0 where id='$projectid'");
if($query)
{
$msg="Deleted.";
}
else{
$error="Not Deleted.";    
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
         <title> ANGELS International | Manage OG Projects </title>
        <link rel="icon" href="assets/images/favicon.png">

        <!--Morris Chart CSS -->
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

        <!-- HTML5 Shiv and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.3.0/respond.min.js"></script>
        <![endif]-->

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
                                    <h4 class="page-title">Ongoing Projects Management</h4>
                                    <div class="clearfix"></div>
                                </div>
							</div>
						</div>
                        <!-- end row -->




                        <div class="row">
                            <div class="col-sm-12">
                                <div class="card-box">
                                <div class="table-responsive">
                                <div id="no-more-tables">
                                <table class="table table-bordered table-striped table-condensed cf dataTable" id="posts-table">
                                <thead class="text-right">
                                <tr>
                                <th>No</th>
                                <th>Project Title</th>
                                <th>Sector</th>  
                                <th>Location</th>   
                                <th>Budget</th>
                                <th>Funded By</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Project Activity</th>
                                <th>Action</th>
                                </tr>
                                </thead>
                                <tbody>

<?php
$query=mysqli_query($con,"select * from projects where status = 'ongoing' && isActive = 1");
$cnt=1;
while($row=mysqli_fetch_array($query))
{
?>
 <tr>
 <td><?php echo $cnt; ?></td>
    <td><?php echo htmlentities($row['project_title'])?></td>
    <td><?php echo htmlentities($row['sector'])?></td>
    <td><?php echo htmlentities($row['location'])?></td>
    <td><?php echo htmlentities($row['budget'])?></td>
    <td><?php echo htmlentities($row['funded_by'])?></td>
    <td><?php echo htmlentities($row['startDate'])?></td>
    <td><?php echo htmlentities($row['endDate'])?></td>
    <td><?php echo htmlentities($row['project_activity'])?></td>
    <td>
    <a href="edit-ongoing-projects?pid=<?php echo htmlentities($row['id']);?>"><i class="fa fa-pencil"  title="Make this Compeleted" style="color: #29b6f6; padding:5px;"></i></a> 
    <a href="change-project-status?pid=<?php echo htmlentities($row['id']);?>"><i class="fa fa-plus"  title="Make this Compeleted" style="color: #29b6f6; padding:5px;"></i></a> 
    &nbsp;<a href="manage-ongoing-projects?pid=<?php echo htmlentities($row['id']);?>&&action=del" onclick="return confirm('Do you want to delete this Project?')"> <i class="fa fa-trash-o" style="color: #f05050"></i></a>     
</td>
</tr>
<?php $cnt++; }?>
                                               
                                            </tbody>
                                        </table>
                                        </div>
                                    </div>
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
                    search: "search",
                    searchPlaceholder: "search",
                    sLengthMenu: "Ongoing-Projects count _MENU_",
                    zeroRecords: "Project not Found",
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
<?php } ?>