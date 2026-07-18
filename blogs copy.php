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
      <section class="blog-area pt-120 pb-120 mt-5">
   <div class="container">
      <div class="row justify-content-center">
        
      </div>

      <div class="row gutter-40">
         <?php
         $query = mysqli_query($con, "SELECT * FROM tblposts WHERE is_Active=1 ORDER BY id DESC LIMIT $offset, $no_of_records_per_page");
         while ($row = mysqli_fetch_array($query)) {
             $date = $row['PostingDate'];
             $timestamp = strtotime($date);
             $month = date('F', $timestamp);
             $day = date('d', $timestamp);
         ?>
         
         <div class="col-12 col-md-6 col-xl-4 pt-5">
            <div class="blog__single">
               <div class="blog__single-thumb">
                  <a href="blog-details?aid=<?php echo $row['id']; ?>">
                     <img src="badloon/postimages/<?php echo htmlentities($row['PostImage']); ?>" alt="">
                  </a>
               </div>
               <div class="blog__single-content">
                  <div class="time">
                     <span><?php echo $month; ?></span>
                     <span><?php echo $day; ?></span>
                  </div>
                  <div class="blog__single-title">
                     <h5>
                        <a href="blog-details?aid=<?php echo $row['id']; ?>">
                           <?php echo htmlentities(substr($row['PostTitle'], 3, 60)); ?>
                        </a>
                     </h5>
                  </div>
                  <div class="blog__single-cta">
                     <a href="blog-details?aid=<?php echo $row['id']; ?>" class="read-more-btn">
                        Read More <i class="fa-solid fa-arrow-right-long"></i>
                     </a>
                  </div>
               </div>
            </div>
         </div>

         <?php } ?>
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