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
    <title> ANGELS International  | Ethics</title>
    <link rel="icon" type="image/png" href="assets/images/favicon.png">
<style>
  :root{
    --ink:#14243A;
    --ink-soft:#2A3D57;
    --gold:#C89B3C;
    --gold-soft:#E4C77E;
    --sage:#5E8368;
    --sage-soft:#DCE7DE;
    --paper:#F6F5F1;
    --paper-raised:#FFFFFF;
    --slate:#46536B;
    --line:#DEDACC;
  }

  *{box-sizing:border-box;}

  body{
    background:var(--paper);
    color:var(--slate);
    font-family:'Inter', sans-serif;
    line-height:1.7;
  }

  .eyebrow{
    font-family:'IBM Plex Mono', monospace;
    font-size:.72rem;
    font-weight:600;
    letter-spacing:.18em;
    text-transform:uppercase;
  }

  h1, h2, h3, .display-font{
    font-family:'Fraunces', serif;
    color:var(--ink);
  }

  /* ---------- HERO ---------- */
  .hero{
    background:
      radial-gradient(1200px 500px at 85% -10%, rgba(200,155,60,.12), transparent 60%),
      var(--ink);
    color:#EDEFF3;
    padding:5.5rem 0 4.5rem;
    position:relative;
    overflow:hidden;
  }
  .hero::after{
    content:"";
    position:absolute;
    inset:auto -10% -60% auto;
    width:520px;height:520px;
    border:1px solid rgba(228,199,126,.18);
    border-radius:50%;
  }
  .hero .eyebrow{ color:var(--gold-soft); }
  .hero h1{
    color:#fff;
    font-weight:600;
    font-size:clamp(2.2rem, 4.5vw, 3.4rem);
    letter-spacing:-.01em;
    max-width:14ch;
  }
  .hero p.lead-copy{
    color:#C7CCD9;
    max-width:58ch;
    font-size:1.05rem;
  }
  .hero-rule{
    width:64px; height:3px; background:var(--gold);
    margin:1.4rem 0 1.6rem;
  }

  /* ---------- SPINE / ACCOUNTABILITY CHAIN ---------- */
  .spine-section{ padding:5rem 0 2rem; position:relative; }
  .spine-intro{ max-width:62ch; }

  .chain{
    position:relative;
    margin-top:3.5rem;
  }
  .chain::before{
    content:"";
    position:absolute;
    left:29px;
    top:14px;
    bottom:14px;
    width:2px;
    background:linear-gradient(to bottom, var(--gold), var(--sage) 40%, var(--ink-soft) 100%);
    opacity:.55;
  }
  @media (max-width:767.98px){
    .chain::before{ left:21px; }
  }

  .tier{
    position:relative;
    display:flex;
    gap:1.75rem;
    padding-bottom:2.75rem;
  }
  .tier:last-child{ padding-bottom:0; }

  .tier-node{
    flex:none;
    width:60px; height:60px;
    border-radius:50%;
    background:var(--paper-raised);
    border:2px solid var(--line);
    display:flex; align-items:center; justify-content:center;
    font-family:'Fraunces', serif;
    font-weight:600;
    font-size:1.05rem;
    color:var(--ink);
    z-index:2;
    box-shadow:0 4px 14px rgba(20,36,58,.06);
  }
  @media (max-width:767.98px){
    .tier-node{ width:44px; height:44px; font-size:.85rem; }
    .tier{ gap:1rem; }
  }

  .tier[data-tone="gold"] .tier-node{ border-color:var(--gold); color:var(--ink); }
  .tier[data-tone="sage"] .tier-node{ border-color:var(--sage); color:var(--ink); }
  .tier[data-tone="ink"]  .tier-node{ border-color:var(--ink-soft); }

  .tier-card{
    background:var(--paper-raised);
    border:1px solid var(--line);
    border-radius:14px;
    padding:1.9rem 2rem;
    flex:1;
    box-shadow:0 10px 30px -18px rgba(20,36,58,.18);
  }
  @media (max-width:575.98px){
    .tier-card{ padding:1.35rem 1.35rem; }
  }

  .tier-card .eyebrow{ color:var(--gold); }
  .tier[data-tone="sage"] .tier-card .eyebrow{ color:var(--sage); }
  .tier[data-tone="ink"] .tier-card .eyebrow{ color:var(--ink-soft); }

  .tier-card h3{
    font-size:1.35rem;
    font-weight:600;
    margin:.25rem 0 .75rem;
  }

  .tier-card p{ margin-bottom:0; font-size:.98rem; }

  /* responsibilities list */
  .resp-list{
    list-style:none; padding:0; margin:1.1rem 0 0;
    display:grid; gap:.55rem;
  }
  .resp-list li{
    display:flex; gap:.65rem; align-items:flex-start;
    font-size:.94rem;
  }
  .resp-list li::before{
    content:"";
    flex:none;
    width:7px; height:7px;
    margin-top:.5rem;
    border-radius:50%;
    background:var(--gold);
  }

  /* gender composition bar */
  .composition{ margin-top:1.5rem; }
  .composition-bar{
    display:flex;
    height:10px;
    border-radius:6px;
    overflow:hidden;
    border:1px solid var(--line);
  }
  .composition-bar .female{ background:var(--sage); width:60%; }
  .composition-bar .male{ background:var(--gold); width:40%; }
  .composition-legend{
    display:flex; gap:1.5rem; margin-top:.6rem;
    font-family:'IBM Plex Mono', monospace; font-size:.78rem; color:var(--slate);
  }
  .composition-legend span{ display:flex; align-items:center; gap:.4rem; }
  .dot{ width:8px; height:8px; border-radius:50%; display:inline-block; }

  /* chips */
  .chip-row{ display:flex; flex-wrap:wrap; gap:.5rem; margin-top:1.1rem; }
  .chip{
    font-family:'IBM Plex Mono', monospace;
    font-size:.74rem;
    letter-spacing:.02em;
    padding:.35rem .7rem;
    border-radius:20px;
    background:var(--sage-soft);
    color:#2F4A38;
    border:1px solid rgba(94,131,104,.25);
  }
  .tier[data-tone="ink"] .chip{
    background:#EDEEF2; color:var(--ink-soft); border-color:#D6D9E2;
  }

  /* ---------- ASSEMBLY BANNER ---------- */
  .assembly-note{
    background:var(--ink);
    color:#D9DCE4;
    border-radius:14px;
    padding:1.6rem 1.9rem;
    margin-top:3.2rem;
    font-size:.95rem;
    border-left:3px solid var(--gold);
  }
  .assembly-note strong{ color:#fff; }

  footer{
    padding:3rem 0 2.5rem;
    border-top:1px solid var(--line);
    margin-top:4rem;
    font-size:.85rem;
    color:#7B8598;
  }
</style>
</head>

<body>
    <?php
    $current_page = "about";
    include('includes/navbar.php');
?>

    <div class="page-title-area title-bg-one">
        <div class="d-table">
            <div class="d-table-cell">
                <div class="container">
                    <div class="title-content">
                        <h2>Organizational Structure</h2>
                        <ul>
                            <li>
                                <a href="index">Home</a>
                            </li>
                            <li>
                                <span>Organizational Structure</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

  <!-- HERO -->


  <!-- CHAIN OF GOVERNANCE -->
  <section class="spine-section">
    <div class="container" style="max-width:960px;">
      <div class="spine-intro">
        <div class="eyebrow" style="color:var(--sage);">The Chain of Accountability</div>
        <h2 class="mt-2" style="font-size:1.9rem;">From annual oversight to daily delivery</h2>
        <p class="mt-2 mb-0">Authority and accountability flow through four tiers, each with a distinct
          role in guiding, governing, managing, and delivering the mission.</p>
      </div>

      <div class="chain">

        <!-- Tier 1: General Assembly -->
        <div class="tier" data-tone="gold">
          <div class="tier-node">01</div>
          <div class="tier-card">
            <div class="eyebrow">Convenes Annually</div>
            <h3>General Assembly <span style="font-weight:400; color:var(--slate); font-size:1rem;">— Advisory Meeting</span></h3>
            <p>Brings together the Board of Directors and Executive Leadership to review organizational
              progress, discuss strategic priorities, and support long-term planning. The annual meeting
              covers performance, financial reports, and future program directions, with any governance
              actions taken in accordance with the Bylaws and applicable U.S. nonprofit laws.</p>
          </div>
        </div>

        <!-- Tier 2: Board of Directors -->
        <div class="tier" data-tone="sage">
          <div class="tier-node">02</div>
          <div class="tier-card">
            <div class="eyebrow">Governs</div>
            <h3>Board of Directors</h3>
            <p>The governing body of ANGELS International, providing strategic leadership, policy
              oversight, fiduciary responsibility, and organizational accountability — composed of
              five volunteer directors with diverse professional backgrounds.</p>

            <ul class="resp-list">
              <li>Establishing the organization's strategic vision and policies</li>
              <li>Ensuring legal, ethical, and financial compliance</li>
              <li>Approving annual budgets and major organizational decisions</li>
              <li>Providing oversight of risk management and organizational performance</li>
              <li>Appointing, supporting, and evaluating the Executive Director</li>
            </ul>

            <div class="composition">
              <div class="eyebrow" style="color:var(--slate); font-weight:600;">Board Composition — 5 Directors</div>
              <div class="composition-bar mt-2">
                <div class="female"></div>
                <div class="male"></div>
              </div>
              <div class="composition-legend">
                <span><span class="dot" style="background:var(--sage);"></span>60% Female</span>
                <span><span class="dot" style="background:var(--gold);"></span>40% Male</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Tier 3: Executive Leadership -->
        <div class="tier" data-tone="ink">
          <div class="tier-node">03</div>
          <div class="tier-card">
            <div class="eyebrow">Manages</div>
            <h3>Executive Leadership Team</h3>
            <p>Led by the Executive Director, the team is responsible for day-to-day management and
              administration — working closely with the Board of Directors to implement the strategic
              plan and achieve the mission effectively and efficiently.</p>

            <div class="chip-row">
              <span class="chip">Program Implementation</span>
              <span class="chip">Financial Management</span>
              <span class="chip">Human Resources</span>
              <span class="chip">Partnerships</span>
              <span class="chip">Fundraising</span>
              <span class="chip">Grant Management</span>
              <span class="chip">Operations</span>
            </div>
          </div>
        </div>

        <!-- Tier 4: Staff & Volunteers -->
        <div class="tier" data-tone="gold">
          <div class="tier-node">04</div>
          <div class="tier-card">
            <div class="eyebrow">Delivers</div>
            <h3>Staff &amp; Volunteers</h3>
            <p>Programs are delivered through a dedicated team of employees, consultants, and
              volunteers bringing expertise across:</p>
            <div class="chip-row">
              <span class="chip">Education</span>
              <span class="chip">Humanitarian Assistance</span>
              <span class="chip">Workforce Development</span>
              <span class="chip">Refugee Integration</span>
              <span class="chip">Women's Empowerment</span>
              <span class="chip">Community Development</span>
            </div>
            <p class="mt-3 mb-0" style="font-size:.9rem; color:var(--slate);">
              United by a shared commitment to diversity, professionalism, integrity, and accountability
              in every aspect of the work.
            </p>
          </div>
        </div>

      </div>

      <div class="assembly-note">
        <strong>Independent &amp; accountable.</strong> ANGELS International is governed by an
        independent Board of Directors, with all governance actions taken in accordance with the
        organization's Bylaws and applicable U.S. federal and state nonprofit laws.
      </div>
    </div>
  </section>



<!-- =============================================================
 =================================================================== -->
    <?php
include('includes/footer.php');
?>