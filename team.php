<?php
$current_page = "team";
?>
<!DOCTYPE html>
<html lang="zxx">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
<meta name="kewords" content="OPN, NGO, ngo, Charity, Need, need, Humanitarian, People, Afghanistan, non profit, Shpoul, Education, water, Nutirition" />
    <meta name="description" content="The Organization of People in Need (OPN) is a national, non-governmental, non-profit organization established in 2017 in Afghanistan with the purpose of assisting individuals and communities affected by poverty, conflict, natural disasters and social fragmentation.">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta/css/bootstrap.min.css"
        integrity="sha384-/Y6pD6FV/Vv2HJnA6t+vslU6fwYXjCFtcEpHbNJ0lyAFsXTsjBbfaDjzALeQsN6M" crossorigin="anonymous">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css"
        integrity="sha384-wvfXpqpZZVQGK6TAh5PVlGOfQNHSoD2xbE+QkPxCAFlNEevoEH3Sl0sibVcOQVnN" crossorigin="anonymous">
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
    <link rel="stylesheet" href="assets/css/team.css">
    <link rel="stylesheet" href="assets/css/responsive.css">

    <link rel="stylesheet" href="assets/css/theme-dark.css">
    <title> ANGELS International  | <?php  echo $current_page;  ?></title>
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
                        <h2>Our Team</h2>
                        <ul>
                            <li>
                                <a href="index">Home</a>
                            </li>
                            <li>
                                <span>Our Team</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="blog-area pt-100 pb-70">
        <div class="container">
                <h2 style="text-align: center; ">Who We Are?</h2>
                  <div class="row">
                  <p style="text-align:center; margin-bottom: 20px;">In Kabul, Afghanistan, in 2021, Young Professionals with degrees in
                          medical, Tele- communications/networks founded our ground-breaking firm. We are the na- tion's top
                          provider of the mentioned items to healthcare organizations like hos- pitals, laboratories, clinics,
                          and other healthcare facilities. Through a number of agreements, DB Pharma collaborates with many of
                          the top companies in the globe. DB Pharma is dedicated to supplying the nation's expanding demand
                          for healthcare and pharmaceutical distribution. DB Pharma is a business focusing on innovation,
                          expansion, high-quality goods, and distribution reach across Afghanistan.</p>
            </div>

  <div class="row justify-content-center">
  <?php
    require_once('includes/connection.php');
    $query = "select * from team where status=1 order by id asc";
    $run_query = mysqli_query($con, $query);

    while($row = mysqli_fetch_array($run_query))
    {
    ?>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
      <div class="our-team">
        <div class="picture">
          <img class="img-fluid" src="badloon/team/<?php echo $row['image'];  ?>">
        </div>
        <div class="team-content">
          <h3 class="name"><?php echo $row['name'];  ?></h3>
          <h4 class="title"><?php echo $row['position'];  ?></h4>
        </div>
        <ul class="social">
          <li><a href="<?php echo $row['facebook'];   ?>" target="_blank" class="fa fa-facebook" aria-hidden="true"></a></li>
        </ul>
      </div>
    </div>

    <?php   }   ?>

</div>
</section>


    <?php
include('includes/footer.php');
?>