<?php

require_once 'db_config.php';

$reg_success  = false;
$reg_error    = '';
$reg_ref      = '';
$form_data    = [];  

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $fullname    = trim($_POST['fullname']    ?? '');
    $affiliation = trim($_POST['affiliation'] ?? '');
    $designation = trim($_POST['designation'] ?? '');
    $email       = trim($_POST['email']       ?? '');
    $contactno   = trim($_POST['contactno']   ?? '');

    $form_data = compact('fullname','affiliation','designation','email','contactno');

    $errors = [];
    if ($fullname    === '') $errors[] = 'Full name is required.';
    if ($affiliation === '') $errors[] = 'Affiliation/Company Name is required.';
    if ($designation === '') $errors[] = 'Designation/Position is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'A valid company email address is required.';
    if ($contactno   === '') $errors[] = 'Contact number is required.';

    if (empty($errors)) {
        $db   = getDB();
        $stmt = $db->prepare(
            "INSERT INTO registrations (fullname, affiliation, designation, email, contactno)
             VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->bind_param('sssss', $fullname, $affiliation, $designation, $email, $contactno);

        if ($stmt->execute()) {
            $insert_id   = $stmt->insert_id;
            $reg_ref     = 'ERD-2026-' . str_pad($insert_id, 4, '0', STR_PAD_LEFT);
            $reg_success = true;
        } else {
            $reg_error = 'Database error. Please try again later.';
        }

        $stmt->close();
        $db->close();
    } else {
        $reg_error = implode(' ', $errors);
    }
}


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
  <title>eResources Day 2026</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Exo+2:wght@300;400;600;700;800;900&family=Merriweather:ital,wght@0,300;0,400;0,700;1,300&family=Share+Tech+Mono&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="css/style.css" />
  <link rel="stylesheet" href="css/chatbot.css" />
   <link rel="icon" type="image/png" href="img/logo3.png" />

  <style>


  .reg-section, .reg-section * {
    font-family: Arial, sans-serif !important;
  }


  .reg-section {
    background: #ffffff;
    padding: 6rem 1.5rem 7rem;
    position: relative;
    overflow: hidden;
    min-height: 80vh;
  }
  .reg-section::before {
    content: '';
    position: absolute; top: 0; left: 0; right: 0;
    height: 4px;
    background: linear-gradient(90deg, #ff8400, #fdba25, #ff8400);
    background-size: 200% 100%;
    animation: borderFlow 4s linear infinite;
  }


  .reg-orb {
    position: absolute;
    border-radius: 50%;
    pointer-events: none;
    animation: orbPulse 8s ease-in-out infinite alternate;
  }
  .reg-orb-1 {
    width: 600px; height: 600px;
    top: -200px; right: -180px;
    background: radial-gradient(circle, rgba(255,132,0,0.05) 0%, transparent 70%);
  }
  .reg-orb-2 {
    width: 420px; height: 420px;
    bottom: -80px; left: -120px;
    background: radial-gradient(circle, rgba(253,186,37,0.06) 0%, transparent 70%);
    animation-delay: 3.5s;
  }

  
  .reg-grid-bg {
    position: absolute; inset: 0;
    background-image: radial-gradient(rgba(255,132,0,0.05) 1px, transparent 1px);
    background-size: 40px 40px;
    pointer-events: none;
    opacity: 0.5;
  }

  
  .reg-inner {
    max-width: 860px;
    margin: 0 auto;
    display: flex;
    flex-direction: column;
    align-items: stretch;
    position: relative;
    z-index: 2;
  }
  .reg-info {
    display: none;
  }


  .reg-info-tag {
    font-size: 0.66rem;
    letter-spacing: 0.22em;
    text-transform: uppercase;
    color: #fdba25;
    border: 1px solid #ff8400;;
    padding: 0.28rem 0.9rem;
    border-radius: 50px;
    display: inline-block;
    margin-bottom: 1.1rem;
    position: relative; overflow: hidden;
    font-weight: 700;
  }
  .reg-info-tag::before {
    content: '';
    position: absolute; inset: 0;
    background: linear-gradient(90deg, transparent, #ff8400;, transparent);
    animation: tagShimmer 2.5s linear infinite;
  }

  .reg-info-title {
    font-size: clamp(1.7rem, 3.5vw, 2.3rem);
    font-weight: 900;
    color: #ff8400;
    line-height: 1.15;
    margin-bottom: 0.5rem;
  }
  .reg-info-title span { color: #262626; }

  .reg-info-sub {
    font-size: 0.78rem;
    color: #ff8400;
    margin-bottom: 1.6rem;
    font-weight: 700;
    line-height: 1.5;
  }

  .reg-info-desc {
    font-size: 0.87rem;
    line-height: 1.95;
    color: #212529;
    margin-bottom: 2rem;
  }


  .reg-details {
    display: flex;
    flex-direction: column;
    gap: 0.85rem;
    margin-bottom: 2rem;
  }
  .reg-detail-item {
    display: flex;
    align-items: flex-start;
    gap: 0.85rem;
    background: #ff8400;
    border: 1px solid rgba(255,132,0,0.12);
    border-radius: 12px;
    padding: 0.85rem 1.1rem;
    transition: border-color 0.3s, background 0.3s, transform 0.3s;
    cursor: default;
  }
  .reg-detail-item:hover {
    border-color: #ff8400;;
    background: rgba(253,186,37,0.05);
    transform: translateX(4px);
  }
  .reg-detail-icon {
    font-size: 1.3rem;
    line-height: 1;
    flex-shrink: 0;
    margin-top: 1px;
  }
  .reg-detail-text {
    display: flex;
    flex-direction: column;
    gap: 0.1rem;
  }
  .reg-detail-label {
    font-size: 0.6rem;
    letter-spacing: 0.16em;
    text-transform: uppercase;
    color: #ff84005;
    font-weight: 700;
    opacity: 0.85;
  }
  .reg-detail-val {
    font-size: 0.85rem;
    font-weight: 700;
    color: #212529;
  }


  .reg-steps {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.4rem;
    margin-top: 2rem;
  }
  .reg-step {
    display: flex;
    align-items: center;
    gap: 0.4rem;
    font-size: 0.62rem;
    color: #ff8400;
    letter-spacing: 0.08em;
    font-weight: 600;
    transition: color 0.3s;
  }
  .reg-step.active { color: #ff8400; font-weight: 700; }
  .reg-step-num {
    width: 22px; height: 22px;
    border-radius: 50%;
    border: 1px solid #ff8400;
    display: flex; align-items: center; justify-content: center;
    font-size: 0.58rem;
    font-weight: 700;
    transition: background 0.3s, border-color 0.3s;
  }
  .reg-step.active .reg-step-num {
    background: #ff8400;
    border-color: #ff8400;
    color: #ffffff;
    font-weight: 800;
    box-shadow: 0 0 10px rgba(255,132,0,0.35);
  }
  .reg-step.done .reg-step-num {
    background: #ff8400;
    border-color: #ff8400;
    color: #ffffff;
  }
  .reg-step-div {
    flex: 1;
    height: 1px;
    background: #ff8400;
    max-width: 28px;
  }


  .reg-form-card {
    background: #ffffff;
    border: 1.5px solid rgba(255,132,0,0.15);
    border-radius: 22px;
    padding: 3.5rem 4rem;
    position: relative;
    overflow: hidden;
    box-shadow: 0 8px 40px rgba(255,132,0,0.08), 0 2px 12px rgba(0,0,0,0.06);
    animation: cardReveal 0.7s ease both;
  }
  @keyframes cardReveal {
    from { opacity: 0; transform: translateY(40px); }
    to   { opacity: 1; transform: translateY(0); }
  }
  .reg-form-card::before {
    content: '';
    position: absolute; inset: 0;
    border-radius: 22px;
    background: linear-gradient(135deg, rgba(255,132,0,0.03) 0%, transparent 50%, rgba(253,186,37,0.03) 100%);
    pointer-events: none;
  }


  .reg-card-scan {
    position: absolute;
    top: -100%; left: 0; width: 100%; height: 35%;
    background: linear-gradient(to bottom, transparent 0%, rgba(253,186,37,0.03) 50%, transparent 100%);
    animation: scanDown 5s linear infinite;
    pointer-events: none;
    z-index: 0;
  }
  @keyframes scanDown {
    from { top: -35%; }
    to   { top: 130%; }
  }


  .reg-corner {
    position: absolute;
    width: 18px; height: 18px;
    border-color: rgba(255,132,0,0.3);
    border-style: solid;
    z-index: 3;
    transition: border-color 0.4s;
  }
  .reg-corner.tl { top: 10px; left: 10px;  border-width: 2px 0 0 2px; border-radius: 4px 0 0 0; }
  .reg-corner.tr { top: 10px; right: 10px; border-width: 2px 2px 0 0; border-radius: 0 4px 0 0; }
  .reg-corner.bl { bottom: 10px; left: 10px;  border-width: 0 0 2px 2px; border-radius: 0 0 0 4px; }
  .reg-corner.br { bottom: 10px; right: 10px; border-width: 0 2px 2px 0; border-radius: 0 0 4px 0; }
  .reg-form-card:hover .reg-corner { border-color: #fdba25; }


  .reg-form-header {
    margin-bottom: 2.2rem;
    position: relative; z-index: 2;
  }
  .reg-form-header-mono {
    font-size: 0.65rem;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    color: #262626;
    font-weight: 700;
    display: block;
    margin-bottom: 0.4rem;
  }
  .reg-form-header h3 {
    font-size: 1.35rem;
    font-weight: 800;
    color: #ff8400;
    margin-bottom: 0.25rem;
  }
  .reg-form-header p {
    font-size: 0.82rem;
    color: #212529;
    line-height: 1.6;
  }
  .reg-form-divider {
    height: 1px;
    background: linear-gradient(90deg, #ff8400, rgba(255,132,0,0.05));
    margin: 1.4rem 0 2rem;
    border-radius: 1px;
  }


  .reg-form {
    display: flex;
    flex-direction: column;
    gap: 1.3rem;
    position: relative;
    z-index: 2;
  }
  .reg-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1.3rem;
  }
  .reg-field {
    display: flex;
    flex-direction: column;
    gap: 0;
    position: relative;
  }
  .reg-field label {
    font-size: 0.72rem;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: #262626;
    font-weight: 700;
    margin-bottom: 0.5rem;
    display: flex;
    align-items: center;
    gap: 0.4rem;
    transition: color 0.25s;
  }
  .reg-field label .req {
    color: #fdba25;
    font-size: 0.8rem;
    line-height: 1;
  }
  .reg-field:focus-within label {
    color: #ff8400;
  }


  .reg-input-wrap {
    position: relative;
  }
  .reg-input-wrap::before {
    content: '';
    position: absolute;
    left: 0; top: 0; bottom: 0;
    width: 3px;
    background: #fdba25;
    border-radius: 2px 0 0 2px;
    transform: scaleY(0);
    transform-origin: top;
    transition: transform 0.3s ease;
  }
  .reg-field:focus-within .reg-input-wrap::before {
    transform: scaleY(1);
  }


  .reg-field input,
  .reg-field select {
    width: 100%;
    background: #ffffff;
    border: 1.5px solid #dee2e6;
    border-left: none;
    border-radius: 0 10px 10px 0;
    padding: 0.85rem 1.1rem;
    color: #212529;
    font-size: 0.9rem;
    font-weight: 400;
    outline: none;
    transition: border-color 0.25s, background 0.25s, box-shadow 0.25s;
    appearance: none;
    -webkit-appearance: none;
  }
  .reg-field input::placeholder { color: #adb5bd; }
  .reg-field input:focus,
  .reg-field select:focus {
    border-color: #fdba25;
    background: rgba(253,186,37,0.03);
    box-shadow: 0 0 0 3px rgba(253,186,37,0.15), 0 0 16px rgba(253,186,37,0.06);
  }
  .reg-field input.valid {
    border-color: #ff8400;
    background: rgba(0,87,63,0.03);
  }
  .reg-field input.error {
    border-color: #ff8400;
    background: rgba(248,113,113,0.04);
  }

 
  .reg-select-wrap { position: relative; }
  .reg-select-wrap::after {
    content: '▾';
    position: absolute;
    right: 1rem; top: 50%;
    transform: translateY(-50%);
    color: #ff8400;
    font-size: 0.85rem;
    pointer-events: none;
    transition: transform 0.3s;
  }
  .reg-field:focus-within .reg-select-wrap::after {
    transform: translateY(-50%) rotate(180deg);
  }
  .reg-field select option {
    background: #ffffff;
    color: #212529;
  }


  .reg-field-tick {
    position: absolute;
    right: 0.9rem;
    top: 50%;
    transform: translateY(-50%) scale(0);
    color: #ff8400;;
    font-size: 0.85rem;
    transition: transform 0.25s cubic-bezier(.34,1.56,.64,1), opacity 0.25s;
    opacity: 0;
    pointer-events: none;
  }
  .reg-field input.valid ~ .reg-field-tick {
    transform: translateY(-50%) scale(1);
    opacity: 1;
  }


  .reg-field-err {
    font-size: 0.65rem;
    color: #ff8400;
    margin-top: 0.35rem;
    font-weight: 600;
    letter-spacing: 0.03em;
    min-height: 1em;
    display: none;
  }
  .reg-field input.error ~ .reg-field-err { display: block; }


  .reg-progress-wrap {
    margin-bottom: 1.8rem;
    position: relative; z-index: 2;
  }
  .reg-progress-label {
    display: flex;
    justify-content: space-between;
    font-size: 0.65rem;
    letter-spacing: 0.1em;
    color: #212529;
    font-weight: 700;
    margin-bottom: 0.45rem;
    text-transform: uppercase;
  }
  .reg-progress-bar {
    height: 4px;
    background: #ffe6b1;
    border-radius: 3px;
    overflow: hidden;
  }
  .reg-progress-fill {
    height: 100%;
    width: 0%;
    background: linear-gradient(90deg, #fdba25, #ff8400);
    border-radius: 3px;
    transition: width 0.4s ease;
    position: relative;
  }
  .reg-progress-fill::after {
    content: '';
    position: absolute; right: 0; top: 0; bottom: 0;
    width: 30px;
    background: linear-gradient(90deg, transparent, #ff8400;);
    animation: progressShimmer 1.5s linear infinite;
  }
  @keyframes progressShimmer {
    from { opacity: 0; }
    50%  { opacity: 1; }
    to   { opacity: 0; }
  }


  .reg-submit-wrap {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1.2rem;
    margin-top: 0.5rem;
    flex-wrap: wrap;
  }
  .reg-submit {
    display: inline-flex;
    align-items: center;
    gap: 0.6rem;
    padding: 1rem 2.4rem;
    background: #ff8400;
    color: white;
    border: none;
    border-radius: 50px;
    font-weight: 800;
    font-size: 0.92rem;
    cursor: pointer;
    transition: transform 0.25s, box-shadow 0.25s, opacity 0.25s;
    position: relative;
    overflow: hidden;
    letter-spacing: 0.03em;
  }

  .reg-submit:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 36px rgba(253,186,37,0.45);
  }
  .reg-submit:active { transform: translateY(0); }
  .reg-submit:disabled {
    opacity: 0.5;
    cursor: not-allowed;
    transform: none;
    box-shadow: none;
  }
  .reg-submit-arrow {
    display: inline-block;
    transition: transform 0.3s;
    font-style: normal;
  }
  .reg-submit:hover .reg-submit-arrow { transform: translateX(4px); }

  .reg-privacy {
    font-size: 0.62rem;
    color: #262626;
    line-height: 1.7;
    letter-spacing: 0.03em;
    text-align: right;
    margin-left: auto;
  }


  .reg-success {
    display: none;
    flex-direction: column;
    align-items: center;
    text-align: center;
    padding: 3rem 1rem;
    animation: successPop 0.6s cubic-bezier(.34,1.56,.64,1) both;
    position: relative; z-index: 2;
  }
  @keyframes successPop {
    from { opacity: 0; transform: scale(0.85); }
    to   { opacity: 1; transform: scale(1); }
  }
  .reg-success.show { display: flex; }
  .reg-form-content.hidden { display: none; }

  .reg-success-icon {
    width: 80px; height: 80px;
    border-radius: 50%;
    
    border: 2px solid #ff8400;
    display: flex; align-items: center; justify-content: center;
    font-size: 2.2rem;
    margin-bottom: 1.5rem;
   
    
    color: #ff8400;;
  }
  @keyframes iconPulse {
    0%,100% { box-shadow: 0 0 30px rgba(0,87,63,0.15); }
    50% { box-shadow: 0 0 60px rgba(0,87,63,0.3); }
  }
  .reg-success h3 {
    font-size: 1.6rem;
    font-weight: 900;
    color: #ff8400;
    margin-bottom: 0.5rem;
  }
  .reg-success h3 span { color: #ff8400; }
  .reg-success p {
    font-size: 0.88rem;
    color: #212529;
    line-height: 1.8;
    max-width: 340px;
    margin-bottom: 1.5rem;
  }
  .reg-ref {
    font-size: 0.7rem;
    color: #ff8400;
    background: rgba(255,132,0,0.06);
    border: 1px solid rgba(255,132,0,0.2);
    border-radius: 8px;
    padding: 0.6rem 1.2rem;
    font-weight: 700;
    letter-spacing: 0.14em;
    margin-bottom: 1.8rem;
  }
  .reg-back-btn {
    font-size: 0.82rem;
    font-weight: 700;
    color: #262626;
    background: none;
    border: 1.5px solid rgba(253,186,37,0.4);
    border-radius: 50px;
    padding: 0.6rem 1.6rem;
    cursor: pointer;
    transition: border-color 0.3s, background 0.3s;
  }
  .reg-back-btn:hover {
    border-color: #fdba25;
    background: rgba(253,186,37,0.08);
  }

  @media (max-width: 960px) {
    .reg-inner { max-width: 100%; }
    .reg-form-card { padding: 2.5rem 2.5rem; }
  }
  @media (max-width: 580px) {
    .reg-row { grid-template-columns: 1fr; }
    .reg-section { padding: 4rem 1rem 5rem; }
    .reg-form-card { padding: 1.8rem 1.3rem; border-radius: 16px; }
    .reg-submit-wrap { flex-direction: column; align-items: flex-start; gap: 0.8rem; }
    .reg-submit { width: 100%; justify-content: center; }
    .reg-privacy { text-align: left; margin-left: 0; }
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
      <a href="aboutus.php">About</a>
      <a href="program.php">Program</a>
       <a href="speakers.php" >Guest Speakers</a>
      <a href="venue.php" >Venue</a>
      <a href="partners.php" >Partners</a>
      <a href="contact.php">Contact Us</a>
      <a href="invitation.php" class="nav-active">Invitation</a>
    </nav>
  </div>
</header>
<section class="page-banner page-banner--program" id="about">
  <div class="page-banner-bg"></div>
  <div class="page-banner-scan"></div>
  <canvas class="page-banner-canvas" id="bannerCanvas"></canvas>
  <div class="page-banner-spotlight" id="bannerSpot"></div>
  <h1 class="page-banner-title">
    <span class="title-word">Invitation</span>
    <span class="title-bar"></span>
  </h1>
</section>

<section class="reg-section" id="register">
  <div class="reg-orb reg-orb-1"></div>
  <div class="reg-orb reg-orb-2"></div>
  <div class="reg-grid-bg"></div>

  <div class="reg-inner">

    <aside class="reg-info">
      


    </aside>


    <div class="reg-form-card" id="regCard">
      <div class="reg-card-scan"></div>
      <div class="reg-corner tl"></div>
      <div class="reg-corner tr"></div>
      <div class="reg-corner bl"></div>
      <div class="reg-corner br"></div>

  
      <div class="reg-form-content" id="regFormContent">
        <div class="reg-form-header">
          <p>To request a personalized invitation, please complete the form below. Confirmation of your participation will be sent upon verification of your eligibility to participate.
          </p>
        <br>          <h3>Invitation Request</h3>
          <p>All fields marked with <span style="color:#fdba25;font-weight:800;">✦</span> are required. Please provide accurate and complete information.</p>
        </div>

  

        <div class="reg-progress-wrap">
          <div class="reg-progress-label">
            <span>Form Completion</span>
            <span id="progressPct">0%</span>
          </div>
          <div class="reg-progress-bar">
            <div class="reg-progress-fill" id="progressFill"></div>
          </div>
        </div>

        <div class="reg-form-divider"></div>

        <form class="reg-form" id="regForm" method="POST" action="register_ajax.php" novalidate>

          <?php if ($reg_error): ?>
          <div style="
            background: rgba(248,113,113,0.08);
            border: 1px solid rgba(248,113,113,0.3);
            border-radius: 10px;
            padding: 0.85rem 1rem;
            font-family: Arial, sans-serif;
            font-size: 0.75rem;
            color: #dc3545;
            font-weight: 600;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.6rem;
          ">
            <span>⚠</span>
            <span><?= htmlspecialchars($reg_error) ?></span>
          </div>
          <?php endif; ?>

         
          <div class="reg-field" id="field-fullname">
            <label for="fullname">Full Name of Requester <span class="req">✦</span></label>
            <div class="reg-input-wrap">
              <input
                type="text"
                id="fullname"
                name="fullname"
                placeholder="e.g. Dela Cruz, Juan A."
                autocomplete="name"
                value="<?= htmlspecialchars($form_data['fullname'] ?? '') ?>"
                required
              />
              <span class="reg-field-tick">✓</span>
            </div>
            <span class="reg-field-err" id="err-fullname">Please enter your full name.</span>
          </div>

          <div class="reg-row">
    
          <div class="reg-field" id="field-affiliation">
            <label for="affiliation">Affiliation / Company Name <span class="req">✦</span></label>
            <div class="reg-input-wrap">
              <input
                type="text"
                id="affiliation"
                name="affiliation"
                placeholder="Do not abbreviate"
                value="<?= htmlspecialchars($form_data['affiliation'] ?? '') ?>"
                required
              />
              <span class="reg-field-tick">✓</span>
            </div>
            <span class="reg-field-err" id="err-affiliation">Please enter your affiliation or company name.</span>
          </div>

         
          <div class="reg-field" id="field-designation">
            <label for="designation">Designation / Position <span class="req">✦</span></label>
            <div class="reg-input-wrap">
              <input
                type="text"
                id="designation"
                name="designation"
                placeholder="e.g. Professor, Instructor, Sales Manager,"
                value="<?= htmlspecialchars($form_data['designation'] ?? '') ?>"
                required
              />
              <span class="reg-field-tick">✓</span>
            </div>
            <span class="reg-field-err" id="err-designation">Please enter your designation or position.</span>
          </div>

          </div>

          <div class="reg-row">

          <div class="reg-field" id="field-email">
            <label for="email">Company Email <span class="req">✦</span></label>
            <div class="reg-input-wrap">
              <input
                type="email"
                id="email"
                name="email"
                placeholder="Please provide an active email address."
                autocomplete="email"
                value="<?= htmlspecialchars($form_data['email'] ?? '') ?>"
                required
              />
              <span class="reg-field-tick">✓</span>
            </div>
            <span class="reg-field-err" id="err-email">Please enter a valid company email address.</span>
          </div>

        
          <div class="reg-field" id="field-contactno">
            <label for="contactno">Contact No. <span class="req">✦</span></label>
            <div class="reg-input-wrap">
              <input
                type="text"
                id="contactno"
                name="contactno"
                placeholder="e.g. +63 917 123 4567"
                autocomplete="tel"
                value="<?= htmlspecialchars($form_data['contactno'] ?? '') ?>"
                required
              />
              <span class="reg-field-tick">✓</span>
            </div>
            <span class="reg-field-err" id="err-contactno">Please enter your contact number.</span>
          </div>

          </div>

          <div class="reg-submit-wrap">
            <button type="submit" class="reg-submit" id="regSubmitBtn">
              <span>Submit</span>
              <i class="reg-submit-arrow">→</i>
            </button>
            <p class="reg-privacy">
              🔒 Your information is collected solely for<br>
              eResources Day 2026 participation records.
            </p>
          </div>
       
      <div class="reg-steps" id="regSteps">
        <div class="reg-step active" id="step-1">
          <span class="reg-step-num">1</span>
          <span>Fill Form</span>
        </div>
        <div class="reg-step-div"></div>
        <div class="reg-step" id="step-2">
          <span class="reg-step-num">2</span>
          <span>Submit</span>
        </div>
        <div class="reg-step-div"></div>
        <div class="reg-step" id="step-3">
          <span class="reg-step-num">3</span>
          <span>Confirmed</span>
        </div>
      </div>
        </form>
      </div>

    
      <div class="reg-success <?= $reg_success ? 'show' : '' ?>" id="regSuccess">
        <div class="reg-success-icon">✓</div>
        <h3>Invitation Submitted!</span></h3>
        <p>Thank you for registering for eResources Day 2026. A confirmation will be sent to your email address shortly.</p>
        <button class="reg-back-btn" id="regBackBtn">Submit Another</button>
      </div>

    </div>
  </div>

  
</section>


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

<script src="js/chatbot.js"></script>

<script src="js/app.js"></script>
<script src="js/banner.js"></script>

<style>

#regLoadingOverlay {
  display: none;
  position: fixed;
  inset: 0;
  z-index: 9999;
  background: rgba(255,255,255,0.88);
  backdrop-filter: blur(6px);
  -webkit-backdrop-filter: blur(6px);
  align-items: center;
  justify-content: center;
  flex-direction: column;
  gap: 1.6rem;
  font-family: Arial, sans-serif;
}
#regLoadingOverlay.active {
  display: flex;
}
.reg-loader-ring {
  width: 72px;
  height: 72px;
  border-radius: 50%;
  border: 4px solid rgba(255,132,0,0.12);
  border-top-color: #ff8400;
  border-right-color: #fdba25;
  animation: regSpin 0.9s linear infinite;
}
@keyframes regSpin {
  to { transform: rotate(360deg); }
}
.reg-loader-dots {
  display: flex;
  gap: 0.5rem;
}
.reg-loader-dots span {
  width: 8px;
  height: 8px;
  border-radius: 50%;
  background: #ff8400;
  animation: regDotBounce 1.2s ease-in-out infinite;
}
.reg-loader-dots span:nth-child(2) { animation-delay: 0.2s; background: #fdba25; }
.reg-loader-dots span:nth-child(3) { animation-delay: 0.4s; background: #00573f; }
@keyframes regDotBounce {
  0%, 80%, 100% { transform: translateY(0); opacity: 0.5; }
  40%            { transform: translateY(-10px); opacity: 1; }
}
.reg-loader-text {
  font-family: Arial, sans-serif;
  font-size: 0.9rem;
  color: #ff8400;
  font-weight: 700;
  letter-spacing: 0.08em;
  animation: regTextBlink 1.6s ease-in-out infinite;
}
@keyframes regTextBlink {
  0%, 100% { opacity: 1; }
  50%       { opacity: 0.4; }
}

#regAjaxError {
  display: none;
  background: rgba(248,113,113,0.08);
  border: 1px solid rgba(248,113,113,0.3);
  border-radius: 10px;
  padding: 0.85rem 1rem;
  font-family: Arial, sans-serif;
  font-size: 0.75rem;
  color: #dc3545;
  font-weight: 600;
  margin-bottom: 0.5rem;
  align-items: center;
  gap: 0.6rem;
}
#regAjaxError.show { display: flex; }

@keyframes shake {
  0%,100% { transform: translateX(0); }
  18%     { transform: translateX(-8px); }
  36%     { transform: translateX(7px); }
  54%     { transform: translateX(-5px); }
  72%     { transform: translateX(4px); }
  90%     { transform: translateX(-2px); }
}
</style>


<div id="regLoadingOverlay" role="status" aria-live="polite">
  <div class="reg-loader-ring"></div>
  <div class="reg-loader-dots">
    <span></span><span></span><span></span>
  </div>
  <div class="reg-loader-text">Submitting registration…</div>
</div>

<script>
(function () {

  const form        = document.getElementById('regForm');
  const fields      = {
    fullname    : document.getElementById('fullname'),
    affiliation : document.getElementById('affiliation'),
    designation : document.getElementById('designation'),
    email       : document.getElementById('email'),
    contactno   : document.getElementById('contactno'),
  };
  const TOTAL       = Object.keys(fields).length;
  const fill        = document.getElementById('progressFill');
  const pct         = document.getElementById('progressPct');
  const submitBtn   = document.getElementById('regSubmitBtn');
  const success     = document.getElementById('regSuccess');
  const formContent = document.getElementById('regFormContent');
  const backBtn     = document.getElementById('regBackBtn');
  const overlay     = document.getElementById('regLoadingOverlay');
  const step1       = document.getElementById('step-1');
  const step2       = document.getElementById('step-2');
  const step3       = document.getElementById('step-3');

  
  const ajaxErr = document.createElement('div');
  ajaxErr.id = 'regAjaxError';
  ajaxErr.innerHTML = '<span>⚠</span><span id="regAjaxErrMsg"></span>';
  form.prepend(ajaxErr);

  function isValidEmail(v) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v.trim());
  }
  function isFieldValid(id, val) {
    if (id === 'email') return isValidEmail(val);
    return val.trim().length > 0;
  }
  function checkField(id, el) {
    const val = el.value;
    const ok  = isFieldValid(id, val);
    el.classList.toggle('valid', ok && val.length > 0);
    el.classList.toggle('error', !ok && val.length > 0);
    return ok && val.length > 0;
  }

  Object.entries(fields).forEach(([id, el]) => {
    const evts = (el.tagName === 'SELECT') ? ['change'] : ['input', 'blur'];
    evts.forEach(evt => {
      el.addEventListener(evt, () => { checkField(id, el); updateProgress(); });
    });
  });

  function updateProgress() {
    let filled = 0;
    Object.entries(fields).forEach(([id, el]) => {
      const val = el.value;
      if (val.trim().length > 0 && isFieldValid(id, val)) filled++;
    });
    const p = Math.round((filled / TOTAL) * 100);
    fill.style.width = p + '%';
    pct.textContent  = p + '%';
    if (p > 0 && p < 100) {
      step2.classList.add('active');
      step1.classList.add('done');
    } else if (p === 0) {
      step2.classList.remove('active');
      step1.classList.remove('done');
    }
  }

  function showSuccess(ref) {
    overlay.classList.remove('active');
    formContent.classList.add('hidden');
    success.classList.add('show');
    step1.classList.add('done');
    step2.classList.add('active', 'done');
    step3.classList.add('active', 'done');
    fill.style.width = '100%';
    pct.textContent  = '100%';
  }

  function showError(msg) {
    overlay.classList.remove('active');
    submitBtn.disabled = false;
    submitBtn.innerHTML = '<span>Register Now</span><i class="reg-submit-arrow">→</i>';
    ajaxErr.classList.add('show');
    document.getElementById('regAjaxErrMsg').textContent = msg;
  }

 
  form.addEventListener('submit', function (e) {
    e.preventDefault(); 

    
    let allOk = true;
    Object.entries(fields).forEach(([id, el]) => {
      const ok = checkField(id, el);
      if (!ok) {
        allOk = false;
        el.classList.add('error');
        const err = document.getElementById('err-' + id);
        if (err) err.style.display = 'block';
      } else {
        const err = document.getElementById('err-' + id);
        if (err) err.style.display = 'none';
      }
    });

    if (!allOk) {
      const card = document.getElementById('regCard');
      card.style.animation = 'none';
      requestAnimationFrame(() => { card.style.animation = 'shake 0.45s ease'; });
      return;
    }

    
    ajaxErr.classList.remove('show');


    overlay.classList.add('active');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span>Submitting…</span>';
    step2.classList.add('active');

   
    const data = new FormData(form);
    fetch('register_ajax.php', {
      method: 'POST',
      body: data,
    })
      .then(res => {
        if (!res.ok) throw new Error('Network response was not ok.');
        return res.json();
      })
      .then(json => {
        if (json.success) {
          showSuccess(json.ref);
        } else {
          showError(json.error || 'An unexpected error occurred. Please try again.');
        }
      })
      .catch(() => {
        showError('Could not reach the server. Please check your connection and try again.');
      });
  });

 
  backBtn.addEventListener('click', () => {
    success.classList.remove('show');
    formContent.classList.remove('hidden');
    ajaxErr.classList.remove('show');
    form.reset();
    Object.values(fields).forEach(el => el.classList.remove('valid', 'error'));
    submitBtn.disabled = false;
    submitBtn.innerHTML = '<span>Register Now</span><i class="reg-submit-arrow">→</i>';
    fill.style.width = '0%';
    pct.textContent  = '0%';
    step1.classList.remove('done');
    step2.classList.remove('active', 'done');
    step3.classList.remove('active', 'done');
  });

})();


</script>




</body>
</html>
