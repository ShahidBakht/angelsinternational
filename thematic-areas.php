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
    <link rel="stylesheet" href="assets/css/thematic.css">

    <link rel="stylesheet" href="assets/css/responsive.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="stylesheet" href="assets/css/theme-dark.css">
    <title> ANGELS International  | Thematic Sectors</title>
    <link rel="icon" type="image/png" href="assets/images/favicon.png">

  
<style>
  :root{
    --ink:#1c2b28;
    --paper:#f2f2f2;
    --panel:#ffffff;
    --moss:#151f43;
    --moss-deep:#151f43;
    --clay:#151f43;
    --line:#151f43;
    --muted:#6b6459;
  }

  *{box-sizing:border-box;}

  body{
    background:var(--paper);
    color:var(--ink);
    font-family:'Noto Naskh Arabic','Inter',sans-serif;
    -webkit-font-smoothing:antialiased;
  }

  .mono{
    font-family:'Space Mono',monospace;
    letter-spacing:0.02em;
  }

  /* ===== HERO ===== */
  .hero{
    background:var(--moss-deep);
    color:var(--paper);
    position:relative;
    overflow:hidden;
    padding:5.5rem 0 4rem;
    border-bottom:6px solid var(--clay);
  }
  .hero::before{
    content:"";
    position:absolute;
    inset:0;
    background-image:
      repeating-linear-gradient(0deg, rgba(246,243,236,0.045) 0px, rgba(246,243,236,0.045) 1px, transparent 1px, transparent 42px),
      repeating-linear-gradient(90deg, rgba(246,243,236,0.045) 0px, rgba(246,243,236,0.045) 1px, transparent 1px, transparent 42px);
    pointer-events:none;
  }
  .hero-eyebrow{
    font-family:'Space Mono',monospace;
    font-size:0.78rem;
    letter-spacing:0.28em;
    text-transform:uppercase;
    color:#d8c9a3;
    border:1px solid rgba(216,201,163,0.4);
    padding:0.35rem 0.9rem;
    border-radius:2px;
    display:inline-block;
  }
  .hero h1{
    font-weight:700;
    font-size:clamp(2.1rem, 4vw, 3.4rem);
    line-height:1.35;
    margin:1.4rem 0 1rem;
  }
  .hero p.lead-text{
    color:#cfd9d3;
    font-size:1.15rem;
    max-width:640px;
    line-height:2;
  }
  .hero-stats{
    display:flex;
    gap:0;
    margin-top:2.8rem;
    border-top:1px solid rgba(246,243,236,0.18);
    padding-top:1.5rem;
    flex-wrap:wrap;
  }
  .hstat{
    padding-left:2.5rem;
    margin-left:2.5rem;
    border-left:1px solid rgba(246,243,236,0.18);
  }
  .hstat:last-child{border-left:none;}
  .hstat .num{
    font-family:'Space Mono',monospace;
    font-size:2.1rem;
    font-weight:700;
    color:var(--clay);
    line-height:1;
  }
  .hstat .label{
    font-size:0.85rem;
    color:#b8c4bd;
    margin-top:0.4rem;
  }

  /* ===== NAV INDEX STRIP ===== */
  .index-strip{
    background:var(--panel);
    border-bottom:1px solid var(--line);
    position:sticky;
    top:0;
    z-index:50;
    box-shadow:0 2px 12px rgba(28,43,40,0.05);
  }
  .index-strip .scroller{
    display:flex;
    overflow-x:auto;
    scrollbar-width:none;
    gap:0.4rem;
    padding:0.9rem 0;
  }
  .index-strip .scroller::-webkit-scrollbar{display:none;}
  .index-chip{
    font-family:'Space Mono',monospace;
    font-size:0.78rem;
    white-space:nowrap;
    color:var(--muted);
    background:var(--paper);
    border:1px solid var(--line);
    padding:0.45rem 0.9rem;
    border-radius:20px;
    text-decoration:none;
    transition:all .2s ease;
    flex-shrink:0;
  }
  .index-chip:hover{
    background:var(--moss);
    color:#fff;
    border-color:var(--moss);
  }
  .index-chip b{
    color:var(--clay);
    margin-left:0.35rem;
  }
  .index-chip:hover b{color:#f0d9c2;}

  /* ===== SECTIONS ===== */
  .catalog{
    padding:4rem 0 6rem;
  }
  .pillar{
    background:var(--panel);
    border:1px solid var(--line);
    border-radius:4px;
    margin-bottom:2.2rem;
    overflow:hidden;
    scroll-margin-top:90px;
    transition:box-shadow .25s ease, transform .25s ease;
  }
  .pillar:hover{
    box-shadow:0 14px 34px rgba(28,43,40,0.09);
  }
  .pillar-head{
    display:flex;
    align-items:center;
    gap:1.4rem;
    padding:1.6rem 2rem;
    border-bottom:1px dashed var(--line);
    background:linear-gradient(90deg, rgba(47,93,80,0.035), transparent 60%);
  }
  .pillar-num{
    font-family:'Space Mono',monospace;
    font-size:2.3rem;
    font-weight:700;
    color:var(--moss);
    min-width:64px;
    line-height:1;
    opacity:0.9;
  }
  .pillar-title{
    font-weight:700;
    font-size:1.5rem;
    color:var(--moss-deep);
    margin:0;
  }
  .pillar-count{
    margin-right:auto;
    font-family:'Space Mono',monospace;
    font-size:0.75rem;
    color:var(--muted);
    background:var(--paper);
    border:1px solid var(--line);
    padding:0.3rem 0.75rem;
    border-radius:20px;
  }
  .pillar-body{
    padding:1.6rem 2rem 2rem;
  }
  .tag-grid{
    display:flex;
    flex-wrap:wrap;
    gap:0.7rem;
  }
  .tag-item{
    position:relative;
    padding:0.6rem 1.1rem 0.6rem 1rem;
    background:var(--paper);
    border:1px solid var(--line);
    border-right:3px solid var(--clay);
    border-radius:3px;
    font-size:0.95rem;
    color:var(--ink);
    transition:all .2s ease;
    cursor:default;
  }
  .tag-item:hover{
    background:var(--moss);
    color:#fff;
    border-right-color:#f0d9c2;
    transform:translateY(-2px);
  }

  /* ===== FOOTER ===== */
  .site-footer{
    background:var(--moss-deep);
    color:#cfd9d3;
    padding:2.6rem 0;
    text-align:center;
    font-size:0.9rem;
  }
  .site-footer .mono{
    color:#8fa89d;
    font-size:0.78rem;
  }

  @media (max-width: 768px){
    .hero{padding:3.5rem 0 2.5rem;}
    .hstat{padding-left:1.4rem;margin-left:1.4rem;}
    .pillar-head{padding:1.2rem 1.3rem;gap:0.9rem;}
    .pillar-num{font-size:1.7rem;min-width:44px;}
    .pillar-title{font-size:1.15rem;}
    .pillar-body{padding:1.2rem 1.3rem 1.5rem;}
    .pillar-count{margin-right:0;order:3;width:100%;margin-top:0.5rem;}
    .pillar-head{flex-wrap:wrap;}
  }

  @media (prefers-reduced-motion: reduce){
    .pillar, .tag-item, .index-chip{transition:none;}
  }

  a.index-chip:focus-visible, .tag-item:focus-visible{
    outline:2px solid var(--clay);
    outline-offset:2px;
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
                        <h2>Thematic Areas</h2>
                        <ul>
                            <li>
                                <a href="index">Home</a>
                            </li>
                            <li>
                                <span>Thematic Areas </span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>




<!-- STICKY INDEX -->
<nav class="index-strip">
  <div class="container">
    <div class="scroller" id="chipRow"></div>
  </div>
</nav>

<!-- CATALOG -->
<main class="catalog">
  <div class="container" id="catalogRoot"></div>
</main>

<script>
const data = [
  {t:"Education and Capacity Building ", items:["Basic Education ","Digital Literacy","English Language Training","Professional Development","Scholarship Preparation","Leadership Development"]},
  {t:"Livelihoods and Economic Empowerment ", items:["Workforce Development","Vocational Skills Training","Entrepreneurship ","Financial Literacy ","Employment Readines","Job Placement Support"]},
  {t:"Women and Girls Empowerment ", items:["Leadership Programs","Gender Equality","Economic Empowerment","Civic Participation","Mentorship ","Protection and Inclusion "]},
  {t:"Youth Development ", items:["Life Skills","Career Development","Civic Engagemen","Innovation","Volunteerism","Leadership"]},
  {t:"Refugee, Migrant, and Immigrant Integration ", items:["Case Management","Resettlement Support","Social Integration","Community Orientation","Legal Referral","Cultural Integration"]},
  {t:"Humanitarian Assistance and Emergency Response ", items:["Emergency Relief","Recovery and Resilience","Disaster Risk Reduction","Emergency Preparedness","Humanitarian Coordination"]},
  {t:"Health and Psychosocial Support ", items:["Mental Health and Psychosocial Support (MHPSS) ","Community Health Education","Well-being Programs","Disability Inclusion"]},
  {t:"Human Rights, Protection, and Social Inclusion ", items:["Protection Programming","Child Protection","Gender-Based Violence Prevention","Safeguarding","Accountability to Affected Populations (AAP) "]},
  {t:"Governance and Civil Society Strengthening ", items:["Organizational Capacity Development","Community Leadership","Good Governance","Citizen Participation","Local Partnership Strengthening"]},
  {t:"Research, Innovation, and Knowledge Management", items:["Assessments","Research Studies","Monitoring, Evaluation, Accountability and Learning (MEAL)","Data Analysis","Policy Research","Knowledge Sharing "]},
  {t:"Climate Resilience and Environmental Sustainability ", items:["Climate Adaptation","Environmental Awareness","Sustainable Community Development","Green Livelihoods"]},
  {t:"Digital Transformation and Technology", items:["Digital Skills","Online Learning","Information Technology Training","Artificial Intelligence Awareness","Cyber Safety"]}
];

const root = document.getElementById('catalogRoot');
const chipRow = document.getElementById('chipRow');

data.forEach((pillar, i) => {
  const num = String(i+1).padStart(2,'0');
  const id = 'pillar-' + (i+1);

  const chip = document.createElement('a');
  chip.href = '#' + id;
  chip.className = 'index-chip';
  chip.innerHTML = `<b>${num}</b>${pillar.t}`;
  chipRow.appendChild(chip);

  const section = document.createElement('div');
  section.className = 'pillar';
  section.id = id;
  section.innerHTML = `
    <div class="pillar-head">
      <div class="pillar-num mono">${num}</div>
      <h2 class="pillar-title">${pillar.t}</h2>
    </div>
    <div class="pillar-body">
      <div class="tag-grid">
        ${pillar.items.map(it => `<span class="tag-item">${it}</span>`).join('')}
      </div>
    </div>
  `;
  root.appendChild(section);
});
</script>

</body>



    
    <?php
include('includes/footer.php');
?>