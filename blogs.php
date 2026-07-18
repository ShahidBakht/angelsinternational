<?php
  $current_page = "blogs";

   require_once('includes/connection.php');
                    if (isset($_GET['pageno'])) {
                        $pageno = $_GET['pageno'];
                    } else {
                        $pageno = 1;
                    }
                    $no_of_records_per_page = 15;
                    $offset = ($pageno-1) * $no_of_records_per_page;
            
                    $total_pages_sql = "SELECT COUNT(*) FROM tblposts Where is_Active=1";
    
                    $result = mysqli_query($con,$total_pages_sql);
                    $total_rows = mysqli_fetch_array($result)[0];
                    $total_pages = ceil($total_rows / $no_of_records_per_page);
    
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
                        <h2>Blogs</h2>
                        <ul>
                            <li>
                                <a href="index">Home</a>
                            </li>
                            <li>
                                <span>Blogs</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

       <!-- ==== blog section start ==== -->
<section class="blog-area pt-100 pb-70">
        <div class="container">
            <div class="section-title">
                <h2>Latest News & Blog</h2>
                <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Quos architecto nisi quisquam eos sed
                    voluptas excepturi assumenda perspiciatis</p>
            </div>
            <div class="row justify-content-center">
        <?php
         $query = mysqli_query($con, "SELECT * FROM tblposts WHERE is_Active=1 ORDER BY id DESC LIMIT $offset, $no_of_records_per_page");
         while ($row = mysqli_fetch_array($query)) {
             $date = $row['PostingDate'];
             $timestamp = strtotime($date);
             $month = date('F', $timestamp);
             $day = date('d', $timestamp);
         ?>
                <div class="col-sm-6 col-lg-4">
                    <div class="blog-item">
                        <div class="top">
                            <a href="blog-details?aid=<?php echo $row['id']; ?>">
                                <img src="badloon/postimages/<?php echo htmlentities($row['PostImage']); ?>" alt="Blog">
                            </a>
                        </div>
                        <div class="bottom">
                            <span class="tags">Awareness</span>
                            <h3>
                                <a href="blog-details?aid=<?php echo $row['id']; ?>"><?php echo htmlentities(substr($row['PostTitle'], 0, 60)); ?></a>
                            </h3>
                            <ul>
                                <li>
                                    <i class='bx bx-calendar'></i>
                                    <span><?php  echo $row['PostingDate'];  ?></span>
                                </li>
                                <li>
                                    <i class='bx bxs-user'></i>
                                    <span>By</span>
                                    <a href="#">Admin</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <?php   }  ?>
               
            </div>
        </div>
    </section>

               <div class="row text-center">
  <ul class="pagination justify-content-center mb-4">
    <li class="page-item"><a href="?pageno=1" class="page-link"><<</a></li>
    <li class="page-item <?php if($pageno <= 1){ echo 'disabled'; } ?>">
      <a href="<?php if($pageno <= 1){ echo '#'; } else { echo '?pageno='.($pageno - 1); } ?>" class="page-link">Previous</a>
    </li>
    <li class="page-item <?php if($pageno >= $total_pages){ echo 'disabled'; } ?>">
      <a href="<?php if($pageno >= $total_pages){ echo '#'; } else { echo '?pageno='.($pageno + 1); } ?>" class="page-link">Next</a>
    </li>
    <li class="page-item"><a href="?pageno=<?php echo $total_pages; ?>" class="page-link">>></a></li> 
  </ul>
</div>

         <!-- ==== / blog section end ==== -->




    <?php
include('includes/footer.php');
?>