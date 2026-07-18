<?php
$current_page = "membership";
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

    <link rel="stylesheet" href="assets/css/responsive.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="stylesheet" href="assets/css/theme-dark.css">
    <title> ANGELS International  | <?php echo $current_page; ?></title>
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
                        <h2>Our Respected Clients</h2>
                        <ul>
                            <li>
                                <a href="index">Home</a>
                            </li>
                            <li>
                                <span>Our Respected Clients</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <section class="service-area pt-100 pb-70">
        <div class="container">
            <div class="section-title">
                <h2>Our Respected Members</h2>
                <p>OPN is Proud to have the following esteemed clients, including national and international NGOs
                    and healthcare providers, based on its product portfolio.</p>
            </div>

            <div class="row justify-content-center">
                 <?php
                    require_once('includes/connection.php');
                    $query = "select * from tblmembership where status=1 order by id desc ";
                    $run_query = mysqli_query($con, $query);

                    while($row = mysqli_fetch_array($run_query))
                    {
                    ?>
                <div class="col-md-3">
                    <div class="card-body text-center mb-2" id="client-name">
                        <img src="badloon/membership/<?php  echo $row['image']; ?>" class="clients-img" alt="opn">
                    </div>
                </div>
              <?php  } ?>

               
            </div>
    </section>



    <div class="partner-area ptb-100">
        <div class="container">
            <div class="partner-slider owl-theme owl-carousel">
                <div class="partner-item">
                    <img src="assets/images/clients/1.png" id="client-img" alt="client">
                </div>
                <div class="partner-item">
                    <img src="assets/images/clients/2.png" id="client-img" alt="client">
                </div>
                <div class="partner-item">
                    <img src="assets/images/clients/3.jpg" id="client-img" alt="client">
                </div>
                <div class="partner-item">
                    <img src="assets/images/clients/4.jpg" id="client-img" alt="client">
                </div>
                <div class="partner-item">
                    <img src="assets/images/clients/5.png" id="client-img" alt="client">
                </div>
                <div class="partner-item">
                    <img src="assets/images/clients/6.png" id="client-img" alt="client">
                </div>
                <div class="partner-item">
                    <img src="assets/images/clients/7.png" id="client-img" alt="client">
                </div>
                <div class="partner-item">
                    <img src="assets/images/clients/8.jpg" id="client-img" alt="client">
                </div>
                <div class="partner-item">
                    <img src="assets/images/clients/9.png" id="client-img" alt="client">
                </div>
            </div>
        </div>
    </div>


    <?php
include('includes/footer.php');
?>