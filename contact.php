
<!DOCTYPE html>
<html lang="zxx">

<!-- Mirrored from templates.hibootstrap.com/spurx/default/contact.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 18 Jun 2023 10:47:40 GMT -->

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

    <link rel="stylesheet" href="assets/css/theme-dark.css">
    <title> ANGELS International </title>
    <link rel="icon" type="image/png" href="assets/images/favicon.png">
</head>

<body>

    <?php
    include('includes/navbar.php');
?>

    <div class="page-title-area title-bg-five">
        <div class="d-table">
            <div class="d-table-cell">
                <div class="container">
                    <div class="title-content">
                        <h2>Contact</h2>
                        <ul>
                            <li>
                                <a href="index">Home</a>
                            </li>
                            <li>
                                <span>Contact</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <section class="information-area pt-100 pb-70">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-sm-6 col-lg-3">
                    <div class="information-item">
                        <i class='bx bx-mail-send'></i>
                        <span>Email Address:</span>
                        <h3>
                            <a href="#"><span>xxxxx@xxxxx</span></a>
                        </h3>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="information-item two">
                        <i class='bx bxs-phone-call'></i>
                        <span>Phone Number:</span>
                        <h3>
                            <a><span>+93 (0) xxxxxxxxxx</span></a>
                        </h3>
                        <h3>
                            <a><span>+93 (0) xxxxxxxxxx</span></a>
                        </h3>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="information-item three">
                        <i class='bx bx-world'></i>
                        <span>Website:</span>
                        <h3>
                            <a href="#" target="_blank"><span>www.ANGELSinternational.us</span></a>
                        </h3>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="information-item four">
                        <i class='bx bx-current-location'></i>
                        <span>Address:</span>
                        <h3>
                            <a href="https://www.google.com/maps"><span>xxxxxxxxxxxxxxxxxxxxxx</a>
                        </h3>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <section class="contact-area ptb-100">
        <div class="container">
            <div class="section-title">
                <h2>Get In Touch</h2>
            </div>
            <form action="mail" method="POST">
                <div class="row">
                    <div class="col-md-3"></div>
                    <div class="col-md-6">
                    <?php
                                if(isset($_GET['msg']))
                                {
                                    echo '<div class="alert alert-success d-flex align-items-center" role="alert"><div>
                                      Record Inserted Successfully!
                                    </div>
                                  </div>';
                                }
                                else  if(isset($_GET['error'])){
                                    echo '<div class="alert alert-danger d-flex align-items-center" role="alert"><div>
                                      Record Not Inserted Successfully!
                                    </div>
                                  </div>';
                                }
                            ?>
                        <div class="form-group mb-2">
                            <input type="text" placeholder="Enter Your Name" class="form-control mdy-contact-form" required name="name" id="">
                        </div>
                        <div class="form-group mb-2">
                            <input type="email" placeholder="Enter Your Email"  class="form-control mdy-contact-form" required name="email" id="">
                        </div>
                        <div class="form-group mb-2">
                            <input type="text"  placeholder="Enter Your Phone" class="form-control mdy-contact-form" required name="phone" id="">
                        </div>
                        <div class="form-group mb-2">
                            <input type="text"  placeholder="Enter Your Subject" class="form-control mdy-contact-form" required name="subject" id="">
                        </div>
                        <div class="form-group mb-2">
                            <textarea  placeholder="Enter Your Message" class="form-control  my-contact-textarea" required name="message"></textarea>
                        </div>
                        <input type="hidden" name="_captcha" value="false">
                        <input type="hidden" name="_next" value="https://yourdomain.co/thanks.html">
                        <div class="text-center">
                            <input type="submit" id="contact-btn" value="Send Message" name="submit">
                        </div> 
                    </div>
                    <div class="col-md-3"></div>
                </div>
            </form>

        </div>
    </section>

    <?php
include('includes/footer.php');
?>