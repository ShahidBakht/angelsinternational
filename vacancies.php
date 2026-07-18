<?php
  $current_page = "vacancies";

    require_once('includes/connection.php');

    $no_of_records_per_page = 15;
    $pageno = isset($_GET['pageno']) ? $_GET['pageno'] : 1;
    $offset = ($pageno-1) * $no_of_records_per_page;

    $total_pages_sql = "SELECT COUNT(*) FROM vacancies WHERE status=1";
    $result = mysqli_query($con, $total_pages_sql);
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
    <link rel="stylesheet" href="assets/css/vacancis.css">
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
                        <h2>About Us</h2>
                        <ul>
                            <li>
                                <a href="index">Home</a>
                            </li>
                            <li>
                                <span>About Us</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>


        
<!-- Vacancy Section Start -->
<section class="vacancy-section py-5 bg-light">
  <div class="container" style="max-width:1200px; margin:auto;"> <!-- محدود او مرکز -->

    <!-- Vacancy Cards -->
    <div class="row g-4" id="vacancy-results">
      <?php
      $cnt = 1;
      $query = "SELECT * FROM vacancies WHERE status='1' AND closing_date >= CURDATE() ORDER BY id DESC LIMIT $offset, $no_of_records_per_page";
      $run_query = mysqli_query($con, $query);

      if (mysqli_num_rows($run_query) > 0) {
        while ($row = mysqli_fetch_array($run_query)) {
          $closingDate = $row['closing_date'];
          $currentDate = date('Y-m-d');
          $daysRemaining = round((strtotime($closingDate) - strtotime($currentDate)) / (60 * 60 * 24));
      ?>
      <div class="col-lg-4 col-md-6">
        <a href="vacancy-details?vid=<?php echo $row['id']; ?>" class="text-decoration-none">
          <div class="job-card p-4 h-100 position-relative shadow-sm rounded">
            <div class="job-header d-flex justify-content-between align-items-center mb-3">
              <h5 class="fw-bold mb-0"><?php echo $row['position_title']; ?></h5>
              <span class="badge bg-primary"><?php echo $row['employment_type']; ?></span>
            </div>
            <p class="text-muted mb-2"><i class="fas fa-map-marker-alt me-2"></i><?php echo $row['job_location']; ?></p>
            <p class="text-muted mb-3"><?php echo htmlentities(substr($row['job_summary'], 3, 100)); ?></p>
            <div class="days-left position-absolute bottom-0 start-0 p-3 w-100 text-center">
              <?php
              if ($daysRemaining < 0) {
                echo "<span class='text-danger fw-bold'>Closed</span>";
              } elseif ($daysRemaining == 0) {
                echo "<span class='text-warning fw-bold'>Closes Today</span>";
              } else {
                echo "<span class='text-success fw-bold'>$daysRemaining days left to apply</span>";
              }
              ?>
            </div>
          </div>
        </a>
      </div>
      <?php $cnt++; } } else { ?>
      <div class="col-12">
        <div class="job-card text-center p-5 shadow-sm rounded">
          <h4 class="text-danger">No Vacancies Found</h4>
          <i class="fas fa-ban fa-2x mt-3 text-danger"></i>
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



    <?php
include('includes/footer.php');
?>