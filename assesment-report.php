<?php
  $current_page = "Assesment Reports";

    require_once('includes/connection.php');
                    if (isset($_GET['pageno'])) {
                        $pageno = $_GET['pageno'];
                    } else {
                        $pageno = 1;
                    }
                    $no_of_records_per_page = 6;
                    $offset = ($pageno-1) * $no_of_records_per_page;
            
                    $total_pages_sql = "SELECT COUNT(*) FROM publications where publication_type = 'assesments_reports' && status=1";
    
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

    <link rel="stylesheet" href="assets/css/boxicons.min.css">

    <link rel="stylesheet" href="assets/css/owl.carousel.min.css">
    <link rel="stylesheet" href="assets/css/owl.theme.default.min.css">

    <link rel="stylesheet" href="assets/css/animate.min.css">

    <link rel="stylesheet" href="assets/fonts/flaticon.css">

    <link rel="stylesheet" href="assets/css/odometer.min.css">

    <link rel="stylesheet" href="assets/css/modal-video.min.css">

    <link rel="stylesheet" href="assets/css/style.css">
        <link rel="stylesheet" href="assets/css/publications.css">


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
                        <h2>Assesment Reports</h2>
                        <ul>
                            <li>
                                <a href="index">Home</a>
                            </li>
                            <li>
                                <span>Assesment Reports</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

<section class="services-area ptb-120 mt-5 mb-5">
  <div class="container">
    <!-- row کې padding زیات شو -->
    <div class="row g-4 px-lg-5">
      <?php
        include_once('includes/connection.php');
        $rfq = "select * from publications where publication_type = 'assesments_reports' && status=1 order by id desc limit $offset, $no_of_records_per_page";
        $run_rfq = mysqli_query($con , $rfq);
        $cnt = 1;
        while($row = mysqli_fetch_array($run_rfq))
        {
          $title = htmlspecialchars($row['title']);
          $description = htmlspecialchars($row['description']);
          $fileId = htmlspecialchars($row['url']);
          $image = htmlspecialchars($row['image']);
      ?>
      <div class="col-12 col-sm-6 col-md-4 col-lg-3">
        <div class="pub-card card h-100 border-0 shadow-sm overflow-hidden">
          <img src="badloon/publications/<?php echo $image; ?>" class="card-img-top pub-img" alt="<?php echo $title; ?>">
          <div class="card-body d-flex flex-column">
            <div class="d-flex align-items-start mb-2">
              <div class="me-2">
                <span class="badge bg-success px-2 py-1">#<?php echo $cnt; ?></span>
              </div>
              <h5 class="card-title mb-0 fw-bold pub-title"><?php echo $title; ?></h5>
            </div>
            <p class="card-text pub-desc mb-3"><?php echo $description; ?></p>
            <div class="mt-auto">
              <!-- <div class="small text-muted mt-2 mb-3">Closing:</div> -->
              <div class="d-flex justify-content-between">
                <a href="https://drive.google.com/file/d/<?php echo $fileId; ?>/view" 
                  class="btn btn-sm flex-grow-1 me-2"
                  target="_blank"
                  style="background: #1FB5E7; color: white; border-radius: 25px; font-weight: 600; 
                          padding: 8px 20px; box-shadow: 0 2px 6px rgba(0,0,0,0.2); transition: 0.3s;">
                  Read
                </a>

                <a href="https://drive.google.com/uc?id=<?php echo $fileId; ?>&export=download" 
                  class="btn btn-sm flex-grow-1 ms-2"
                  style="background: #007bff; color: white; border-radius: 25px; font-weight: 600; 
                          padding: 8px 20px; box-shadow: 0 2px 6px rgba(0,0,0,0.2); transition: 0.3s;">
                  Download
                </a>

              </div>
            </div>
          </div>
        </div>
      </div>
      <?php $cnt++; } ?>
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

    
    <?php
include('includes/footer.php');
?>