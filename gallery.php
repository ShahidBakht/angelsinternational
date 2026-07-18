<?php
  $current_page = "gallery";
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

    <link rel="stylesheet" href="assets/css/boxicons.min.css">

    <link rel="stylesheet" href="assets/css/owl.carousel.min.css">
    <link rel="stylesheet" href="assets/css/owl.theme.default.min.css">

    <link rel="stylesheet" href="assets/css/animate.min.css">

    <link rel="stylesheet" href="assets/fonts/flaticon.css">

    <link rel="stylesheet" href="assets/css/odometer.min.css">

    <link rel="stylesheet" href="assets/css/modal-video.min.css">

    <link rel="stylesheet" href="assets/css/style.css">
        <link rel="stylesheet" href="assets/css/gallery.css">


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
                        <h2>Gallery</h2>
                        <ul>
                            <li>
                                <a href="index">Home</a>
                            </li>
                            <li>
                                <span>Gallery</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <?php
    require_once('includes/connection.php');
                    if (isset($_GET['pageno'])) {
                        $pageno = $_GET['pageno'];
                    } else {
                        $pageno = 1;
                    }
                    $no_of_records_per_page = 18;
                    $offset = ($pageno-1) * $no_of_records_per_page;
            
                    $total_pages_sql = "SELECT COUNT(*) FROM images Where status=1";
    
                    $result = mysqli_query($con,$total_pages_sql);
                    $total_rows = mysqli_fetch_array($result)[0];
                    $total_pages = ceil($total_rows / $no_of_records_per_page);
    
                    ?>
  <!-- GALLERY SECTION -->
<section id="gallery" class="section-padding-top gallery-page" style="margin-top:80px;">
  <div class="container">
    <div id="gallery-items" class="row gallery-items">
      <?php
        require_once('includes/connection.php');
        $query = "select * from images where status=1 order by id desc limit $offset, $no_of_records_per_page ";
        $run_query = mysqli_query($con, $query);

        while($row = mysqli_fetch_array($run_query)) {
      ?>
        <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
          <div class="gallery-item">
            <img src="badloon/postimages/<?php echo $row['image']; ?>" 
                 alt="Gallery Image" 
                 onclick="openModal(this)">
          </div>
        </div>
      <?php } ?>
    </div>



    <!-- Pagination -->
    <div class="row mt-5">
      <div class="col-12 d-flex justify-content-center">
        <ul class="pagination">
          <li class="page-item"><a href="?pageno=1" class="page-link">&laquo;</a></li>
          <li class="page-item <?php if($pageno <= 1){ echo 'disabled'; } ?>">
            <a href="<?php if($pageno <= 1){ echo '#'; } else { echo "?pageno=".($pageno - 1); } ?>" class="page-link">Previous</a>
          </li>
          <li class="page-item <?php if($pageno >= $total_pages){ echo 'disabled'; } ?>">
            <a href="<?php if($pageno >= $total_pages){ echo '#'; } else { echo "?pageno=".($pageno + 1); } ?>" class="page-link">Next</a>
          </li>
          <li class="page-item"><a href="?pageno=<?php echo $total_pages; ?>" class="page-link">&raquo;</a></li>
        </ul>
      </div>
    </div>

    
  </div>
</section>

<!-- IMAGE MODAL -->
<div id="imageModal" class="image-modal">
  <span class="close-btn" onclick="closeModal()">&times;</span>
  <img class="modal-content" id="modalImage">
</div>



    <?php
include('includes/footer.php');
?>