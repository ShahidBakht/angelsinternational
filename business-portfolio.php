<?php
$current_page = "business-portfolio";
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
    <title> ANGELS International  | <?php  echo $current_page; ?></title>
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
                        <h2>Business Portfolio</h2>
                        <ul>
                            <li>
                                <a href="index">Home</a>
                            </li>
                            <li>
                                <span>Business Portfolio</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

<!-- 
    <section class="service-area pt-100 pb-70">
        <div class="container">
            <div class="section-title">
                <h2>Business Portfolio</h2>
                <p>Worldwide, DB Pharma collaborates with both significant and nascent International pharmacutical
                    enterprises</p>
            </div>

            <div class="row mb-2 justify-content-center">

                <div class="col-md-2 m-1">
                    <div class="card-body" id="client-name">
                        <p>QIAGENE</p>
                    </div>
                </div>
                <div class="col-md-2 m-1" id="client-name">
                    <div class="card-body">
                        <p>ALL TEST</p>
                    </div>
                </div>
                <div class="col-md-2 m-1" id="client-name">
                    <div class="card-body">
                        <p>DEWIE</p>
                    </div>
                </div>
                <div class="col-md-2 m-1" id="client-name">
                    <div class="card-body">
                        <p>BIOGENE</p>
                    </div>
                </div>

                <div class="col-md-2 m-1" id="client-name">
                    <div class="card-body">
                        <p>BIO INDUS</p>
                    </div>
                </div>
                <div class="col-md-2 m-1" id="client-name">
                    <div class="card-body">
                        <p>NAWEED ILHAM</p>
                    </div>
                </div>
                <div class="col-md-2 mt-2 m-1" id="client-name">
                    <div class="card-body">
                        <p>DIASYS</p>
                    </div>
                </div>
                <div class="col-md-2 mt-2 m-1" id="client-name">
                    <div class="card-body">
                        <p>BOULE HEMATOLOGY</p>
                    </div>
                </div>

                </div>
            </div>
        </div>
    </section> -->



    <div class="partner-area ptb-100">
        <div class="container">
            <div class="partner-slider owl-theme owl-carousel">
                <div class="partner-item">
                    <img src="assets/images/portfolio/1.jpg" id="client-img" alt="client">
                </div>
                <div class="partner-item">
                    <img src="assets/images/portfolio/2.jpg" id="client-img" alt="client">
                </div>
                <div class="partner-item">
                    <img src="assets/images/portfolio/3.png" id="client-img" alt="client">
                </div>
                <div class="partner-item">
                    <img src="assets/images/portfolio/4.jpg" id="client-img" alt="client">
                </div>
                <div class="partner-item">
                    <img src="assets/images/portfolio/5.png" id="client-img" alt="client">
                </div>
                <div class="partner-item">
                    <img src="assets/images/portfolio/6.png" id="client-img" alt="client">
                </div>
                <div class="partner-item">
                    <img src="assets/images/portfolio/7.png" id="client-img" alt="client">
                </div>

            </div>
        </div>
    </div>


    <?php
include('includes/footer.php');
?>