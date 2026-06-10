<?php
$targetDate = new DateTime('2026-06-30 08:00:00', new DateTimeZone('Asia/Manila'));
$now = new DateTime('now', new DateTimeZone('Asia/Manila'));
$diff = $targetDate->getTimestamp() - $now->getTimestamp();
$days  = max(0, floor($diff / 86400));
$hours = max(0, floor(($diff % 86400) / 3600));
$mins  = max(0, floor(($diff % 3600) / 60));
$secs  = max(0, $diff % 60);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>About Us – eResources Day 2026 | UP College of Engineering Libraries</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Exo+2:wght@300;400;600;700;800;900&family=Merriweather:ital,wght@0,300;0,400;0,700;1,300&family=Share+Tech+Mono&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="css/style.css" />
  <link rel="stylesheet" href="css/chatbot.css" />
   <link rel="icon" type="image/png" href="img/logo3.png"/>

  <style>
  
  .act-intro {
    background: linear-gradient(135deg, #fff 0%, #eef4ff 100%);
    color: #262626;
    padding: 5rem 1.5rem;
    position: relative;
    overflow: hidden;
  }
  .act-intro::before {
    content: '';
    position: absolute; top: 0; left: 0; right: 0;
    height: 4px;
background: linear-gradient(90deg, #901335, #fdba25, #901335);
    background-size: 200% 100%;
    animation: borderFlow 4s linear infinite;
  }
  .act-intro::after {
    content: '';
    position: absolute; bottom: -60px; right: -60px;
    width: 260px; height: 260px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(0,200,224,0.12) 0%, transparent 70%);
    pointer-events: none;
  }
  .act-intro-inner {
    max-width: 880px;
    margin: 0 auto;
  }
  .act-intro-tag {
    font-family: Arial, sans-serif;
    font-size: 0.7rem;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    color: #0a6080;
    display: inline-block;
    border: 1px solid rgba(0,150,180,0.3);
    padding: 0.25rem 0.9rem;
    border-radius: 50px;
    margin-bottom: 1rem;
  }
  .act-intro-title {
    font-family: Arial, sans-serif;
    font-size: clamp(1.6rem, 4vw, 2.2rem);
    font-weight: 900;
    color: #00573f;
    margin-bottom: 1.2rem;
    line-height: 1.2;
  }
  .act-intro-title span { color: #00a0be; }
  .act-intro-body {
    font-size: 0.97rem;
    line-height: 2;
    color: #262626;
    text-align: justify;
  }
  .act-intro-body strong { color: #0a3580; }

  .act-days-bar {
    display: flex;
    flex-wrap: wrap;
    gap: 1rem;
    margin-top: 2rem;
  }
  .act-day-pill {
    display: flex;
    align-items: center;
    gap: 0.6rem;
    background: rgba(0,160,190,0.08);
    border: 1px solid rgba(0,160,190,0.25);
    border-radius: 50px;
    padding: 0.5rem 1.2rem;
    font-family: Arial, sans-serif;
    font-size: 0.8rem;
    font-weight: 700;
    color: #262626;
    transition: all 0.3s;
  }
  .act-day-pill:hover {
    background: rgba(0,160,190,0.15);
    border-color: rgba(0,160,190,0.5);
    transform: translateY(-2px);
  }
  .act-day-pill .pill-dot {
    width: 8px; height: 8px;
    border-radius: 50%;
    background: #00a0be;
    animation: pillPulse 2s ease-in-out infinite;
  }
  .act-day-pill:nth-child(2) .pill-dot { background: #f5a623; animation-delay: 0.3s; }
  .act-day-pill:nth-child(3) .pill-dot { background: #00c8e0; animation-delay: 0.6s; }
  @keyframes pillPulse {
    0%,100% { transform: scale(1); opacity: 1; }
    50% { transform: scale(1.4); opacity: 0.6; }
  }

  
  .act-section {
    background: var(--navy2);
    padding: 6rem 1.5rem;
    position: relative;
    overflow: hidden;
  }
  .act-section::before {
    content: '';
    position: absolute; top: 0; left: 0; right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--cyan), var(--gold), var(--cyan));
    background-size: 200% 100%;
    animation: borderFlow 4s linear infinite;
  }

  .act-orb {
    position: absolute;
    border-radius: 50%;
    pointer-events: none;
    animation: orbPulse 8s ease-in-out infinite alternate;
  }
  .act-orb-1 {
    width: 500px; height: 500px;
    top: -200px; right: -150px;
    background: radial-gradient(circle, rgba(0,200,224,0.05) 0%, transparent 70%);
  }
  .act-orb-2 {
    width: 400px; height: 400px;
    bottom: -100px; left: -100px;
    background: radial-gradient(circle, rgba(245,166,35,0.06) 0%, transparent 70%);
    animation-delay: 3s;
  }


  .act-section-header {
    text-align: center;
    margin-bottom: 4rem;
  }
  .act-section-tag {
    font-family: Arial, sans-serif;
    font-size: 0.7rem;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    color: var(--gold);
    border: 1px solid rgba(245,166,35,0.3);
    padding: 0.25rem 0.9rem;
    border-radius: 50px;
    display: inline-block;
    margin-bottom: 0.8rem;
    position: relative;
    overflow: hidden;
  }
  .act-section-tag::before {
    content: '';
    position: absolute; inset: 0;
    background: linear-gradient(90deg, transparent, rgba(245,166,35,0.12), transparent);
    animation: tagShimmer 2.5s linear infinite;
  }

 
  .act-cards-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 2rem;
    max-width: 1100px;
    margin: 0 auto;
  }

  .act-card {
    position: relative;
    background: rgba(13, 22, 40, 0.7);
    border: 1px solid rgba(0,200,224,0.12);
    border-radius: 18px;
    padding: 2.2rem;
    overflow: hidden;
    cursor: default;
    transition: transform 0.35s cubic-bezier(.25,.8,.25,1),
                border-color 0.35s,
                box-shadow 0.35s;
    animation: cardReveal 0.6s ease both;
    backdrop-filter: blur(6px);
  }
  .act-card:nth-child(1) { animation-delay: 0.05s; }
  .act-card:nth-child(2) { animation-delay: 0.15s; }
  .act-card:nth-child(3) { animation-delay: 0.25s; }
  .act-card:nth-child(4) { animation-delay: 0.35s; }

  @keyframes cardReveal {
    from { opacity: 0; transform: translateY(36px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  .act-card:hover {
    transform: translateY(-8px);
    border-color: var(--cyan);
    box-shadow: 0 0 50px rgba(0,200,224,0.12), 0 20px 60px rgba(0,0,0,0.5);
  }

 
  .act-card::before {
    content: '';
    position: absolute; top: 0; left: 0; right: 0;
    height: 3px;
    border-radius: 18px 18px 0 0;
    background: linear-gradient(90deg, var(--card-accent-a), var(--card-accent-b));
    transform: scaleX(0);
    transition: transform 0.4s ease;
    transform-origin: left;
  }
  .act-card:hover::before { transform: scaleX(1); }

  .act-card.card-mini  { --card-accent-a: #00c8e0; --card-accent-b: #0070ff; }
  .act-card.card-fellow{ --card-accent-a: #f5a623; --card-accent-b: #ffd36e; }
  .act-card.card-pres  { --card-accent-a: #00e5ff; --card-accent-b: #00c8e0; }
  .act-card.card-lfc   { --card-accent-a: #f5a623; --card-accent-b: #00c8e0; }


  .act-card-scan {
    position: absolute;
    top: -100%; left: 0; width: 100%; height: 40%;
    background: linear-gradient(to bottom,
      transparent 0%,
      rgba(0,200,224,0.04) 50%,
      transparent 100%);
    pointer-events: none;
    z-index: 0;
  }
  .act-card:hover .act-card-scan {
    animation: scanDown 1.6s linear infinite;
  }
  @keyframes scanDown {
    from { top: -40%; }
    to   { top: 130%; }
  }

  
  .act-corner {
    position: absolute;
    width: 14px; height: 14px;
    border-color: var(--cyan);
    border-style: solid;
    opacity: 0;
    z-index: 5;
    transition: opacity 0.3s, transform 0.3s;
  }
  .act-corner.tl { top: 8px;  left: 8px;  border-width: 2px 0 0 2px; transform: translate(-4px,-4px); }
  .act-corner.tr { top: 8px;  right: 8px; border-width: 2px 2px 0 0; transform: translate(4px,-4px); }
  .act-corner.bl { bottom: 8px; left: 8px;  border-width: 0 0 2px 2px; transform: translate(-4px,4px); }
  .act-corner.br { bottom: 8px; right: 8px; border-width: 0 2px 2px 0; transform: translate(4px,4px); }
  .act-card:hover .act-corner { opacity: 1; transform: translate(0,0); }

 
  .act-card-inner { position: relative; z-index: 2; }

  .act-card-icon {
    font-size: 2.4rem;
    margin-bottom: 1rem;
    display: block;
    line-height: 1;
    filter: drop-shadow(0 0 12px rgba(0,200,224,0.3));
    transition: transform 0.3s;
  }
  .act-card:hover .act-card-icon { transform: scale(1.12) rotate(-3deg); }

  .act-card-day {
    font-family: Arial, sans-serif;
    font-size: 0.65rem;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    color: var(--cyan);
    margin-bottom: 0.4rem;
    display: block;
  }
  .act-card.card-fellow .act-card-day,
  .act-card.card-lfc    .act-card-day { color: var(--gold); }

  .act-card-title {
    font-family: Arial, sans-serif;
    font-size: 1.18rem;
    font-weight: 800;
    color: var(--white);
    margin-bottom: 0.3rem;
    line-height: 1.25;
  }
  .act-card-subtitle {
    font-family: Arial, sans-serif;
    font-size: 0.72rem;
    color: var(--cyan);
    margin-bottom: 1rem;
    line-height: 1.4;
    opacity: 0.85;
  }
  .act-card.card-fellow .act-card-subtitle { color: var(--gold); }

  .act-card-body {
    font-size: 0.875rem;
    line-height: 1.85;
    color: var(--muted);
    transition: color 0.3s;
  }
  .act-card:hover .act-card-body { color: rgba(232,240,255,0.8); }

  .act-card-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    margin-top: 1.2rem;
  }
  .act-tag {
    font-family: Arial, sans-serif;
    font-size: 0.68rem;
    font-weight: 700;
    letter-spacing: 0.04em;
    padding: 0.25rem 0.75rem;
    border-radius: 50px;
    border: 1px solid rgba(0,200,224,0.2);
    color: rgba(0,200,224,0.7);
    background: rgba(0,200,224,0.05);
    transition: all 0.3s;
  }
  .act-tag.gold {
    border-color: rgba(245,166,35,0.2);
    color: rgba(245,166,35,0.7);
    background: rgba(245,166,35,0.05);
  }
  .act-card:hover .act-tag { border-color: rgba(0,200,224,0.4); color: var(--cyan); }
  .act-card:hover .act-tag.gold { border-color: rgba(245,166,35,0.4); color: var(--gold); }

  
  .act-detail-strip {
    background: var(--navy3);
    padding: 5rem 1.5rem;
    position: relative;
    overflow: hidden;
  }
  .act-detail-strip::before {
    content: '';
    position: absolute; top: 0; left: 0; right: 0;
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(0,200,224,0.3), transparent);
  }
  .act-detail-strip::after {
    content: '';
    position: absolute; bottom: 0; left: 0; right: 0;
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(245,166,35,0.3), transparent);
  }

  .act-detail-inner {
    max-width: 1100px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 340px 1fr;
    gap: 4rem;
    align-items: start;
  }

  
  .act-detail-visual {
    position: sticky;
    top: 100px;
  }
  .act-timeline {
    position: relative;
    padding-left: 1.5rem;
  }
  .act-timeline::before {
    content: '';
    position: absolute; top: 0; left: 0;
    width: 2px; height: 100%;
    background: linear-gradient(to bottom, var(--cyan), var(--gold), rgba(0,200,224,0.2));
  }

  .act-tl-item {
    position: relative;
    padding: 0 0 2.5rem 1.5rem;
    cursor: pointer;
    transition: opacity 0.3s;
  }
  .act-tl-item.faded { opacity: 0.35; }

  
  .act-tl-dot {
    position: absolute;
    left: -1.5rem;
    top: 3px;
    width: 12px; height: 12px;
    border-radius: 50%;
    background: var(--cyan);
    border: 2px solid var(--navy3);
    box-shadow: 0 0 12px rgba(0,200,224,0.6);
    transform: translateX(-5px);
    transition: transform 0.3s, background 0.3s;
  }
  .act-tl-item.day2 .act-tl-dot { background: var(--gold); box-shadow: 0 0 12px rgba(245,166,35,0.6); }
  .act-tl-item.day3 .act-tl-dot { background: var(--cyan2); }

  .act-tl-item.active .act-tl-dot { transform: translateX(-5px) scale(1.4); }
  .act-tl-item.active.faded { opacity: 1; }

  .act-tl-label {
    font-family: Arial, sans-serif;
    font-size: 0.62rem;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: var(--cyan);
    margin-bottom: 0.2rem;
    display: block;
  }
  .act-tl-item.day2 .act-tl-label { color: var(--gold); }
  .act-tl-item.day3 .act-tl-label { color: var(--cyan2); }

  .act-tl-name {
    font-family: Arial, sans-serif;
    font-size: 0.95rem;
    font-weight: 700;
    color: var(--white);
    line-height: 1.3;
  }
  .act-tl-time {
    font-family: Arial, sans-serif;
    font-size: 0.68rem;
    color: var(--muted);
    margin-top: 0.2rem;
  }


  .act-detail-panels {
    position: relative;
  }

  .act-detail-panel {
    display: none;
    animation: panelFade 0.4s ease;
  }
  .act-detail-panel.active { display: block; }

  @keyframes panelFade {
    from { opacity: 0; transform: translateY(16px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  .adp-eyebrow {
    font-family: Arial, sans-serif;
    font-size: 0.65rem;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    margin-bottom: 0.5rem;
    display: block;
  }
  .adp-eyebrow.cyan { color: var(--cyan); }
  .adp-eyebrow.gold { color: var(--gold); }

  .adp-title {
    font-family: Arial, sans-serif;
    font-size: clamp(1.4rem, 3vw, 2rem);
    font-weight: 900;
    color: var(--white);
    margin-bottom: 0.4rem;
    line-height: 1.2;
  }
  .adp-title span { color: var(--cyan); }
  .adp-title span.gold { color: var(--gold); }

  .adp-sub {
    font-family: Arial, sans-serif;
    font-size: 0.75rem;
    color: var(--cyan);
    margin-bottom: 1.6rem;
    opacity: 0.8;
  }

  .adp-body {
    font-size: 0.9rem;
    line-height: 1.95;
    color: rgba(200,220,240,0.75);
    margin-bottom: 1.5rem;
  }
  .adp-body + .adp-body { margin-top: -0.5rem; }

  .adp-highlight {
    background: rgba(0,200,224,0.06);
    border-left: 3px solid var(--cyan);
    border-radius: 0 10px 10px 0;
    padding: 1rem 1.4rem;
    margin: 1.5rem 0;
    font-size: 0.88rem;
    line-height: 1.9;
    color: rgba(220,240,255,0.85);
    position: relative;
    overflow: hidden;
  }
  .adp-highlight.gold-hl {
    background: rgba(245,166,35,0.06);
    border-left-color: var(--gold);
  }
  .adp-highlight::before {
    content: '';
    position: absolute; top: 0; left: 0; bottom: 0; width: 100%;
    background: linear-gradient(90deg, rgba(0,200,224,0.04), transparent);
    pointer-events: none;
  }
  .adp-highlight.gold-hl::before {
    background: linear-gradient(90deg, rgba(245,166,35,0.04), transparent);
  }

  .adp-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 0.8rem;
    margin-top: 1.8rem;
  }
  .adp-meta-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-family: Arial, sans-serif;
    font-size: 0.78rem;
    font-weight: 600;
    color: var(--muted);
    background: rgba(13,22,40,0.6);
    border: 1px solid rgba(0,200,224,0.12);
    border-radius: 8px;
    padding: 0.5rem 0.9rem;
  }
  .adp-meta-item .mi-icon { font-size: 1rem; }
  .adp-meta-item .mi-label { color: var(--white); }

 
  @media (max-width: 900px) {
    .act-cards-grid { grid-template-columns: 1fr; }
    .act-detail-inner { grid-template-columns: 1fr; gap: 2.5rem; }
    .act-detail-visual { position: static; }
    .act-timeline { display: flex; flex-wrap: wrap; gap: 0; padding-left: 0; }
    .act-timeline::before { display: none; }
    .act-tl-item { padding: 0.5rem 0 0.5rem 0; flex: 1 1 auto; min-width: 140px; border-left: 3px solid rgba(0,200,224,0.15); padding-left: 1rem; }
    .act-tl-item.day2 { border-left-color: rgba(245,166,35,0.15); }
    .act-tl-dot { display: none; }
  }
  @media (max-width: 580px) {
    .act-day-pill { font-size: 0.73rem; padding: 0.4rem 0.9rem; }
    .act-card { padding: 1.6rem; }
    .act-cards-grid { gap: 1.2rem; }
    .act-detail-strip { padding: 3.5rem 1.5rem; }
  }
  </style>
</head>
<body>


<header class="navbar" id="navbar">
  <div class="nav-inner">
    <div class="nav-logos">
      <a href="index.php"><img src="img/logo5.png" alt="Logo 5" class="nav-logo nav-logo-wide"></a>
    </div>
    <button class="hamburger" id="hamburger" aria-label="Toggle menu" aria-expanded="false">
      <span></span><span></span><span></span>
    </button>
    <nav class="nav-links" id="navLinks">
      <a href="index.php">Home</a>
      <a href="aboutus.php" class="nav-active">About</a>
      <a href="program.php">Program</a>
      <a href="speakers.php" >Guest Speakers</a>
      <a href="venue.php">Venue</a>
      <a href="partners.php">Partners</a>
      <a href="contact.php">Contact Us</a>
      <a href="invitation.php">Invitation</a>
    </nav>
  </div>
</header>


<section class="page-banner page-banner--activities" id="top">
  <div class="page-banner-bg"></div>
  <div class="page-banner-scan"></div>
  <canvas class="page-banner-canvas" id="bannerCanvas"></canvas>
  <div class="page-banner-spotlight" id="bannerSpot"></div>
  <h1 class="page-banner-title">
    <span class="title-word">About</span>
    <span class="title-bar"></span>
  </h1>
</section>

<section class="about-timeline-section" id="about">
  <div class="abt-wrap">

    
    <div class="abt-left">
      <div class="abt-nav-card">
        <p class="abt-nav-hint">CLICK TO EXPLORE</p>
        <div class="abt-timeline-list">

          <div class="abt-tl-item active" data-panel="panel-overview">
            <div class="abt-tl-line"></div>
            <div class="abt-tl-dot dot-green"></div>
            <div class="abt-tl-text">
             
              <span class="abt-tl-name">eResources Day</span>
          
            </div>
          </div>

          <div class="abt-tl-item" data-panel="panel-miniconf">
            <div class="abt-tl-line"></div>
            <div class="abt-tl-dot dot-gold"></div>
            <div class="abt-tl-text">
          
              <span class="abt-tl-name">Mini-Conference</span>
             
            </div>
          </div>

          <div class="abt-tl-item" data-panel="panel-fellowship">
            <div class="abt-tl-line"></div>
            <div class="abt-tl-dot dot-gold"></div>
            <div class="abt-tl-text">
             
              <span class="abt-tl-name">Fellowship Hour</span>

            </div>
          </div>

          <div class="abt-tl-item" data-panel="panel-lfc">
            <div class="abt-tl-line"></div>
            <div class="abt-tl-dot dot-gold"></div>
            <div class="abt-tl-text">
               <span class="abt-tl-name">Library Faculty Committee</span>
             
            </div>
          </div>

        </div>
      </div>
    </div>

   
    <div class="abt-right">

      
      <div class="abt-panel active" id="panel-overview">
        
        <h3 class="abt-panel-title"><span>eResources Day Overview</span></h3>
        <p class="abt-panel-body">In its continuing commitment to support learning, instruction, and research, the UP Diliman College of Engineering (COE) Library has reimagined its traditional resources event in response to the increasing demand for digital access and enhanced support for online learning.</p>
        <div class="abt-panel-quote">
          Originally conceived in the spirit of a book fair that showcased newly published print materials and library acquisitions, the initiative has evolved into <strong>"eResources Day"</strong> — reflecting the significant transformation of academic libraries from print-centered repositories into dynamic gateways to digital information.
        </div>
        <p class="abt-panel-body">More than a showcase of information products and services, eResources Day serves as an annual strategic platform for resource evaluation, collaboration, and professional exchange. The College, through the Library Faculty Committee (LFC), systematically reviews and assesses electronic library resources for potential acquisition, subscription, or renewal — ensuring that the Library's collections remain relevant, accessible, and responsive to the curricular, instructional, and research needs of its community.</p>
        <p class="abt-panel-body">The event also provides a valuable opportunity for local and international library partners, publishers, and database providers to present their latest products, innovations, and solutions through product demonstrations, consultations, and discussions.</p>
       
      </div>

     
      <div class="abt-panel" id="panel-miniconf">
        
        <h3 class="abt-panel-title"> <span class="gold">The AI &amp; Open Access Paradox:</span></h3>
        <p class="abt-panel-sub">Navigating Complexity in Teaching and Learning</p>
        <p class="abt-panel-body">This year's eResources Day will feature a mini-conference themed <em>"The AI and Open Access Paradox: Navigating Complexity in Teaching and Learning,"</em> bringing together a range of global perspectives on the evolving roles of artificial intelligence and open access in education.</p>
        <div class="abt-panel-quote gold-quote">
          The conference will explore how AI is being embedded in curricula, pedagogy, and research practices, while also examining how open access initiatives are transforming the creation, dissemination, and accessibility of knowledge — critically discussing the opportunities, challenges, and broader implications for equity, academic integrity, and informed teaching and learning.
        </div>
        <p class="abt-panel-body">Talks on eResources management and open science — including licensing, transformative agreements, and related topics — will also be featured during the mini-conference.</p>
        
      </div>

      
      <div class="abt-panel" id="panel-fellowship">

        <h3 class="abt-panel-title"><span>Fellowship Hour</span></h3>
        <p class="abt-panel-body">Following the mini-conference, a cocktail-style <strong>Fellowship Hour</strong> will be held, offering participants an informal setting to connect, exchange insights, and further strengthen partnerships with local and international library resource providers.</p>
        <div class="abt-panel-quote">
          This gathering provides a relaxed, collegial environment where COE faculty, librarians, and library partners can engage in candid conversations about digital learning, resource needs, and the future of academic libraries — over tea, wine, and cheese.
        </div>
        <p class="abt-panel-body">The Fellowship Hour is a valued tradition of eResources Day, recognizing that meaningful collaboration often happens beyond formal sessions — in the spaces where ideas are shared freely and relationships are deepened.</p>

        <div class="fellowship-img-wrap">
          <img src="img/invitation.png" alt="The Learning Commons — Fellowship Hour Venue" class="fellowship-img" />
          
        </div>
        
      </div>

      <div class="abt-panel" id="panel-lfc">
        
        <h3 class="abt-panel-title"><span class="gold">The Library Faculty Committee</span></h3>
        <p class="abt-panel-body">To ensure a strong engineering collection in support of the academic and research needs of COE stakeholders, UP EnggLib actively maintains close ties and works hand-in-hand with the COE faculty through the <strong>Library Faculty Committee (LFC)</strong>.</p>
        <div class="abt-panel-quote gold-quote">
          The LFC acts as the coordinating body between the Library and the Faculty, endorses all purchases of library materials for approval of the department chair, and controls the allocation of the Library Fund. The committee is composed of a faculty representative from each department, institute, or program — with a faculty chairperson and the Head Librarian as co-chairperson.
        </div>
        <p class="abt-panel-body">LFC representatives have the following specific responsibilities:</p>
        <ul class="abt-panel-list">
          <li>Act as the coordinating body between the Library and the Faculty; coordinate programs related to collection development.</li>
          <li>Endorse the acquisition of library materials charged against the Library Fund with the consent of the Institute Director/Department Chair.</li>
          <li>Manage and control the allocation of Library Funds; recommend purchases for the approval of the Dean.</li>
          <li>Facilitate the selection of electronic and print resources within the Institute/Department to support curriculum, information, and research needs.</li>
          <li>Attend LFC meetings every semester and participate in the annual planning workshop and Resources Day.</li>
        </ul>

        <p class="abt-panel-body" style="margin-top:1.8rem;">The Library Faculty Committee Members, as of Academic Year 2025–2026, are as follows:</p>
        <div class="lfc-members-table">
          <div class="lfc-row lfc-header">
            <span class="lfc-col-no"></span>
            <span class="lfc-col-name">Name</span>
            <span class="lfc-col-role">Role / Department</span>
          </div>
          <div class="lfc-row"><span class="lfc-col-no"></span><span class="lfc-col-name">Dr. Louis Angelo M. Danao</span><span class="lfc-col-role lfc-role-chair">Chair</span></div>
          <div class="lfc-row"><span class="lfc-col-no"></span><span class="lfc-col-name">Ms. Sharon Maria S. Esposo-Betan</span><span class="lfc-col-role lfc-role-cochair">Co-chair</span></div>
          <div class="lfc-row"><span class="lfc-col-no"></span><span class="lfc-col-name">Dr. Rhandley D. Cajote</span><span class="lfc-col-role">Representative, AI</span></div>
          <div class="lfc-row "><span class="lfc-col-no"></span><span class="lfc-col-name">Dr. Charlimagne M. Montealegre</span><span class="lfc-col-role">Representative, <a href="https://dche.coe.upd.edu.ph/" target="_blank" class="lfc-dept-link" onclick="event.stopPropagation()">DChE</a> <span class="lfc-link-icon">↗</span></span></div>
          <div class="lfc-row " onclick="window.open('https://dcs.upd.edu.ph/','_blank')"><span class="lfc-col-no"></span><span class="lfc-col-name">Dr. Francis George C. Cabarle</span><span class="lfc-col-role">Representative, <a href="https://dcs.upd.edu.ph/" target="_blank" class="lfc-dept-link" onclick="event.stopPropagation()">DCS</a> <span class="lfc-link-icon">↗</span></span></div>
          <div class="lfc-row " onclick="window.open('https://home.dge.upd.edu.ph/','_blank')"><span class="lfc-col-no"></span><span class="lfc-col-name">Asst. Prof. Jommer M. Medina</span><span class="lfc-col-role">Representative, <a href="https://home.dge.upd.edu.ph/" target="_blank" class="lfc-dept-link" onclick="event.stopPropagation()">DGE</a> <span class="lfc-link-icon">↗</span></span></div>
          <div class="lfc-row " onclick="window.open('https://ieor.engg.upd.edu.ph/','_blank')"><span class="lfc-col-no"></span><span class="lfc-col-name">Asst. Prof. Jude Vito C. Agapito</span><span class="lfc-col-role">Representative, <a href="https://ieor.engg.upd.edu.ph/" target="_blank" class="lfc-dept-link" onclick="event.stopPropagation()">DIEOR</a> <span class="lfc-link-icon">↗</span></span></div>
          <div class="lfc-row " onclick="window.open('https://dme.sites.upd.edu.ph/','_blank')"><span class="lfc-col-no"></span><span class="lfc-col-name">Dr. Job Immanuel B. Encarnacion</span><span class="lfc-col-role">Representative, <a href="https://dme.sites.upd.edu.ph/" target="_blank" class="lfc-dept-link" onclick="event.stopPropagation()">DME</a> <span class="lfc-link-icon">↗</span></span></div>
          <div class="lfc-row " onclick="window.open('https://dmmme.coe.upd.edu.ph/','_blank')"><span class="lfc-col-no"></span><span class="lfc-col-name">Dr. Rogel Jan B. Butalid</span><span class="lfc-col-role">Representative, <a href="https://dmmme.coe.upd.edu.ph/" target="_blank" class="lfc-dept-link" onclick="event.stopPropagation()">DMMME</a> <span class="lfc-link-icon">↗</span></span></div>
          <div class="lfc-row " onclick="window.open('https://eee.upd.edu.ph/','_blank')"><span class="lfc-col-no"></span><span class="lfc-col-name">Dr. Michael Angelo A. Pedrasa</span><span class="lfc-col-role">Representative, <a href="https://eee.upd.edu.ph/" target="_blank" class="lfc-dept-link" onclick="event.stopPropagation()">EEEI</a> <span class="lfc-link-icon">↗</span></span></div>
          <div class="lfc-row " onclick="window.open('https://energy.engg.upd.edu.ph/','_blank')"><span class="lfc-col-no"></span><span class="lfc-col-name">Dr. Binoe E. Abuan</span><span class="lfc-col-role">Representative, <a href="https://energy.engg.upd.edu.ph/" target="_blank" class="lfc-dept-link" onclick="event.stopPropagation()">EgyE</a> <span class="lfc-link-icon">↗</span></span></div>
          <div class="lfc-row " onclick="window.open('https://ieor.engg.upd.edu.ph/academics/undergraduate-programs/','_blank')"><span class="lfc-col-no"></span><span class="lfc-col-name">Dr. Giancarlo P. Ventura</span><span class="lfc-col-role">Representative, <a href="https://ieor.engg.upd.edu.ph/academics/undergraduate-programs/" target="_blank" class="lfc-dept-link" onclick="event.stopPropagation()">ES</a> <span class="lfc-link-icon">↗</span></span></div>
          <div class="lfc-row " onclick="window.open('https://www.upenergygroup.com/','_blank')"><span class="lfc-col-no"></span><span class="lfc-col-name">Dr. Bryan G. Alamani</span><span class="lfc-col-role">Representative, <a href="https://www.upenergygroup.com/" target="_blank" class="lfc-dept-link" onclick="event.stopPropagation()">EnE</a> <span class="lfc-link-icon">↗</span></span></div>
          <div class="lfc-row " onclick="window.open('https://ice.upd.edu.ph/','_blank')"><span class="lfc-col-no"></span><span class="lfc-col-name">Asst. Prof. Lestelle V. Torio-Kaimo</span><span class="lfc-col-role">Representative, <a href="https://ice.upd.edu.ph/" target="_blank" class="lfc-dept-link" onclick="event.stopPropagation()">ICE</a> <span class="lfc-link-icon">↗</span></span></div>
        </div>

        <style>
        .lfc-members-table {
          margin: 0.8rem 0 1.5rem;
          border-radius: 12px;
          overflow: hidden;
          border: 1px solid rgba(255,132,0,0.2);
          font-family: Arial, sans-serif;
          font-size: 0.875rem;
        }
        .lfc-row {
          display: grid;
          grid-template-columns: 36px 1fr 1fr;
          align-items: center;
          padding: 0.65rem 1rem;
          border-bottom: 1px solid rgba(0,0,0,0.06);
          transition: background 0.2s;
        }
        .lfc-row:last-child { border-bottom: none; }
        .lfc-row:not(.lfc-header):hover { background: rgba(255,132,0,0.05); }
        .lfc-header {
          background: white;
          color: #262626;
          font-weight: 700;
          font-size: 0.72rem;
          letter-spacing: 0.1em;
          text-transform: uppercase;
        }
        .lfc-row:not(.lfc-header):nth-child(even) { background: rgba(0,0,0,0.02); }
        .lfc-row:not(.lfc-header):nth-child(even):hover { background: rgba(255,132,0,0.05); }
        .lfc-col-no { color: #aaa; font-size: 0.78rem; font-weight: 600; }
        .lfc-header .lfc-col-no { color: #ff8400; }
        .lfc-col-name { color: #262626; font-weight: 600; }
        .lfc-col-role { color: #555; font-size: 0.82rem; }
        .lfc-role-chair { color: #555; font-weight: normal; }
        .lfc-role-cochair { color: #555; font-weight: normal; }
        .lfc-row--link {
          cursor: pointer;
        }
        .lfc-row--link:hover {
          background: rgba(255,132,0,0.07) !important;
        }
        .lfc-row--link:hover .lfc-col-name {
          color: #ff8400;
          text-decoration: underline;
          text-underline-offset: 3px;
        }
        .lfc-link-icon {
          display: inline-block;
          font-size: 0.7rem;
          color: #ff8400;
          opacity: 0;
          margin-left: 4px;
          transition: opacity 0.2s, transform 0.2s;
          vertical-align: middle;
        }
        .lfc-dept-link {
          color: #ff8400;
          font-weight: 700;
          text-decoration: underline;
          text-underline-offset: 2px;
        }
        .lfc-dept-link:hover {
          color: #e06b00;
        }
        .lfc-row--link:hover .lfc-link-icon {
          opacity: 1;
          transform: translate(2px, -2px);
        }
        @media (max-width: 580px) {
          .lfc-row { grid-template-columns: 28px 1fr; }
          .lfc-col-role { grid-column: 2; font-size: 0.75rem; color: #888; padding-top: 0.1rem; }
          .lfc-col-name { grid-column: 2; }
          .lfc-row { padding: 0.5rem 0.8rem; row-gap: 0.05rem; }
        }
        </style>
       
      </div>

    </div>
  </div>
</section>

<style>
.about-timeline-section {
  background: White;
  padding: 5rem 2rem 6rem;
  position: relative;
  overflow: hidden;
}
.about-timeline-section::before {
  content: '';
  position: absolute; inset: 0;
  background-image: radial-gradient(rgba(253,186,37,0.055) 1px, transparent 1px);
  background-size: 34px 34px;
  pointer-events: none;
}


.about-timeline-section::before {
  content: '';
  position: absolute; top: 0; left: 0; right: 0;
  height: 4px;
   background: linear-gradient(90deg, #901335, #fdba25, #901335);
  background-size: 200% 100%;
  animation: borderFlow 4s linear infinite;
}

.abt-wrap {
  max-width: 1120px;
  margin: 0 auto;
  display: grid;
  grid-template-columns: 340px 1fr;
  gap: 3.5rem;
  align-items: start;
  position: relative;
  z-index: 1;
}
.abt-nav-card {
  background: #ffffff;
  border-radius: 20px;
  padding: 2.2rem 1.8rem 2rem;
  box-shadow: 0 20px 60px rgba(0,0,0,0.25);
  position: sticky;
  top: 100px;
}
.abt-nav-hint {
  font-family: 'Exo 2', Arial, sans-serif;
  font-size: 0.80rem;
  letter-spacing: 0.2em;
  text-transform: uppercase;
  color:  #262626;
  font-weight: 700;
  margin: 0 0 0.8rem;
}
.abt-nav-heading {
  font-family: 'Exo 2', Arial, sans-serif;
  font-size: 1.25rem;
  font-weight: 900;
  color: #262626;
  margin: 0 0 1.8rem;
  line-height: 1.25;
}
.abt-timeline-list { display: flex; flex-direction: column; gap: 0; }
.abt-tl-item {
  display: grid;
  grid-template-columns: 16px 14px 1fr;
  gap: 0 0.7rem;
  cursor: pointer;
  padding: 0.4rem 0.5rem 1.5rem 0;
  transition: opacity 0.25s;
}
.abt-tl-item:last-child { padding-bottom: 0; }
.abt-tl-item:not(.active) { opacity: 0.38; }
.abt-tl-item:not(.active):hover { opacity: 0.65; }
.abt-tl-line {
  grid-column: 1; grid-row: 1 / 99;
  width: 2px;
  background: linear-gradient(to bottom, #ff8400, #ff8400, rgba(239, 181, 33, 0.15));
  border-radius: 2px;
  margin: 4px auto 0;
}
.abt-tl-item:last-child .abt-tl-line { background: transparent; }
.abt-tl-dot {
  grid-column: 2; grid-row: 1;
  width: 13px; height: 13px;
  border-radius: 50%;
  border: 2px solid #fff;
  margin-top: 3px;
  transition: transform 0.25s;
  flex-shrink: 0;
}
.dot-green { background: #ff8400; box-shadow: 0 0 0 2px #ff8400, 0 0 10px #ff8400; }
.dot-gold  { background: #ff8400; box-shadow: 0 0 0 2px #ff8400, 0 0 10px #ff8400; }
.dot-cyan  { background: #ff8400; box-shadow: 0 0 0 2px #ff8400, 0 0 10px r#ff8400; }
.abt-tl-item.active .abt-tl-dot { transform: scale(1.4); }
.abt-tl-item.active .abt-tl-name { color: #ff8400; }
.abt-tl-item.active .abt-tl-eyebrow { color: #ff8400 !important; }
.abt-tl-text { grid-column: 3; grid-row: 1; display: flex; flex-direction: column; gap: 0.1rem; }
.abt-tl-eyebrow { font-family: 'Exo 2', Arial, sans-serif; font-size: 0.59rem; letter-spacing: 0.14em; text-transform: uppercase; font-weight: 700; display: block; }
.abt-tl-eyebrow.cyan { color: #ff8400; }
.abt-tl-eyebrow.gold { color: #ff8400; }
.abt-tl-name { font-family: 'Exo 2', Arial, sans-serif; font-size: 0.9rem; font-weight: 800; color: #262626; line-height: 1.3; }
.abt-tl-sub { font-family: Arial, sans-serif; font-size: 0.7rem; color: #666; line-height: 1.4; }

.abt-right { position: relative; }
.abt-panel { display: none; animation: abtPanelIn 0.38s ease; }
.abt-panel.active { display: block; }
@keyframes abtPanelIn { from { opacity: 0; transform: translateY(18px); } to { opacity: 1; transform: translateY(0); } }

.abt-panel-eyebrow { font-family: 'Exo 2', Arial, sans-serif; font-size: 0.62rem; letter-spacing: 0.2em; text-transform: uppercase; font-weight: 700; display: block; margin-bottom: 0.5rem; }
.abt-panel-eyebrow.cyan { color: #ff8400; }
.abt-panel-eyebrow.gold { color: #ff8400; }
.abt-panel-title { font-family: 'Exo 2', Arial, sans-serif; font-size: clamp(1.6rem, 3vw, 2.4rem); font-weight: 900; color: #262626; line-height: 1.15; margin: 0 0 0.4rem; }
.abt-panel-title span { color: #ff8400; }
.abt-panel-title span.gold { color: #ff8400; }
.abt-panel-sub { font-family: Arial, sans-serif; font-size: 1.32rem; color: #ff8400; margin: 0 0 1.4rem; }
.abt-panel-body { font-family: Arial, sans-serif; font-size: 0.92rem; line-height: 1.95; color: #262626; margin-bottom: 1.1rem; text-align: justify; }
.abt-panel-quote { background: #262626; border-left: 3px solid #ff8400; border-radius: 0 10px 10px 0; padding: 1rem 1.4rem; margin: 1.2rem 0 1.3rem; font-family: Arial, sans-serif; font-size: 0.88rem; line-height: 1.9; color: rgba(220,240,255,0.85); }
.abt-panel-quote.gold-quote { background: #262626; border-left-color: #ff8400; }
.abt-panel-list { font-family: Arial, sans-serif; font-size: 0.88rem; color: #262626; line-height: 1.85; padding-left: 1.3rem; margin: 0.5rem 0 1.2rem; display: flex; flex-direction: column; gap: 0.5rem; }
.abt-panel-tags { display: flex; flex-wrap: wrap; gap: 0.6rem; margin-top: 1.6rem; }
.abt-tag { font-family: 'Exo 2', Arial, sans-serif; font-size: 0.75rem; font-weight: 600; padding: 0.35rem 1rem; border-radius: 50px; border: 1px solid #262626; color: #ff8400; background: rgba(126,207,223,0.06); transition: all 0.2s; }
.abt-tag.gold-tag { border-color: #262626; color: #ff8400; background: #262626; }

.fellowship-img-wrap {
  margin-top: 1.8rem;
  border-radius: 14px;
  overflow: hidden;
  border: 1.5px solid rgba(255,132,0,0.2);
  box-shadow: 0 6px 28px rgba(0,0,0,0.1);
}
.fellowship-img {
  width: 100%;
  height: auto;
  display: block;
  transition: transform 0.45s ease;
}
.fellowship-img-wrap:hover .fellowship-img {
  transform: scale(1.03);
}
.fellowship-img-caption {
  background: #f7f7f7;
  border-top: 1px solid rgba(255,132,0,0.15);
  padding: 0.6rem 1rem;
  font-family: Arial, sans-serif;
  font-size: 0.75rem;
  color: #666;
  margin: 0;
  text-align: center;
  font-style: italic;
}

@media (max-width: 900px) {
  .abt-wrap { grid-template-columns: 1fr; gap: 2rem; }
  .abt-nav-card { position: static; }
  .abt-timeline-list { flex-direction: row; flex-wrap: wrap; gap: 0.5rem; }
  .abt-tl-item { padding: 0.55rem 0.9rem; border: 1.5px solid rgba(0,87,63,0.15); border-radius: 10px; background: #fff; grid-template-columns: 1fr; }
  .abt-tl-line, .abt-tl-dot { display: none; }
  .abt-tl-text { grid-column: 1; }
}
@media (max-width: 580px) {
  .about-timeline-section { padding: 3rem 1.2rem 4rem; }
  .abt-panel-title { font-size: 1.5rem; }
}
</style>

<script>
(function () {
  const items = document.querySelectorAll('.abt-tl-item');
  const panels = document.querySelectorAll('.abt-panel');
  function activate(item) {
    items.forEach(i => i.classList.remove('active'));
    panels.forEach(p => p.classList.remove('active'));
    item.classList.add('active');
    const panel = document.getElementById(item.dataset.panel);
    if (panel) panel.classList.add('active');
  }
  let idx = 0;
  let timer = setInterval(() => { idx = (idx + 1) % items.length; activate(items[idx]); }, 7000);
  items.forEach(item => item.addEventListener('click', () => {
    clearInterval(timer);
    idx = Array.from(items).indexOf(item);
    activate(item);
    timer = setInterval(() => { idx = (idx + 1) % items.length; activate(items[idx]); }, 7000);
  }));
})();
</script>









<footer class="site-footer">
  <div class="footer-inner">
    <div class="footer-social-icons">
      <a href="https://www.engglib.upd.edu.ph/home.php" target="_blank" aria-label="Website">
        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M12 2C6.477 2 2 6.477 2 12s4.477 10 10 10 10-4.477 10-10S17.523 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.22.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z"/></svg>
      </a>
      <a href="https://www.facebook.com/enggLib/" target="_blank" aria-label="Facebook">
        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
      </a>
      <a href="https://www.instagram.com/engglib/" target="_blank" aria-label="Instagram">
        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
      </a>
    </div>
    <p>© 2026 UP College of Engineering Libraries</p>
  </div>
</footer>

<script src="js/app.js"></script>

<script>
(function () {
  const items  = document.querySelectorAll('.act-tl-item');
  const panels = document.querySelectorAll('.act-detail-panel');

  function activate(item) {
    const panelId = item.dataset.panel;

  
    items.forEach(i => {
      i.classList.remove('active');
      i.classList.add('faded');
    });
    item.classList.add('active');
    item.classList.remove('faded');

  
    panels.forEach(p => p.classList.remove('active'));
    const target = document.getElementById(panelId);
    if (target) target.classList.add('active');
  }

  items.forEach(item => {
    item.addEventListener('click', () => activate(item));
  });

 
  let autoTimer;
  let currentIdx = 0;

  function autoCycle() {
    currentIdx = (currentIdx + 1) % items.length;
    activate(items[currentIdx]);
  }

  function startAuto() {
    autoTimer = setInterval(autoCycle, 6000);
  }
  function stopAuto() {
    clearInterval(autoTimer);
  }

  startAuto();

  
  items.forEach(item => {
    item.addEventListener('click', () => {
      stopAuto();
      currentIdx = Array.from(items).indexOf(item);
     
      clearTimeout(window._actResumeTimer);
      window._actResumeTimer = setTimeout(startAuto, 12000);
    });
  });
})();



</script>


<div id="chatbot-container">
  <div id="chatbox">
    <div id="chat-header">Engglib</div>
    <div id="chat-content"></div>
    <div id="quick-replies"></div>

  </div>


   
    <div class="fab-item" id="chatbot-fab-wrap">
      <span class="fab-label">FAQs</span>
      <button id="chat-toggle" title="Chat with EngiBot" class="penguin-toggle">
        <img src="img/engilib.png" alt="Chat with EngiBot" />
      </button>
    </div>
  </div>
</div>
<script src="js/banner.js"></script>
<script src="js/chatbot.js"></script>


</body>
</html>