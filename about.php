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

    <link rel="stylesheet" href="assets/css/responsive.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="stylesheet" href="assets/css/theme-dark.css">
    <title> ANGELS International  | <?php echo $current_page;  ?></title>
    <link rel="icon" type="image/png" href="assets/images/favicon.png">

    <style>
.structure-image {
      margin: 50px 0;
      text-align: center;
    }

    .structure-image img {
      width: 90%;
      max-width: 700px;
      border-radius: 20px;
      box-shadow: 0 12px 30px rgba(0,0,0,0.12);
      transition: transform 0.5s, box-shadow 0.5s;
    }

    .structure-image img:hover {
      transform: scale(1.09);
      box-shadow: 0 16px 40px rgba(0,0,0,0.2);
    }

    </style>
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


    <div class="about-area pt-100 pb-70">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="about-content">
                        <div class="section-title">
                            <span class="sub-title">About Us</span>
                            <h2>Let's Know About ANGELS International </h2>
                            <p style="text-align: justify;">ANGELS International is a women-owned U.S.-registered non-governmental organization (NGO) founded by a group of highly skilled and mission-driven Afghan professionals with over 15 years of experience across government, humanitarian, and development sectors in Afghanistan. Having worked extensively with U.S. government institutions and international partners, the founders were compelled to leave their homeland and resettle in the United States due to the rapidly changing political environment.
                            Despite displacement, their dedication to service grew stronger. While rebuilding their lives in the U.S., they observed significant gaps in social, educational, and professional opportunities within Afghan and broader immigrant communities. These challenges inspired the creation of ANGELS International a platform to empower, uplift, and connect people through compassion, practical action, and inclusive leadership.
                        Established in Tennessee, ANGELS International is committed to advancing humanity, health, and hope, bridging communities, and creating opportunities for those most in need. Rooted in the founders’ lived experiences and professional expertise, the organization implements programs in community empowerment, healthcare access, education, women’s leadership, and refugee integration, with a special focus on amplifying the voices of women in leadership and decision-making.
                        Guided by the core belief “From Afghanistan to the World – Humanity First” ANGELS International represents resilience, unity, and service beyond borders. As a women-owned organization, it stands as a bridge between cultures and nations, transforming the challenges of displacement into a global mission for inclusion, dignity, and sustainable human development.</div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="about-img">
                        <img src="assets/images/about.jpg" alt="About">
                        <div class="inner">
                            <span>10 Years</span>
                            <span>Experience</span>
                        </div>
                    </div>
                </div>
                <p>
                  
                </p>
            </div>
        </div>
</div>

    <?php
include('includes/footer.php');
?>