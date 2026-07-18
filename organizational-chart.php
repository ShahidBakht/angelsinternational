<?php
  $current_page = "Organizational Chart";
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

    .org-wrapper {
        max-width: 900px;
        margin: auto;
    }

    /* Cards */
    .org-box {
        background: linear-gradient(135deg, #162152ff, #0a2791ff);
        color: #fff;
        border-radius: 14px;
        padding: 25px;
        text-align: center;
        margin: 20px auto;
        width: 70%;
        box-shadow: 0px 10px 25px rgba(0, 0, 0, 0.12);
        font-size: 20px;
        font-weight: bold;
        letter-spacing: 0.4px;
        position: relative;
    }

    /* Circle node */
    .node {
        width: 16px;
        height: 16px;
        background: #162152ff;
        border-radius: 50%;
        margin: auto;
        margin-top: -12px;
        margin-bottom: -12px;
        z-index: 10;
        box-shadow: 0px 0px 8px rgba(0, 0, 0, 0.3);
    }

    /* Vertical line */
    .v-line {
        width: 3px;
        height: 50px;
        background: #10278dff;
        margin: auto;
        border-radius: 10px;
    }

    /* Departments Section */
    .dept-box {
        background: #ffffff;
        font-size:15px;
        border: 2px solid #162152ff;
        color: #162152ff;
        padding: 18px;
        border-radius: 12px;
        text-align: center;
        font-weight: 500;
        box-shadow: 0px 6px 15px rgba(0,0,0,0.08);
        margin: 20px 10px;
        transition: 0.3s;
    }

    .dept-box:hover {
        transform: translateY(-6px);
        box-shadow: 0px 12px 25px rgba(0,0,0,0.12);
        background: #112d57ff;
        color: #fff;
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
                        <h2>Organizational Chart</h2>
                        <ul>
                            <li>
                                <a href="index">Home</a>
                            </li>
                            <li>
                                <span>Organizational Chart</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>


    
<div class="org-wrapper">

    <!-- Board of Directors -->
    <div class="org-box">Board of Directors</div>

    <div class="node"></div>
    <div class="v-line"></div>

    <!-- Executive Director -->
    <div class="org-box">Executive Director (CEO)</div>

    <div class="node"></div>
    <div class="v-line"></div>

    <!-- Deputy Executive Director -->
    <div class="org-box">Deputy Executive Director / Program Director</div>

    <div class="node"></div>
    <div class="v-line"></div>

    <!-- Section Title -->
    <h3 class="text-center mt-4 mb-3" style="color:#0d6efd; font-weight:bold;">Department Directors</h3>

    <div class="row text-center">

        <div class="col-md-4">
            <div class="dept-box">Finance & Administration</div>
        </div>

        <div class="col-md-4">
            <div class="dept-box">Programs & Partnerships</div>
        </div>

        <div class="col-md-4">
            <div class="dept-box">Human Resources</div>
        </div>

        <div class="col-md-4">
            <div class="dept-box">Communications & Advocacy</div>
        </div>

        <div class="col-md-4">
            <div class="dept-box">MEAL (Monitoring & Evaluation)</div>
        </div>

    </div>

    <div class="node"></div>
    <div class="v-line"></div>

    <!-- Operational Teams -->
    <h3 class="text-center mt-4 mb-3" style="color:#0d6efd; font-weight:bold;">Operational Teams</h3>

    <div class="row text-center">

        <div class="col-md-4">
            <div class="dept-box">Project Managers / Field Officers</div>
        </div>

        <div class="col-md-4">
            <div class="dept-box">Finance, HR & Admin Staff</div>
        </div>

        <div class="col-md-4">
            <div class="dept-box">Volunteers & Interns</div>
        </div>

    </div>

</div>


    <?php
include('includes/footer.php');
?>