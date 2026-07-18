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

    <link rel="stylesheet" href="assets/css/responsive.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="stylesheet" href="assets/css/theme-dark.css">
    <title> ANGELS International  | Completed Projects</title>
    <link rel="icon" type="image/png" href="assets/images/favicon.png">

      <style>
     .custom-card {
  background-color: #f0f8ff; /* Light blue background */
  border-radius: 10px;
  padding: 40px;
  position: relative;
  height: 100%;
  box-shadow: 0 4px 8px rgba(0,0,0,0.05);
}

.custom-card .card-number {
  width: 40px;
  height: 40px;
  background-color: #1197da;
  color: #fff;
  border-radius: 50%;
  text-align: center;
  line-height: 40px;
  font-weight: bold;
  position: absolute;
  top: 15px;
  left: 15px;
}

.custom-card .content {
  padding-top: 50px; /* Push the content down below the number circle */
}

.custom-card h6 {
  margin-top: 30px;
  font-weight: bold;
}

.custom-card a,
.custom-card p {
  color: #007bff;
  margin-bottom: 0.5rem;
  display: block;
}

.custom-card .project-description {
  color: #333;
  margin-top: 10px;
}

.custom-card .status {
  font-weight: bold;
  margin-top: 15px;
  color: #198754;
}

   </style>
</head>

<body>
    <?php
    $current_page = "Ongoing-projects";
    include('includes/navbar.php');
?>

    <div class="page-title-area title-bg-one">
        <div class="d-table">
            <div class="d-table-cell">
                <div class="container">
                    <div class="title-content">
                        <h2>Completed Projects</h2>
                        <ul>
                            <li>
                                <a href="index">Home</a>
                            </li>
                            <li>
                                <span>Completed Projects</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ============================  ONGOING PROJECT START  ======================================== -->
  <!-- ==== about section start ==== -->
           <!-- <section class="volunteer">
            <div class="container">
               <div class="row justify-content-center text-center mt-5 gutter-40">
                  <div class="col-12 col-xl-12">
                     <div class="volunteer__content">
                        <div class="section__header mb-55" data-aos="fade-up" data-aos-duration="1000">
                           <h2 class="title-animation">WCCSO Ongoing Performance: </h2>
                           <p>WCCSO has successfully implemented General Food Assistance (GFA) and Contingency Response Projects funded by WFP in Nuristan province, delivering life-saving food support to vulnerable and hard-to-reach communities, including IDPs, NDPs, women, and children. Based on its strong performance, the GFA project has been extended for 2025–2026, and WCCSO will continue implementation in all districts of Nuristan province.</p>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </section> -->
<div class="container py-5">
  <div class="row g-4">
    <?php 
      include('includes/connection.php');
      $cnt = 1;
      $query = "SELECT * FROM projects WHERE status='completed' AND isActive=1 ORDER BY id DESC LIMIT 4";
      $run_query = mysqli_query($con, $query);

      if(mysqli_num_rows($run_query) > 0) {
        while($row = mysqli_fetch_array($run_query)) {
    ?>
      <div class="col-md-4">
        <div class="custom-card">
          <div class="card-number"><?php echo $cnt; ?></div>

          <div class="content">
            <h6>Project Title</h6>
            <p><?php echo $row['project_title']; ?></p>

            <h6>Location</h6>
            <p><?php echo $row['location']; ?></p>

            <h6>Project Start Date</h6>
            <p><?php echo $row['startDate']; ?></p>

            <h6>Project End Date</h6>
            <p><?php echo $row['endDate']; ?></p>

            <h6>Budget</h6>
            <p><?php echo $row['budget']; ?></p>

            <h6>Funded By</h6>
            <p><?php echo $row['funded_by']; ?></p>

            <h6>Project Activity</h6>
            <p><?php echo $row['project_activity']; ?></p>

            <h6>Status</h6>
            <p class="project-status text-success">Completed</p>
          </div>
        </div>
      </div>
    <?php 
        $cnt++;
        }
      } 
    ?>
  </div>
</div>

         <!-- ==== / about section end ==== -->
      
    <!-- ============================  ONGOING PROJECT START  ====================================== -->
    <?php
include('includes/footer.php');
?>