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
    <title> ANGELS International  | Core Values</title>
    <link rel="icon" type="image/png" href="assets/images/favicon.png">

    <style>
  body {
    background: #f4f6fb;
    font-family: 'Poppins', sans-serif;
    color: #333;
  }

  .principles-row {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
  }

  .principle {
    position: relative;
    background: #fff;
    border-radius: 14px;
    padding: 25px 20px;
    overflow: hidden;
    transition: all 0.4s ease;
    border: 1px solid #e6e6e6;
  }

  .principle:hover {
    transform: translateY(-10px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
  }

  .principle::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, rgba(52, 152, 219, 0.1), rgba(155, 89, 182, 0.1));
    opacity: 0;
    transition: opacity 0.4s ease;
    z-index: 0;
  }

  .principle:hover::before {
    opacity: 1;
  }

  .title-badge {
    position: absolute;
    top: 15px;
    left: 15px;
    background: #1FB5E7;
    color: #fff;
    font-weight: 600;
    font-size: 13px;
    padding: 6px 14px;
    border-radius: 50px;
    z-index: 2;
  }

  .principle p {
    margin: 0;
    position: relative;
    z-index: 2;
    line-height: 1.6;
    font-size: 15px;
    padding:30px;
  }

  .dot-ornament {
    position: absolute;
    bottom: 15px;
    right: 15px;
    background: #001648;
    color: #fff;
    font-weight: bold;
    width: 45px;
    height: 45px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    transition: all 0.4s ease;
    z-index: 2;
  }

  .principle:hover .dot-ornament {
    background: linear-gradient(135deg, #3498db, #9b59b6);
    transform: rotate(360deg);
  }

  header h1 {
    font-size: 26px;
    font-weight: 700;
    color: #222;
    margin-bottom: 8px;
  }

  header p.lead {
    color: #666;
    font-size: 15px;
    margin-bottom: 40px;
  }

  footer {
    color: #666;
    font-size: 14px;
    margin-top: 30px;
  }

  @media (max-width: 992px) {
    .principles-row {
      grid-template-columns: repeat(2, 1fr);
    }
  }

  @media (max-width: 768px) {
    .principles-row {
      grid-template-columns: 1fr;
    }
  }
</style>

</head>

<body>
    <?php
    $current_page = "Core Values";
    include('includes/navbar.php');
?>

    <div class="page-title-area title-bg-one">
        <div class="d-table">
            <div class="d-table-cell">
                <div class="container">
                    <div class="title-content">
                        <h2>Core Values</h2>
                        <ul>
                            <li>
                                <a href="index">Home</a>
                            </li>
                            <li>
                                <span>Core Values</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ========================================================================== -->

    <main style="margin:30px;">
        <section class="principles-row">
            <div class="principle h-1" tabindex="0">
                <div class="title-badge">Humanity</div>
                <p>We uphold the intrinsic worth and dignity of every human being. Guided by compassion and empathy, we serve people in need without discrimination, ensuring that humanitarian principles remain at the heart of all our work.
                </p>
                <div class="dot-ornament">H</div>
            </div>


            <div class="principle h-2" tabindex="0">
                <div class="title-badge">Integrity</div>
                <p>We conduct all our activities with honesty, fairness, and strong moral principles. Integrity is the foundation of our relationships with communities, partners, and donors, and ensures that our work is ethical and trustworthy.
                </p>
                <div class="dot-ornament">I</div>
            </div>


            <div class="principle h-3" tabindex="0">
                <div class="title-badge">Compassion</div>
                <p>We act with empathy, respect, and kindness toward those we serve. Our compassion fuels our commitment to respond to human suffering and to support communities in rebuilding their lives with hope and confidence.</p>
                <div class="dot-ornament">C</div>
            </div>


            <div class="principle h-1" tabindex="0">
                <div class="title-badge">Empowerment</div>
                <p>We believe that sustainable progress occurs when people gain the knowledge, confidence, and tools to improve their own lives. We empower women, youth, and displaced populations to become leaders and agents of change in their communities.</p>
                <div class="dot-ornament">E</div>
            </div>


            <div class="principle h-2" tabindex="0">
                <div class="title-badge">Collaboration</div>
                <p>We recognize that meaningful impact requires collective effort. We actively build partnerships with governments, NGOs, the private sector, and local communities to design inclusive, effective, and sustainable solutions.</p>
                <div class="dot-ornament">C</div>
            </div>


            <div class="principle h-3" tabindex="0">
                <div class="title-badge">Excellence</div>
                <p>We are committed to professionalism, continuous improvement, and innovation. We hold ourselves to high performance standards and strive to achieve measurable, lasting results in all our programs.</p>
                <div class="dot-ornament">E</div>
            </div>
            
             <div class="principle h-3" tabindex="0">
                <div class="title-badge">Accountability</div>
                <p>We take full responsibility for our actions and the resources entrusted to us. We maintain transparent financial and operational systems, ensuring that every decision contributes to the well-being of those we serve and aligns with donor expectations.</p>
                <div class="dot-ornament">A</div>
            </div>

             <div class="principle h-3" tabindex="0">
                <div class="title-badge">Inclusivity</div>
                <p>We embrace diversity in all its forms cultural, ethnic, gender, and social, and ensure that our programs are accessible to everyone, especially marginalized and vulnerable groups. We believe inclusion strengthens communities and enhances impact.</p>
                <div class="dot-ornament">I</div>
            </div>

             <div class="principle h-3" tabindex="0">
                <div class="title-badge">Sustainability</div>
                <p>We design our interventions to create long-term, self-sustaining change. By building local capacity, fostering resilience, and promoting environmental responsibility, we ensure our programs continue to benefit communities beyond our direct involvement.</p>
                <div class="dot-ornament">S</div>
            </div>

             <div class="principle h-3" tabindex="0">
                <div class="title-badge">Innovation</div>
                <p>We are open to new ideas, technologies, and approaches that improve the efficiency and effectiveness of our work. We adapt to changing humanitarian contexts and continuously explore creative ways to address complex challenges.</p>
                <div class="dot-ornament">I</div>
            </div>

             <div class="principle h-3" tabindex="0">
                <div class="title-badge">Justice and Equality</div>
                <p>We stand for fairness, equity, and social justice. We advocate for the rights of refugees, immigrants, women, and marginalized groups to live free from oppression, discrimination, and violence. Our work is grounded in the belief that justice is essential to lasting peace.</p>
                <div class="dot-ornament">J</div>
            </div>

            <div class="principle h-3" tabindex="0">
                <div class="title-badge">Transparency</div>
                <p>We operate openly and communicate honestly with all stakeholders. Through clear reporting, participatory decision-making, and open dialogue, we strengthen trust and uphold the highest standards of organizational governance.</p>
                <div class="dot-ornament">T</div>
            </div>

            <div class="principle h-3" tabindex="0">
                <div class="title-badge">Partnership and Solidarity</div>
                <p>We believe in the power of shared purpose. By working in solidarity with communities and global partners, we amplify impact, promote mutual understanding, and foster a collective commitment to humanitarian action across borders.</p>
                <div class="dot-ornament">P</div>
            </div>
            <div class="principle h-3" tabindex="0">
                <div class="title-badge">Learning and Adaptability</div>
                <p>We value continuous learning, reflection, and adaptability. Through our MEAL systems and feedback mechanisms, we evaluate results, capture lessons learned, and refine our strategies to improve effectiveness and sustainability.</p>
                <div class="dot-ornament">L</div>
            </div>


        
        </section>
    </main>
    <!-- ========================================================================== -->


    <?php
include('includes/footer.php');
?>