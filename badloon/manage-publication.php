

<?php 
session_start();
include('includes/config.php');
error_reporting(0);
if(strlen($_SESSION['login'])==0)
  { 
header('location:index');
}
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta charset="UTF-8">
    <meta name="description" content="HHRD hhrdafghanistan hhrd.org">
    <meta name="keywords" content="  Helping Hand for Relief and Development (HHRD) is a global humanitarian relief and development organization responding to human sufferings in emergency and disaster situations anywhere ">
        <meta name="author" content="PixelHub IT Solutions">
 <link rel="icon" href="assets/images/favicon.png">
        <title> ANGELS International | Manage Publications </title>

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
        <link rel='stylesheet' id='droidarabicnaskh-css'  href='https://fonts.googleapis.com/earlyaccess/droidarabicnaskh' type='text/css' media='all' />
        <link rel='stylesheet' id='Droid+Sans-css'  href='https://fonts.googleapis.com/css?family=Droid+Sans%3Aregular%2C700' type='text/css' media='all' />
        <script src="assets/js/modernizr.min.js"></script>
        <!-- DATA Table -->
        <link type="text/css" rel="stylesheet" href="https://cdn.datatables.net/1.10.18/css/dataTables.bootstrap4.min.css">    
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


            <!-- ============================================================== -->
            <!-- Start right Content here -->
            <!-- ============================================================== -->
            <div class="content-page">
                <!-- Start content -->
                <div class="content">
                    <div class="container">
                        <div class="row">
							<div class="col-xs-12">
                                <ul class="breadcrumb wizard">
                                    <li class="completed"><a href="dashboard">Dashboard</a></li>
                                    <li class="completed"><a href="javascript:void(0);">Publications Management</a></li>
                                </ul>
							</div>
						</div>
                        <!-- end row -->

<div class="row">
    <div class="col-sm-12">
        <div class="card-box">
            <div id="no-more-tables">
                <table class="table table-bordered table-striped table-condensed cf dataTable" id="posts-table">
                    <thead class="text-right">
                        <tr>
                            <th>#</th> 
                            <th>Publications Title</th> 
                            <th>Publications type</th> 
                            <th>Description</th>   
                            <th>File Link</th>   
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php 
        include('includes/config.php');
        $cnt = 1;
        $query=mysqli_query($con,"select * from publications where status = 1 order by id desc");
        $rowcount=mysqli_num_rows($query);
        if($rowcount==0)
        {
        ?>
<tr>

<td colspan="6" align="center"><h3 style="color:red">Publications not Found</h3></td>
<tr>
<?php 
} else {
while($row=mysqli_fetch_array($query))
{
?>
 <tr>
    <td data-title="شمېره"><?php echo $cnt; ?></td>
    <td data-title="عنوان"><?php echo htmlentities($row['title'])?></td>
    <td data-title="عنوان"><?php echo htmlentities($row['publication_type'])?></td>
    <td data-title="توضیح"><?php echo htmlentities($row['description'])?></td>
    <td data-title="لېنک"><?php echo htmlentities($row['url'])?></td>
    <td data-title="Action"><a href="edit-rfq?id=<?php  echo $row['id']  ?>"><i class="fa fa-pencil" style="color: #29b6f6;"></i></a> 
    &nbsp;<a href="delete-publications?id=<?php echo htmlentities($row['id']);?>" onclick="return confirm('Do you confirm to delete Rfq?')"> <i class="fa fa-trash-o" style="color: #f05050"></i></a> 
    </td>
</tr>
<?php $cnt++; } }?>
                                               
                            </tbody>
                            <h4 class="text-center text-danger"> Publications Count: <?php echo $rowcount; ?></h4>
                        </table>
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
                    sLengthMenu: "Publications count _MENU_",
                    zeroRecords: "Publications not Found",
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