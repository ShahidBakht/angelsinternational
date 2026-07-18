<?php
$current_page = "Program & Projects";
?>
<!DOCTYPE html>
<html lang="zxx">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="kewords"
        content="OPN, NGO, ngo, Charity, Need, need, Humanitarian, People, Afghanistan, non profit, Shpoul, Education, water, Nutirition" />
    <meta name="description"
        content="The Organization of People in Need (OPN) is a national, non-governmental, non-profit organization established in 2017 in Afghanistan with the purpose of assisting individuals and communities affected by poverty, conflict, natural disasters and social fragmentation.">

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
    <title> ANGELS International | <?php echo $current_page; ?></title>
    <link rel="icon" type="image/png" href="assets/images/favicon.png">

    <style>
    :root {
        --bg: #f6f9ff;
        --card: #ffffff;
        --primary: #3b82f6;
        --muted: #6b7280;
        --glass: rgba(255, 255, 255, 0.9);
    }

    .page-wrap {
        padding: 3rem 1rem;
    }

    .section-title {
        text-align: center;
        margin-bottom: 2rem;
    }

    .grid-card {
        background: var(--card);
        border-radius: 12px;
        box-shadow: 0 8px 30px rgba(15, 23, 42, 0.06);
        overflow: hidden;
        border: 1px solid rgba(15, 23, 42, 0.04);
        transition: transform .22s ease, box-shadow .22s ease;
    }

    .grid-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 18px 40px rgba(15, 23, 42, 0.10);
    }

    .card-top {
        padding: 1rem 1.25rem;
        display: flex;
        align-items: center;
        gap: 0.9rem;
    }

    .icon-bubble {
        width: 54px;
        height: 54px;
        border-radius: 12px;
        display: grid;
        place-items: center;
        background: linear-gradient(135deg, var(--primary), #60a5fa);
        color: white;
        font-weight: 700;
        font-size: 1.05rem;
    }

    .card-body {
        padding: 1rem 1.25rem 1.5rem 1.25rem;
    }

    .objective {
        font-weight: 600;
        margin-bottom: .45rem;
    }

    .activities {
        color: var(--muted);
        line-height: 1.6;
        font-size: 0.95rem;
    }

    .tag {
        font-size: .78rem;
        padding: .2rem .5rem;
        border-radius: 999px;
        background: rgba(59, 130, 246, 0.08);
        color: var(--primary);
        border: 1px solid rgba(59, 130, 246, 0.08);
    }

    .card-footer {
        padding: 0.8rem 1.25rem;
        border-top: 1px dashed rgba(15, 23, 42, 0.04);
        background: linear-gradient(180deg, rgba(255, 255, 255, 0.02), rgba(255, 255, 255, 0));
    }

    /* Responsive: two per row on md and above, one per row on small */
    .row-cols-1.row-cols-md-2>* {
        padding: 0.7rem;
    }

    /* subtle ribbon */
    .ribbon {
        position: relative;
    }

    .ribbon::before {
        content: '';
        position: absolute;
        right: 0;
        top: 0;
        width: 42%;
        height: 6px;
        background: linear-gradient(90deg, var(--primary), #60a5fa);
        border-bottom-left-radius: 6px;
    }

    @media (prefers-color-scheme:dark) {
        .grid-card {
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.02), rgba(255, 255, 255, 0.01));
            border: 1px solid rgba(255, 255, 255, 0.03);
        }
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
                        <h2>Program & Projects</h2>
                        <ul>
                            <li>
                                <a href="index">Home</a>
                            </li>
                            <li>
                                <span>Program & Projects</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <main class="container page-wrap">
     
        <div class="row row-cols-1 row-cols-md-2 g-3">

            <!-- 1 Community Empowerment -->
            <article class="col">
                <div class="grid-card ribbon h-100 d-flex flex-column">
                    <div class="card-top">
                        <div class="icon-bubble">CE</div>
                        <div>
                            <h5 class="mb-0">1. Community Empowerment</h5>
                            <!-- <div class="mt-1"><span class="tag">Objective</span></div> -->
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="objective">Strengthen community resilience and promote active civic participation.
                        </div>
                        <div class="activities">
                            • Skills development workshops to enhance employability and entrepreneurship.<br>
                            • Civic engagement initiatives to educate communities about rights, responsibilities, and
                            governance.<br>
                            • Programs encouraging women’s leadership and participation in local decision-making
                            processes.
                        </div>
                    </div>
                </div>
            </article>

            <!-- 2 Healthcare Access & Nutrition -->
            <article class="col">
                <div class="grid-card ribbon h-100 d-flex flex-column">
                    <div class="card-top">
                        <div class="icon-bubble">HN</div>
                        <div>
                            <h5 class="mb-0">2. Healthcare Access & Nutrition</h5>
                            <!-- <div class="mt-1"><span class="tag">Objective</span></div> -->
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="objective">Improve health outcomes and promote nutritional awareness among
                            vulnerable populations.</div>
                        <div class="activities">
                            • Outreach programs targeting underserved communities to provide health information and
                            services.<br>
                            • Awareness campaigns on preventive healthcare, maternal health, and child nutrition.<br>
                            • Capacity building for local healthcare providers through training sessions and resource
                            support.
                        </div>
                    </div>
                </div>
            </article>

            <!-- 3 Education & Skill Development -->
            <article class="col">
                <div class="grid-card ribbon h-100 d-flex flex-column">
                    <div class="card-top">
                        <div class="icon-bubble">ED</div>
                        <div>
                            <h5 class="mb-0">3. Education & Skill Development</h5>
                            <!-- <div class="mt-1"><span class="tag">Objective</span></div> -->
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="objective">Empower refugees and immigrant women with knowledge and practical skills
                            for self-reliance.</div>
                        <div class="activities">
                            • Vocational training programs in areas such as IT, tailoring, and language skills.<br>
                            • Literacy and numeracy courses to enhance basic education levels.<br>
                            • Professional development sessions and certification programs to improve employment
                            prospects.
                        </div>
                    </div>
                    <!-- <div class="card-footer ms-auto text-muted">Mode: In-person & Hybrid</div> -->
                </div>
            </article>

            <!-- 4 Women's Leadership & Empowerment -->
            <article class="col">
                <div class="grid-card ribbon h-100 d-flex flex-column">
                    <div class="card-top">
                        <div class="icon-bubble">WL</div>
                        <div>
                            <h5 class="mb-0">4. Women’s Leadership & Empowerment</h5>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="objective">Promote gender equality and enable women to actively participate in
                            social, economic, and political life.</div>
                        <div class="activities">
                            • Mentorship programs connecting emerging women leaders with experienced professionals.<br>
                            • Advocacy campaigns addressing women’s rights, gender-based violence, and policy
                            change.<br>
                            • Initiatives encouraging women’s participation in local governance, politics, and community
                            decision-making.
                        </div>
                    </div>
                </div>
            </article>

            <!-- 5 Refugee & Immigrant Integration -->
            <article class="col">
                <div class="grid-card ribbon h-100 d-flex flex-column">
                    <div class="card-top">
                        <div class="icon-bubble">RI</div>
                        <div>
                            <h5 class="mb-0">5. Refugee & Immigrant Integration</h5>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="objective">Facilitate social inclusion and ensure access to essential services for
                            refugees and immigrants.</div>
                        <div class="activities">
                            • Community support programs to help refugees navigate housing, employment, and education
                            systems.<br>
                            • Cultural exchange events promoting mutual understanding between immigrant and host
                            communities.<br>
                            • Assistance in accessing healthcare, legal aid, language courses, and social services.
                        </div>
                    </div>
                </div>
            </article>

        </div>

    </main>

    <?php
include('includes/footer.php');
?>