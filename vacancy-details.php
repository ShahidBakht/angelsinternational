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

    <link rel="stylesheet" href="assets/css/boxicons.min.css">

    <link rel="stylesheet" href="assets/css/owl.carousel.min.css">
    <link rel="stylesheet" href="assets/css/owl.theme.default.min.css">

    <link rel="stylesheet" href="assets/css/animate.min.css">

    <link rel="stylesheet" href="assets/fonts/flaticon.css">

    <link rel="stylesheet" href="assets/css/odometer.min.css">

    <link rel="stylesheet" href="assets/css/modal-video.min.css">

    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/vacancis.css">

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
                       <?php
                  include('includes/connection.php');
                              if(isset($_GET['vid']))
                              {
                              $vcid=$_GET['vid'];
                              }
                              $blog=mysqli_query($con,"select * from vacancies where status = 1 and id='$vcid' ");
                              while ($row=mysqli_fetch_array($blog)) 
                              {
                          ?>
                        <h2><?php echo $row['position_title'];  ?></h2>
                      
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


      
  <!-- Start About Area -->
		<section class="about-area ptb-120">
			<div class="container-fluid jumbotran">
				   <!-- Single Item -->
                <div class="row p-2">
                    <div class="col-md-1"></div>
                   <div class="single-item col-md-8">
                        <div class="col-lg-11 mission-area mt-3s">
                        <label class="vacancy-details">
                            <div class="row bg-color mt-4">
                                <div class="col-md-4">
                                    <label class="vacancy-details"><i class="fa-solid fa-location-dot shadow" id="vacancy-icon"></i> Job Location</label>
                                    <p class="vc-p"><?php echo $row['job_location']; ?></p>
                                    <hr>
                                    <label class="vacancy-details"><i class="fa-solid fa-user-gear shadow" id="vacancy-icon"></i> Employment Type</label>
                                    <p class="vc-p"><?php echo $row['employment_type']; ?></p>
                                    <hr>
                                    <label class="vacancy-details"><i class="fa-solid fa-user-graduate shadow" id="vacancy-icon"></i> Education</label>
                                    <p class="vc-p"><?php echo $row['education']; ?></p>
                                    
                                </div>
                                <div class="col-md-4">
                                <label class="vacancy-details"><i class="fa-solid fa-dollar-sign shadow" id="vacancy-icon"></i> Salary</label>
                                    <p class="vc-p"><?php echo $row['salary']; ?></p>
                                    <hr>
                                    <label class="vacancy-details"><i class="fa-solid fa-user-shield shadow" id="vacancy-icon"></i> Years of Experience</label>
                                    <p class="vc-p"><?php echo $row['years_of_experience']; ?></p>
                                    <hr>
                                    <label class="vacancy-details"><i class="fa-solid fa-mars shadow" id="vacancy-icon"></i> Gender</label>
                                    <p class="vc-p"><?php echo $row['gender']; ?></p>
                                    
                                </div>
                                <div class="col-md-4">
                                <label class="vacancy-details"><i class="fa-solid fa-list-ol shadow" id="vacancy-icon"></i> Vaccancy Number</label>
                                    <p class="vc-p"><?php echo $row['vaccancy_number']; ?></p>
                                    <hr>
                                    <label class="vacancy-details"><i class="fa-solid fa-users-gear shadow" id="vacancy-icon"></i> No of Jobs</label>
                                    <p class="vc-p"><?php echo $row['no_of_jobs']; ?></p>
                                    <hr>
                                    <label class="vacancy-details"><i class="fa-solid fa-calendar-days shadow" id="vacancy-icon"></i> Closing Date</label>
                                    <p class="vc-p"><?php echo $row['closing_date']; ?></p>
                                    
                                </div>
                            </div>

                            <div class="row bg-new">
                                  <div class="col-md-12">
                                  <label for="" class="vacancy-details-2">Job Summary:</label>
                                    <p><?php echo $row['job_summary']; ?></p>
                                    <hr>
                                    <label for="" class="vacancy-details-2">Resposibilities:</label>
                                    <p><?php echo $row['responsibilities']; ?></p>
                                    <hr>
                                    <label for="" class="vacancy-details-2">Requirements:</label>
                                    <p><?php echo $row['requirements']; ?></p>
                                    <hr>
                                    <label for="" class="vacancy-details-2">Submission Guidelines:</label>
                                    <p><?php echo $row['submission_guidelines']; ?></p>
                                    <hr>
                                    <label for="" class="vacancy-details-2">Submission Email:</label>
                                    <p style="font-weight: bold; color:#000000; margin-bottom:20px;"><?php echo $row['submission_email']; ?></p>
                                  
                                  </div>
                            </div>
                        </div>
                    </div>
                <?php   }  ?>
                <div class="col-md-3 mt-4">
                    <div class="card" id="vccard" style="border:none; margin-top:10px;" >
                        <div style="box-shadow: rgba(17, 17, 26, 0.1) 0px 0px 16px;" class="card-body text-center">
                        <a href="index">
                                <img src="assets/images/main-logo.png" height="100px" width="100px">
                            </a>
                            <p style=" margin-top:10px; padding:8px;">The Women & Children Charity Support Organization (WCCSO) is a non-profit, non-political, non-sectarian, and non-governmental organization, registered with the Ministry of Economy (MoEc) in 2018, under the registration number 4491. It is authorized to operate in Afghanistan as an NGO.</p>
                        </div>
                    </div>
                </div>
                <!-- End Single Item -->
            </div>
		</section>
        <!-- End About Area -->



    <?php
include('includes/footer.php');
?>