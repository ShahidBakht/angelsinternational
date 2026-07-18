<?php
 session_start();
//Database Configuration File
include('includes/config.php');
//error_reporting(0);
?>
<!DOCTYPE html>
<html>
    <head>
    <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <meta name="description" content="Danish Sherzad Logistics " />
        <meta name="keywords" content="Danish Sherzad Logistics Company is a growing logistics firm based in Afghanistan, founded by [Farid Danish] in [2020]. Since its establishment, our activities have spanned across all 34 provinces of Afghanistan">
       <title> ANGELS International | Forgot Password </title>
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

        <script src="assets/js/modernizr.min.js"></script>
        <style>
            body{
                font-family: 'droid arabic kufi';
                margin: 0;
                padding-bottom: 60px;
                overflow-x: hidden;
                color: #797979;
                direction: rtl;
                background-image: url('assets/images/img6.jpeg');
                background-size: cover;
                background-repeat: no-repeat;
            }
            @media screen and (max-width: 992px){
                body{
                    background-image: url('assets/images/img3.jpeg');
                    background-size: cover;
                    background-repeat: no-repeat;
                }   
            }
        </style>
    </head>


    <body class="bg-transparent">

        <!-- HOME -->
        <section>
            <div class="container-alt">
                <div class="row">
                    <div class="col-sm-12">

                        <div class="wrapper-page">

                            <div class="m-t-40 account-pages">
                           <?php if(isset($_POST['login']))
                            {
                                // Getting username/ email and password
                                $uname=strip_tags(mysqli_real_escape_string($con,$_POST['username']));
                                $password=strip_tags(mysqli_real_escape_string($con,$_POST['password']));
                                $encryptedPassword = sha1($password);
                                // Fetch data from database on the basis of username/email and password
                                $sql =mysqli_query($con,"SELECT AdminUserName,AdminEmailId,AdminPassword FROM tbladmin WHERE (AdminUserName='$uname' || AdminEmailId='$uname') and AdminPassword='$encryptedPassword'");
                                $num=mysqli_fetch_array($sql);
                                if($num>0)
                                {
                                    $_SESSION['login']=$_POST['username'];
                                    header("location:dashboard");
                                }else{
                                    echo '<div class="alert alert-danger text-right" role="alert">
                                    <strong>چاره ناکامه وه!</strong> داخل شوي معلومات غلط دي.</div>'; 
                                }    
                            }
                            ?>
                                <div class="text-center account-logo-box">
                                    <h2 class="text-uppercase">
                                        <a href="index" class="text-success">
                                            <span class="text-white">پاسورډ مو هېر شوی دی؟</span>
                                        </a>
                                    </h2>
                                    <!--<h4 class="text-uppercase font-bold m-b-0">Sign In</h4>-->
                                </div>
                                <div class="account-content">
                                    <form class="form-horizontal" method="post">

                                        <div class="form-group ">
                                            <div class="col-xs-12 text-right">
                                                <span><i class="fa fa-user fa-2x text-white"></i></span><input class="form-control" type="text" required="" name="username" placeholder="د کاروونکي نوم دلته ولیکئ" autocomplete="off">
                                            </div>
                                        </div>

                                       
                                        <div class="form-group text-center m-t-10">
                                                <button class="btn btn-danger w-75" style="font-weight: bold;" type="submit" name="login"><i class="fas fa-sign-in-alt"></i> سېستم ته داخل شئ</button>

                                    

                                    </form>

                                    <div class="clearfix"></div>

                                </div>
                            </div>
                            <!-- end card-box-->


                    

                        </div>
                        <!-- end wrapper -->

                    </div>
                </div>
            </div>
          </section>
          <!-- END HOME -->

        <script>
            var resizefunc = [];
        </script>

        <!-- jQuery  -->
        <script src="assets/js/jquery.min.js"></script>
        <script src="bootstrap/js/bootstrap.min.js"></script>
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