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
    body {
      background-color: #f5f8fa;
      font-family: "Poppins", sans-serif;
      color: #333;
    }

    .info-card {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
      padding: 30px;
      margin-bottom: 30px;
      transition: all 0.3s ease;
      cursor:pointer;
    }

    .info-card:hover {
      transform: translateY(-5px);
    }

    h2 {
      color: #1FB5E7;
      font-weight: 600;
      border-bottom: 2px solid #79aceaff;
      padding-bottom: 8px;
      margin-bottom: 25px;
    }

    .table th {
      background-color: #1FB5E7;
      color: #ffffff;
    }

    .key-contact-name {
      font-weight: 600;
      color: #1FB5E7;
    }

    .section-title {
      color: #1FB5E7;
      font-size: 1.3rem;
      margin-top: 40px;
      font-weight: 600;
    }

    .list-group-item {
      border: none;
      background: #1FB5E7;
      border-radius: 8px;
      margin-bottom: 6px;
    }
    .office-card {
  background: #1FB5E7;
  border-radius: 15px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.1);
  transition: all 0.3s ease;
  cursor: pointer;
}

.office-card h5 {
  color: #fff;
  font-weight: 600;
  margin-bottom: 8px;
}

.office-card p {
  color: #ffffff;
  font-size: 0.95rem;
  margin: 0;
}

.office-card:hover {
  background: yellow;
  transform: translateY(-5px);
  box-shadow: 0 6px 14px rgba(0,0,0,0.15);
  color: #000;
}

.office-card:hover h5,
.office-card:hover p {
  color: #000;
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
                        <h2 style="border:none;">Information Sheet</h2>
                        <ul>
                            <li>
                                <a href="index">Home</a>
                            </li>
                            <li>
                                <span>Information Sheet</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
<!-- ======================================================================== -->

<div class="container py-5">
  <!-- Organization Info -->
  <div class="info-card">
    <h2>OPN INFORMATION SHEET</h2>
    <table class="table table-bordered">
      <tbody>
        <tr>
          <th width="30%">Name of Organization</th>
          <td>Organization of People in Need </td>
        </tr>
        <tr>
          <th>Acronym</th>
          <td>OPN</td>
        </tr>
        <tr>
          <th>Date of Establishment</th>
          <td>2017</td>
        </tr>
        <tr>
          <th>Registration Number</th>
          <td>4247</td>
        </tr>
        <tr>
          <th>Email Address</th>
          <td>info@opn-af.org</td>
        </tr>
          <tr>
          <th>Main Office</th>
          <td>Pds, 4th St. Kart-E-Char, Close to Qasr-E-Shahzad Shahar Wedding Hall, Kabul Afghanistan</td>
        </tr>
         <tr>
          <th>Field Office</th>
          <td>House#83, St.03, Near Kabul Hada, Jalalabad, Nangahar</td>
        </tr>
        <tr>
          <th>Website</th>
          <td><a href="https://www.onp-af.org" target="_blank">www.opn-af.org</a></td>
        </tr>
      </tbody>
    </table>
  </div>

  <!-- Key Contacts -->
  <div class="info-card">
    <h2>Key Contacts</h2>
    <table class="table table-hover align-middle">
      <thead>
        <tr>
          <th>Name</th>
          <th>Position</th>
          <th>Email</th>
          <th>Phone</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td class="key-contact-name">Ismatullah Raihan </td>
          <td>Executive Director</td>
          <td><a href="#">raihan@opn-af.org</a></td>
          <td>0770291571</td>
        </tr>
        <tr>
          <td class="key-contact-name">Hijratullah Amiri</td>
          <td>Deputy Director</td>
          <td><a href="#">hijrat@opn-af.org</a></td>
          <td>0782151598</td>
        </tr>
        <tr>
          <td class="key-contact-name">Naseeb Khan Utmanzai</td>
          <td>Program Director</td>
          <td><a href="#">naseeb@opn-af.org</a></td>
          <td>0781337000</td>
        </tr>
      </tbody>
    </table>
  </div>

  <!-- Regional Offices -->
 
</div>

   

    <?php
include('includes/footer.php');
?>