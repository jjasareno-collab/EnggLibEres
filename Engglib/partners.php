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
   <title>eResources Day 2026</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Exo+2:wght@300;400;600;700;800;900&family=Merriweather:ital,wght@0,300;0,400;0,700;1,300&family=Share+Tech+Mono&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="css/style.css" />
  <link rel="stylesheet" href="css/chatbot.css" />
   <link rel="icon" type="image/png" href="img/logo3.png" />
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
      <a href="partners.php" class="nav-active">Partners</a>
      <a href="contact.php">Contact Us</a>
      <a href="invitation.php">Invitation</a>
    </nav>
  </div>
</header>


<section class="page-banner page-banner--partners" id="about">
  <div class="page-banner-bg"></div>
  <div class="page-banner-scan"></div>
  <canvas class="page-banner-canvas" id="bannerCanvas"></canvas>
  <div class="page-banner-spotlight" id="bannerSpot"></div>
  <h1 class="page-banner-title">
    <span class="title-word">Partners</span>
    <span class="title-bar"></span>
  </h1>
</section>


<section class="partners-section" id="partners">
  <div class="partners-grid-bg"></div>
  <div class="container">
    <div class="partners-header">
      <p class="partners-sub">This event is made possible in partnership with:</p>
    </div>


    <div class="partner-cards-grid" id="partnerGrid">

      <a href="https://www.megatextsphils.store/" target="_blank" rel="noopener noreferrer" class="partner-card-link">
        <div class="partner-card">
          <div class="pc-img-wrap">
            <img src="img/partners/part5.png" alt="MegaTEXTS Phil., Inc." class="pc-img pc-img--megatexts" loading="lazy" /><div class="pc-img-overlay"></div>
          </div>
        </div>
      </a>

      <a href="https://ce-logic.com/" target="_blank" rel="noopener noreferrer" class="partner-card-link">
        <div class="partner-card">
           <div class="pc-img-wrap">
          <img src="img/partners/part3.png" alt="CE-Logic Inc." class="pc-img pc-img--celogic" loading="lazy" /><div class="pc-img-overlay"></div>
          </div>
        </div>
      </a>

      <a href="https://www.libtechsource.com/" target="_blank" rel="noopener noreferrer" class="partner-card-link">
        <div class="partner-card">
          <div class="pc-img-wrap"><img src="img/partners/part4.png" alt="LibTech Source Philippines Inc." class="pc-img pc-img--libtech" loading="lazy" /><div class="pc-img-overlay"></div>
          </div>
        </div>
      </a>

      <a href="https://academicparadigm.com/" target="_blank" rel="noopener noreferrer" class="partner-card-link">
        <div class="partner-card">
          <div class="pc-img-wrap"><img src="img/partners/part2.jpg" alt="Academic Paradigm Inc." class="pc-img pc-img--ap" loading="lazy" /><div class="pc-img-overlay"></div>
          </div>
        </div>
      </a>

    </div>

   
</section>

<style>


.partners-section {
  background: #ffffff !important;
  position: relative;
  overflow: hidden;
  padding: 3rem 0 4rem;
}

.partners-grid-bg {
  display: none;
}

.partners-section .container {
  position: relative;
  z-index: 1;
}

.partners-header {
  text-align: center;
  margin-bottom: 2.5rem;
}

.partners-sub {
  color: #555 !important;
  font-size: 1rem;
}


.partner-cards-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 1.5rem;
  max-width: 900px;

  margin: 0 auto 3rem;
}


.partner-card-link {
  text-decoration: none;
  color: inherit;
  display: block;
}


.partner-card {
  position: relative;
  background: #ffffff;
  border: 1px solid #555;
  border-radius: 18px;
  padding: 2rem 2rem 1.6rem;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 1rem;
  cursor: pointer;
  overflow: hidden;
  box-shadow: 0 4px 20px rgba(144,19,53,0.07);
  transition: transform 0.35s cubic-bezier(.25,.8,.25,1),
              border-color 0.35s,
              box-shadow 0.35s;
  animation: pcFadeIn 0.6s ease both;
}
@keyframes pcFadeIn {
  from { opacity: 0; transform: translateY(30px) scale(0.95); }
  to   { opacity: 1; transform: translateY(0) scale(1); }
}
.partner-card:hover {
  transform: translateY(-8px) scale(1.02);
  border-color: #ff8400;
  box-shadow: 0 0 0 2px rgba(144,90,19,0.15),
              0 16px 40px rgba(144,90,19,0.15);
}


.partner-card::before {
  content: '';
  position: absolute;
  top: 0; left: 0;
  width: 100%; height: 3px;
  opacity: 0;
  transition: opacity 0.3s;
  z-index: 4;
}
.partner-card:hover::before { opacity: 1; }


.pc-corner {
  position: absolute;
  width: 14px; height: 14px;
  border-color: #901335;
  border-style: solid;
  opacity: 0;
  z-index: 5;
  transition: opacity 0.3s, transform 0.3s;
}
.pc-corner.tl { top: 6px; left: 6px;   border-width: 2px 0 0 2px; transform: translate(-4px,-4px); }
.pc-corner.tr { top: 6px; right: 6px;  border-width: 2px 2px 0 0; transform: translate(4px,-4px); }
.pc-corner.bl { bottom: 6px; left: 6px;  border-width: 0 0 2px 2px; transform: translate(-4px,4px); }
.pc-corner.br { bottom: 6px; right: 6px; border-width: 0 2px 2px 0; transform: translate(4px,4px); }
.partner-card:hover .pc-corner { opacity: 1; transform: translate(0,0); }


.pc-ping {
  position: absolute;
  top: 10px; right: 10px;
  width: 8px; height: 8px;
  border-radius: 50%;
  background: #fdba25;
  opacity: 0;
  z-index: 6;
  transition: opacity 0.3s;
}
.pc-ping::after {
  content: '';
  position: absolute;
  inset: -4px;
  border-radius: 50%;
  border: 1.5px solid #fdba25;
  animation: pingPulse 1.2s ease-out infinite;
}
@keyframes pingPulse {
  0%   { transform: scale(1);   opacity: 0.8; }
  100% { transform: scale(2.4); opacity: 0; }
}
.partner-card:hover .pc-ping { opacity: 1; }


.pc-img-wrap {
  width: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
  min-height: 220px;
  position: relative;
}

.pc-img-overlay {
  position: absolute;
  inset: 0;
  background: linear-gradient(135deg, rgba(144,19,53,0.04) 0%, transparent 60%);
  opacity: 0;
  transition: opacity 0.35s;
}
.partner-card:hover .pc-img-overlay { opacity: 1; }

.pc-img {
  max-width: 85%;
  max-height: 190px;
  width: auto;
  height: auto;
  object-fit: contain;
  display: block;
  transition: transform 0.45s cubic-bezier(.25,.8,.25,1);
}


.pc-img--megatexts {
  max-width: 90%;
  max-height: 110px;
}


.pc-img--celogic {
  max-width: 90%;
  max-height: 210px;
}


.pc-img--libtech {
  max-width: 90%;
  max-height: 190px;
}


.pc-img--ap {
  max-width: 80%;
  max-height: 230px;
}

.partner-card:hover .pc-img { transform: scale(1.07); }


@media (max-width: 600px) {
  .partner-cards-grid {
    grid-template-columns: 1fr;
    max-width: 380px;
  }
}
</style>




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
</div>
<script src="js/banner.js"></script>
<script src="js/chatbot.js"></script>


</body>
</html>
