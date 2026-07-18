
<?php
$current_page = basename($_SERVER['REQUEST_URI']);
?>
<div class="header-area">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-5">
                <div class="left">
                    <ul>
                        <li>
                            <i class='bx bx-phone-call'></i>
                            <a href="tel:+123456789">+93 (0) 7xxxxxxxxxxx</a>

                        </li>
                        <li>
                            <i class='bx bx-mail-send'></i>
                            <a href="#"><span class="__cf_email__"
                                    data-cfemail="dab2bfb6b6b59aa9aaafa8a2f4b9b5b7">info@xxx.org</span></a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="right">
                    <ul>
                        <li>
                            <span>Follow Us:</span>
                        </li>
                        <li>
                            <a href="#" target="_blank">
                                <i class='bx bxl-facebook'></i>
                            </a>
                        </li>
                        <!-- <li>
                            <a href="#" target="_blank">
                                <i class='bx bxl-twitter'></i>
                            </a>
                        </li> -->
                        <li>
                            <a href="#" target="_blank">
                                <i class='bx bxl-instagram'></i>
                            </a>
                        </li>
                       

                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="navbar-area sticky-top">

    <div class="mobile-nav">
        <a href="index" class="logo">
            <img src="assets/images/logo-1.png" style="height:40px; width:40px;" alt="Logo">
        </a>
    </div>

    <div class="main-nav">
        <div class="container">
            <nav class="navbar navbar-expand-md navbar-light">
                <a class="navbar-brand" href="index">
                    <img src="assets/images/logo.png" style="height:50px; width:50px;" class="logo-one" alt="Logo">
                    <img src="assets/images/logo-two.png" class="logo-two" alt="Logo">
                </a>
                <div class="collapse navbar-collapse mean-menu" id="navbarSupportedContent">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a href="index" <?php if($current_page === "index"){?> class="nav-link dropdown-toggle active" <?php }  ?>>Home</a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link dropdown-toggle">About Us <i class='bx bx-chevron-down'></i></a>
                            <ul class="dropdown-menu">
                                <li class="nav-item">
                                    <a href="about" <?php if($current_page === "about"){?> class="nav-link dropdown-toggle active" <?php }  ?>>About Us </a>
                                </li>
                                <li class="nav-item">
                                    <a href="mission" <?php if($current_page === "mission"){?> class="nav-link dropdown-toggle active" <?php }  ?>> Mission & Vision</a>
                                </li>
                                 <li class="nav-item">
                                    <a href="organizational-chart" class="nav-link">Organizational Chart</a>
                                </li>
                                <li class="nav-item">
                                    <a href="organizational-structure" class="nav-link">Organizational Structure</a>
                                </li>
                                <li class="nav-item">
                                    <a href="thematic-areas" class="nav-link">Thematic Areas</a>
                                </li>
                                <li class="nav-item">
                                    <a href="core-values" class="nav-link">Core Values</a>
                                </li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a href="team" <?php if($current_page === "team"){?> class="nav-link active" <?php }  ?>>Our Team</a>
                        </li>
                        <li class="nav-item">
                            <a href="vacancies" <?php if($current_page === "vacancies"){?> class="nav-link active" <?php }  ?>>Vacancies</a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link dropdown-toggle">Projects <i class='bx bx-chevron-down'></i></a>
                            <ul class="dropdown-menu">
                                <li class="nav-item">
                                    <a href="ongoing-projects" class="nav-link">Ongoing Projects</a>
                                </li>
                                <li class="nav-item">
                                    <a href="completed-projects" class="nav-link">Completed Projects</a>
                                </li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a href="program-projects" <?php if($current_page === "program-projects"){?> class="nav-link active" <?php }  ?>>Programs & Projects</a>
                        </li>
                          <li class="nav-item">
                            <a href="#" class="nav-link dropdown-toggle">Media <i class='bx bx-chevron-down'></i></a>
                            <ul class="dropdown-menu">
                                <li class="nav-item">
                                    <a href="blogs" class="nav-link">Blogs</a>
                                </li>
                                <li class="nav-item">
                                    <a href="gallery" class="nav-link">Gallery</a>
                                </li>
                            </ul>
                        </li>
                          <li class="nav-item">
                            <a href="#" class="nav-link dropdown-toggle">Reports <i class='bx bx-chevron-down'></i></a>
                            <ul class="dropdown-menu">
                                <li class="nav-item">
                                    <a href="annual-report" <?php if($current_page === "publications"){?> class="nav-link dropdown-toggle active" <?php }  ?>>Annual Reports</a>
                                </li>
                                 <li class="nav-item">
                                    <a href="assesment-report" <?php if($current_page === "publications"){?> class="nav-link dropdown-toggle active" <?php }  ?>>Assesment Reports </a>
                                </li>
                                 <li class="nav-item">
                                    <a href="project-completion-report" <?php if($current_page === "publications"){?> class="nav-link dropdown-toggle active" <?php }  ?>>Project Completion Reports </a>
                                </li>
                            </ul>
                        </li>
                       

                    </ul>

                    <div class="side-nav">
                        <a href="contact">
                            Contact Us Now
                        </a>
                    </div>
                </div>
            </nav>
        </div>
    </div>
</div> 