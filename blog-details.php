<?php
  $current_page = "about";
?>
<!DOCTYPE html>
<html lang="zxx">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
<meta name="kewords" content="OPN, NGO, ngo, Charity, Need, need, Humanitarian, People, Afghanistan, non profit, Shpoul, Education, water, Nutirition" />
    <meta name="description" content="The Organization of People in Need (OPN) is a national, non-governmental, non-profit organization established in 2017 in Afghanistan with the purpose of assisting individuals and communities affected by poverty, conflict, natural disasters and social fragmentation.">

    <link rel="stylesheet" href="assets/css/bootstrap.min.css">

    <link rel="stylesheet" href="assets/css/meanmenu.css">
    <link rel="stylesheet" href="assets/css/blogs.css">


    <link rel="stylesheet" href="assets/css/boxicons.min.css">

    <link rel="stylesheet" href="assets/css/owl.carousel.min.css">
    <link rel="stylesheet" href="assets/css/owl.theme.default.min.css">

    <link rel="stylesheet" href="assets/css/animate.min.css">

    <link rel="stylesheet" href="assets/fonts/flaticon.css">

    <link rel="stylesheet" href="assets/css/odometer.min.css">

    <link rel="stylesheet" href="assets/css/modal-video.min.css">

    <link rel="stylesheet" href="assets/css/style.css">

    <link rel="stylesheet" href="assets/css/responsive.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="stylesheet" href="assets/css/theme-dark.css">
    <title> ANGELS International  | <?php echo $current_page;  ?></title>
    <link rel="icon" type="image/png" href="assets/images/favicon.png">
</head>

<body>

    <?php
  
    include('includes/navbar.php');
?>

    <div class="page-title-area title-bg-one">
        <div class="d-table">
            <div class="d-table-cell">
                <div class="container">
                    <div class="title-content">
                        <h2>Blog Details</h2>
                        <ul>
                            <li>
                                <a href="index">Home</a>
                            </li>
                            <li>
                                <span>Blog Details</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- ==== blog details section start ==== -->
         <section class="blog-main cm-details pt-120 pb-120 mt-5">
            <div class="container">
               <div class="row gutter-60">
                  <?php
					include_once('includes/connection.php');
					$postid=$_GET['aid'];
					$bloginfo=mysqli_query($con,"select * from tblposts where Is_Active = 1 and id='$postid'");
					while ($row=mysqli_fetch_array($bloginfo)) 
					{

				?>
                  <div class="col-12 col-xl-8">
                     <div class="cm-details__content">
                        <div class="cm-details__poster" data-aos="fade-up" data-aos-duration="1000"
                           data-aos-delay="100">
                           <img src="badloon/postimages/<?php echo htmlentities($row['PostImage']); ?>" alt="Image">
                        </div>
                        <div class="cm-details-meta mt-3 mb-5">
                           <p><i class="fa-solid fa-calendar-days"></i><?php echo htmlentities($row['PostingDate']); ?></p>
                        </div>
                        <div class="cm-group mt-60">
                           <h3 class="title-animation"><?php echo htmlentities($row['PostTitle']); ?></h3>
                            <?php
                                     $textFromMySQL = $row['PostDetails'];
                                    $textWithoutNewlines = str_replace('\r\n','', $textFromMySQL);
                                    ?>
                           <p>
                              <?php 
                                      echo $textWithoutNewlines;
                                       ?>
                                  </p>
                           </p>
                        </div>
                     </div>
                  </div>
<?php   } ?>


                  <div class="col-12 col-xl-4">
                     <div class="blog-main__sidebar">
                        <div class="cm-details__sidebar">
                           <div class="cm-sidebar-widget" data-aos="fade-up" data-aos-duration="1000"
                              data-aos-delay="100">
                              <div class="intro">
                                 <h5>Recent Posts</h5>
                              </div>
                              <?php
                                $latestPost = "SELECT * FROM tblposts WHERE Is_Active = 1 ORDER BY id DESC LIMIT 4";
                                $run_Latest_Post = mysqli_query($con, $latestPost);
                                while($r=mysqli_fetch_array($run_Latest_Post))
                                {
                                ?>
                              <div class="cm-sidebar-post">
                                 <div class="single-item">
                                    <div class="thumb">
                                       <a href="blog-details">
                                       <img src="badloon/postimages/<?php echo htmlentities($r['PostImage']); ?>" alt="Image">
                                       </a>
                                    </div>
                                    <div class="content">
                                       <p><i class="fa-solid fa-calendar-days"></i> <span><?php echo htmlentities($r['PostingDate']); ?></span>
                                       </p>
                                       <p><a href="blog-details?aid=<?php echo $row['id']; ?>">
                                          <?php echo htmlentities(substr($r['PostTitle'], 0, 20)); ?>
                                       </a>

                                       </p>
                                    </div>
                                 </div>

                                <?php  }  ?>
                                
                              </div>
                           </div>
                          
                           
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </section>
         <!-- ==== / blog details section end ==== -->
      

    <?php
include('includes/footer.php');
?>