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
      <a href="program.php" >Program</a>
      <a href="speakers.php" class="nav-active">Guest Speakers</a>
      <a href="venue.php">Venue</a>
      <a href="partners.php">Partners</a>
      <a href="contact.php">Contact Us</a>
        <a href="invitation.php">Invitation</a>
    </nav>
  </div>
</header>


<section class="page-banner page-banner--program" id="about">
  <div class="page-banner-bg"></div>
  <div class="page-banner-scan"></div>
  <canvas class="page-banner-canvas" id="bannerCanvas"></canvas>
  <div class="page-banner-spotlight" id="bannerSpot"></div>
  <h1 class="page-banner-title">
    <span class="title-word">Guest Speakers</span>
    <span class="title-bar"></span>
  </h1>
</section>

<section class="speakers-section" id="program">
  <div class="spk-container">


    <div class="spk-group-label">Keynote Speakers</div>
    <div class="spk-grid spk-grid--2">

      <div class="spk-card" onclick="openModal('tanchuling')">
        <div class="spk-photo-wrap">
          <img src="img/speakerswbg/tanchuling.png" alt="Dr. Maria Antonia N. Tanchuling" class="spk-photo">
        </div>
        <div class="spk-card-body">
          <p class="spk-card-name">Dr. Maria Antonia N. Tanchuling</p>
          <p class="spk-card-title">Dean, UP Diliman College of Engineering</p>
          <p class="spk-card-topic"><strong>Topic:</strong><br><em>"The College Towards the National Institutes of Engineering (NIE)"</em></p>
          <span class="spk-read-more">Read Bio ›</span>
        </div>
      </div>

      <div class="spk-card" onclick="openModal('wong')">
        <div class="spk-photo-wrap">
          <img src="img/speakerswbg/wong.png" alt="Dr. Woei Fuh Wong" class="spk-photo">
        </div>
        <div class="spk-card-body">
          <p class="spk-card-name">Dr. Woei Fuh Wong</p>
          <p class="spk-card-title">General Manager, iesResearch</p>
          <p class="spk-card-topic"><strong>Topic:</strong><br><em>"Confident AI in Academia: Building Competency, Integrity, and Smarter Research Practices from the US Institutional Experience"</em></p>
          <span class="spk-read-more">Read Bio ›</span>
        </div>
      </div>

    </div>

    <div class="spk-group-label">Guest Speakers</div>
    <div class="spk-grid spk-grid--3">

      <div class="spk-card" onclick="openModal('decastro')">
        <div class="spk-photo-wrap">
          <img src="img/speakerswbg/decastro.png" alt="A.B. Gideon N. De Castro" class="spk-photo">
        </div>
        <div class="spk-card-body">
          <p class="spk-card-name">A.B. Gideon N. De Castro, RL</p>
          <p class="spk-card-title">Librarian, UP Diliman University Library</p>
          <p class="spk-card-topic"><strong>Library Orientation:</strong><br><em>"Leveraging University Electronic Resources and Digital Tools for Engineering"</em></p>
          <span class="spk-read-more">Read Bio ›</span>
        </div>
      </div>

      <div class="spk-card" onclick="openModal('hsu')">
        <div class="spk-photo-wrap">
          <img src="img/speakerswbg/hsu.png" alt="Iris Hsu" class="spk-photo">
        </div>
        <div class="spk-card-body">
          <p class="spk-card-name">Iris Hsu</p>
          <p class="spk-card-title">Consultant, iesResearch</p>
          <p class="spk-card-topic"><strong>Topic:</strong><br><em>"Practical AI Workflows for Discovery, Evidence, and Integrity"</em></p>
          <span class="spk-read-more">Read Bio ›</span>
        </div>
      </div>

      <div class="spk-card" onclick="openModal('jang')">
        <div class="spk-photo-wrap">
          <img src="img/speakerswbg/jang.png" alt="Dr. Johan Jang" class="spk-photo">
        </div>
        <div class="spk-card-body">
          <p class="spk-card-name">Dr. Johan Jang</p>
          <p class="spk-card-title">Strategic Engagement Manager,<br>Elsevier Southeast Asia</p>
          <p class="spk-card-topic"><strong>Topic:</strong><br><em>"Forbidden Love Affair: The Core Challenges of AI in Research"</em></p>
          <span class="spk-read-more">Read Bio ›</span>
        </div>
      </div>

      <div class="spk-card" onclick="openModal('morris')">
        <div class="spk-photo-wrap">
          <img src="img/speakerswbg/morris.png" alt="John Morris" class="spk-photo">
        </div>
        <div class="spk-card-body">
          <p class="spk-card-name">John Morris</p>
          <p class="spk-card-title">Manager, Open Research for APAC</p>
          <p class="spk-card-topic"><strong>Topic:</strong><br><em>"Stronger Together: Advancing Open Access. Why and What Else?"</em></p>
          <span class="spk-read-more">Read Bio ›</span>
        </div>
      </div>

      <div class="spk-card" onclick="openModal('eugenio')">
        <div class="spk-photo-wrap">
          <img src="img/speakerswbg/eugenio.png" alt="Eric G. Eugenio" class="spk-photo">
        </div>
        <div class="spk-card-body">
          <p class="spk-card-name">Eric G. Eugenio, MBA</p>
          <p class="spk-card-title">Chief Operating Officer, CE Nexus Pte. Ltd.</p>
          <p class="spk-card-topic"><strong>Topic:</strong><br><em>"Simplifying Academic Writing and Publishing for Researchers"</em></p>
          <span class="spk-read-more">Read Bio ›</span>
        </div>
      </div>

    </div>

 
    <div class="spk-group-label">Opening Ceremonies</div>
    <div class="spk-grid spk-grid--2">

      

       <div class="spk-card" >
        <div class="spk-photo-wrap">
          <img src="img/speakerswbg/danao.png" alt="Dr. Louis Angelo M. Danao" class="spk-photo">
        </div>
        <div class="spk-card-body">
          <p class="spk-card-name">Dr. Louis Angelo M. Danao</p>
          <p class="spk-card-title">Chair, Library Faculty Committee / Associate Dean for Research, UP Diliman College of Engineering</p>
          <p class="spk-card-topic"><em>Welcome Remarks</em></p>
          
        </div>
      </div>

          <div class="spk-card" >
        <div class="spk-photo-wrap">
          <img src="img/speakerswbg/lapuz.png" alt="Elvira B. Lapuz" class="spk-photo">
        </div>
        <div class="spk-card-body">
          <p class="spk-card-name">Elvira B. Lapuz, RL, MLIS</p>
          <p class="spk-card-title">University Librarian, UP Diliman</p>
          <p class="spk-card-topic"><em>Opening Remarks</em></p>
          
        </div>
      </div>

    </div>
  </div>
</section>


<div id="spk-modal-overlay" onclick="closeModal()">
  <div id="spk-modal" onclick="event.stopPropagation()">
    <button class="spk-modal-close" onclick="closeModal()">✕</button>
    <div class="spk-modal-inner">
      <div class="spk-modal-left">
        <img id="modal-photo" src="" alt="">
        <p id="modal-name"></p>
        <p id="modal-title"></p>
      </div>
      <div class="spk-modal-right">
        <p class="spk-modal-bio-label">About the Speaker</p>
        <p id="modal-bio"></p>
        <div id="modal-topic-wrap">
          <p class="spk-modal-topic-label" id="modal-topic-label"></p>
          <p id="modal-topic"></p>
        </div>
      </div>
    </div>
  </div>
</div>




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

<style>

.speakers-section {
  background: #f5f7fa;
  padding: 1rem 1.5rem 6rem;
  position: relative;
  overflow: hidden;
}
@media (max-width: 480px) {
  .speakers-section { padding: 0.5rem 0.75rem 4rem; }
  .spk-group-label { font-size: 1rem; margin: 2rem 0 1.2rem; }
}
.speakers-section::before {
  content: '';
  position: absolute; top: 0; left: 0; right: 0;
  height: 4px;
  background: linear-gradient(90deg, #901335, #fdba25, #901335);
  background-size: 200% 100%;
  animation: borderFlow 4s linear infinite;
}
@keyframes borderFlow {
  0% { background-position: 0% 0; }
  100% { background-position: 200% 0; }
}

.spk-container {
  max-width: 1100px;
  margin: 0 auto;
}

.spk-group-label {
  font-family: 'Exo 2', Arial, sans-serif;
  font-size: clamp(1.3rem, 2.5vw, 1.7rem);
  font-weight: 900;
  color: #262626;
  text-align: center;
  letter-spacing: 0.08em;
  text-transform: uppercase;
  margin: 3rem 0 1.8rem;
  position: relative;
}
.spk-group-label::after {
  content: '';
  display: block;
  width: 60px; height: 3px;
  background: linear-gradient(90deg, #ff8400, #ff8400);
  border-radius: 2px;
  margin: 0.5rem auto 0;
}

.spk-grid {
  display: grid;
  gap: 1.5rem;
}
.spk-grid--2 {
  grid-template-columns: repeat(2, 1fr);
}
.spk-grid--3 {
  grid-template-columns: repeat(3, 1fr);
}


.spk-card {
  background: #fff;
  border-radius: 14px;
  overflow: hidden;
  border: 1.5px solid #e8eaf0;
  box-shadow: 0 2px 12px rgba(0,0,0,0.07);
  cursor: pointer;
  transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
  display: flex;
  flex-direction: column;
}
.spk-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 12px 32px rgba(144,19,53,0.15);
  border-color: #ff8400;
}

.spk-photo-wrap {
  width: 100%;
  aspect-ratio: 1 / 1;
  overflow: hidden;
  background: #e8eaf0;
}
.spk-photo {
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: top center;
  transition: transform 0.35s ease;
  display: block;
}
.spk-card:hover .spk-photo {
  transform: scale(1.05);
}

.spk-card-body {
  padding: 1.1rem 1.2rem 1.2rem;
  flex: 1;
  display: flex;
  flex-direction: column;
  gap: 0.3rem;
}
.spk-card-name {
  font-family: 'Exo 2', Arial, sans-serif;
  font-size: clamp(0.85rem, 1.2vw, 1rem);
  font-weight: 800;
  color: #ff8400;
  margin: 0;
  line-height: 1.3;
}
.spk-card-title {
  font-family: 'Exo 2', Arial, sans-serif;
  font-size: clamp(0.72rem, 1vw, 0.82rem);
  font-weight: 600;
  color: #262626;
  margin: 0;
  line-height: 1.35;
}
.spk-card-topic {
  font-family: Arial, sans-serif;
  font-size: clamp(0.68rem, 0.95vw, 0.78rem);
  color: #444;
  margin: 0.3rem 0 0;
  line-height: 1.55;
  flex: 1;
}
.spk-read-more {
  display: inline-block;
  margin-top: 0.6rem;
  font-family: 'Exo 2', Arial, sans-serif;
  font-size: 0.75rem;
  font-weight: 700;
  color: #ff8400;
  letter-spacing: 0.03em;
  border-bottom: 1.5px solid transparent;
  transition: border-color 0.2s;
  align-self: flex-start;
}
.spk-card:hover .spk-read-more {
  border-color: #ff8400;
}


@media (min-width: 681px) {
  @supports (grid-template-columns: subgrid) {
    .spk-grid--3:has(.spk-card:nth-child(5):last-child) {
      grid-template-columns: repeat(6, 1fr);
    }
    .spk-grid--3:has(.spk-card:nth-child(5):last-child) .spk-card:nth-child(1) { grid-column: span 2; }
    .spk-grid--3:has(.spk-card:nth-child(5):last-child) .spk-card:nth-child(2) { grid-column: span 2; }
    .spk-grid--3:has(.spk-card:nth-child(5):last-child) .spk-card:nth-child(3) { grid-column: span 2; }
    .spk-grid--3:has(.spk-card:nth-child(5):last-child) .spk-card:nth-child(4) { grid-column: 2 / span 2; }
    .spk-grid--3:has(.spk-card:nth-child(5):last-child) .spk-card:nth-child(5) { grid-column: span 2; }
  }
}


#spk-modal-overlay {
  display: none;
  position: fixed;
  inset: 0;
  background: rgba(0,0,0,0.62);
  z-index: 9999;
  align-items: center;
  justify-content: center;
  padding: 1.5rem;
  backdrop-filter: blur(3px);
}
#spk-modal-overlay.open {
  display: flex;
}
#spk-modal {
  background: #fff;
  border-radius: 18px;
  max-width: 820px;
  width: 100%;
  max-height: 90vh;
  overflow-y: auto;
  box-shadow: 0 24px 64px rgba(0,0,0,0.3);
  position: relative;
  animation: modalIn 0.28s ease;
}
@keyframes modalIn {
  from { opacity: 0; transform: translateY(24px) scale(0.97); }
  to   { opacity: 1; transform: translateY(0) scale(1); }
}
.spk-modal-close {
  position: absolute;
  top: 1rem; right: 1.1rem;
  background: none;
  border: none;
  font-size: 1.4rem;
  color: #888;
  cursor: pointer;
  line-height: 1;
  transition: color 0.2s;
  z-index: 2;
}
.spk-modal-close:hover { color: #901335; }
.spk-modal-inner {
  display: flex;
  gap: 0;
}
.spk-modal-left {
  flex-shrink: 0;
  width: 280px;
  background: linear-gradient(160deg, #7b1113 0%, #014421 100%);
  display: flex;
  flex-direction: column;
  align-items: center;
  padding: 2rem 1.5rem 2rem;
  gap: 0.8rem;
  border-radius: 18px 0 0 18px;
}
#modal-photo {
  width: 100%;
  height: 280px;
  border-radius: 12px;
  object-fit: cover;
  object-position: top center;
  border: 3px solid rgba(255,255,255,0.3);
  box-shadow: 0 8px 24px rgba(0,0,0,0.25);
}
#modal-name {
  font-family: 'Exo 2', Arial, sans-serif;
  font-size: 1rem;
  font-weight: 800;
  color: white;
  text-align: center;
  margin: 0;
  line-height: 1.3;
}
#modal-title {
  font-family: Arial, sans-serif;
  font-size: 0.78rem;
  font-weight: 400;
  color: white;
  text-align: center;
  margin: 0;
  line-height: 1.5;
}
.spk-modal-right {
  flex: 1;
  padding: 2.2rem 2rem 2rem 1.8rem;
  display: flex;
  flex-direction: column;
  gap: 1rem;
}
.spk-modal-bio-label {
  font-family: 'Exo 2', Arial, sans-serif;
  font-size: 0.7rem;
  font-weight: 800;
  letter-spacing: 0.14em;
  text-transform: uppercase;
  color: #ff8400;
  margin: 0;
  padding-bottom: 0.4rem;
  border-bottom: 2px solid #f0e0e4;
}
#modal-bio {
  font-family: Arial, sans-serif;
  font-size: 0.875rem;
  color: #333;
  line-height: 1.8;
  margin: 0;
  text-align: justify;
}
.spk-modal-topic-label {
  font-family: 'Exo 2', Arial, sans-serif;
  font-size: 0.7rem;
  font-weight: 800;
  letter-spacing: 0.14em;
  text-transform: uppercase;
  color: #ff8400;
  margin: 0 0 0.3rem;
  padding-bottom: 0.4rem;
  border-bottom: 2px solid #f0e0e4;
}
#modal-topic {
  font-family: Arial, sans-serif;
  font-size: 0.875rem;
  color: #444;
  font-style: italic;
  margin: 0;
  line-height: 1.6;
}
#modal-topic-wrap { display: flex; flex-direction: column; }

@media (max-width: 680px) {
  .spk-grid--2, .spk-grid--3 { grid-template-columns: 1fr; }
  .spk-photo-wrap { aspect-ratio: 3 / 4; max-height: 320px; }
  .spk-modal-inner { flex-direction: column; }
  .spk-modal-left {
    width: 100%;
    border-radius: 18px 18px 0 0;
    padding: 1.5rem 1.5rem 1.5rem;
    align-items: center;
  }
  #modal-photo {
    width: 75%;
    height: auto;
    aspect-ratio: 1 / 1;
    object-fit: cover;
    object-position: top center;
    border-radius: 12px;
  }
  .spk-modal-right { padding: 1.5rem; }
}
@media (min-width: 681px) and (max-width: 900px) {
  .spk-grid--3 { grid-template-columns: repeat(2, 1fr); }
}
</style>

<script>
const speakerData = {
  tanchuling: {
    photo: 'img/speakerswbg/tanchuling.png',
    name: 'Dr. Maria Antonia N. Tanchuling',
    title: 'Dean, UP Diliman College of Engineering',
    bio: 'Dr. Maria Antonia N. Tanchuling is the current Dean of the College of Engineering at the University of the Philippines Diliman, where she also serves as Professor of Civil Engineering. She earned her Ph.D. in Civil Engineering from the Tokyo Institute of Technology and has built a distinguished career in environmental and civil engineering education, research, and academic leadership. Her expertise includes solid waste management, environmental impact assessment, sanitation, plastic waste, and microplastics. Dr. Tanchuling has led numerous nationally and internationally funded research projects and has authored significant scholarly publications on environmental sustainability. A recipient of several professional and academic awards, she is widely recognized for her contributions to engineering education, research, and public service, while actively mentoring future engineers and advancing sustainable development initiatives.',
    topicLabel: 'Keynote Topic',
    topic: '"The College Towards the National Institutes of Engineering (NIE)"'
  },
  wong: {
    photo: 'img/speakerswbg/wong.png',
    name: 'Dr. Woei Fuh Wong',
    title: 'General Manager, iesResearch',
    bio: 'Dr. Woei Fuh Wong has over 30 years of experience connecting research, industry, and information science. A former Web of Science expert at Thomson Reuters, he has guided researchers across Asia-Pacific in bibliometrics and research assessment. As the founder of a Singapore-based consulting firm, he champions AI adoption, research communication, and industry collaboration driven by innovation. He holds a Ph.D. from the University of Manchester, an MBA from the University of Louisville, and serves as a Crossref Ambassador promoting best practices in scholarly communication.',
    topicLabel: 'Keynote Topic',
    topic: '"Confident AI in Academia: Building Competency, Integrity, and Smarter Research Practices from the US Institutional Experience"'
  },
  decastro: {
    photo: 'img/speakerswbg/decastro.png',
    name: 'A.B. Gideon N. De Castro, RL',
    title: 'Librarian, UP Diliman University Library',
    bio: 'Mr. A.B. Gideon N. De Castro is a librarian serving the Filipiniana Books and Information Services and Instruction Section at the University of the Philippines - Diliman. Before joining the University, he was a Project Associate for Libraryanihan, Inc., wherein he participated in the creation of the Metrobank Foundation Knowledge Center. Having served the University for almost a decade, he obtained extensive experience in conducting library orientation and instruction programs designed to equip students and faculty members in maximizing the University Library\'s print and electronic resources. He is also currently serving as the President of the Asosasyon ng Aklatan at Sinupan ng Diliman, Inc. (AASDI). His interests include history and special collections.',
    topicLabel: 'Library Orientation',
    topic: '"Leveraging University Electronic Resources and Digital Tools for Engineering"'
  },
  hsu: {
    photo: 'img/speakerswbg/hsu.png',
    name: 'Iris Hsu',
    title: 'Consultant, iesResearch',
    bio: 'Iris Hsu has over 15 years of experience in scholarly communication for researchers and academics in e-resources optimization and technology implementation for academic libraries. Through the partnership with premier publishers like Springer-Nature, she acquired an in-depth knowledge of resource usage and researchers\' workflow. In the recent 2 years, Iris helped young researchers to improve their research visibility through storytelling and online engagement. As the editor of ACCESS@librarylearningspace.com, she keeps a close watch on the latest trends of scholarly communication, and she shares the latest with researchers, academic publishers, and librarians. She holds a Bachelor\'s degree in Library and Information Science from National Taiwan University.',
    topicLabel: 'Topic',
    topic: '"Practical AI Workflows for Discovery, Evidence, and Integrity"'
  },
  jang: {
    photo: 'img/speakerswbg/jang.png',
    name: 'Dr. Johan Jang',
    title: 'Strategic Engagement Manager,<br>Elsevier Southeast Asia',
    bio: 'Dr. Johan Jang is a Strategic Engagement Manager at Elsevier with over 15 years of experience in higher education, research engagement, and strategic partnerships. He holds a Doctorate in Education Management and Leadership and master in Education Technology as well as in Marketing Communication. Throughout his career, Johan has worked closely with universities, researchers, libraries, and government institutions to support research development, innovation, and academic impact.',
    topicLabel: 'Topic',
    topic: '"Forbidden Love Affair: The Core Challenges of AI in Research"'
  },
  morris: {
    photo: 'img/speakerswbg/morris.png',
    name: 'John Morris',
    title: 'Manager, Open Research for APAC',
    bio: 'Mr. John Morris is currently the Manager of Open Research for APAC, based in Tokyo. With a keen interest in the international development of Open Access, John brings valuable insights from the perspectives of Governments, Institutes, Funders, and Policy Makers. He began his journey with Wiley in Melbourne, Australia, as a Regional Sales Specialist in 2018, and has since published a portfolio of journals covering Taiwan, Japan, and Korea. His extensive experience engaging with a diverse range of stakeholders within research equips him with a unique perspective, particularly relevant in our rapidly changing OA environment.',
    topicLabel: 'Topic',
    topic: '"Stronger Together: Advancing Open Access. Why and What Else?"'
  },
  eugenio: {
    photo: 'img/speakerswbg/eugenio.png',
    name: 'Eric G. Eugenio, MBA',
    title: 'Chief Operating Officer, <br>CE Nexus Pte. Ltd.',
    bio: 'Mr. Eric G. Eugenio is the Chief Operating Officer of CE Nexus Pte. Ltd., the regional arm of C&E Adaptive Learning Solutions (C&E ALS), leading its expansion across Southeast Asia. Coming from a family business deeply rooted in education, publishing, and EdTech, Eric built his career from the ground up—earning his leadership role through performance, perseverance, and a commitment to excellence. He now oversees CE Nexus\'s strategic growth and partnerships, driving innovation in education technology across the region. Guided by his belief that leadership is learned through experience and purpose, Eric continues to inspire the next generation to lead with integrity, adaptability, and vision.',
    topicLabel: 'Topic',
    topic: '"Simplifying Academic Writing and Publishing for Researchers"'
  },
  danao: {
    photo: 'img/speakerswbg/danao.png',
    name: 'Dr. Louis Angelo M. Danao',
    title: 'Chair, Library Faculty Committee / Associate Dean for Research, UP Diliman College of Engineering',
    bio: 'Dr. Louis Angelo M. Danao serves as Chair of the Library Faculty Committee and Associate Dean for Research at the UP Diliman College of Engineering. He will deliver the Welcome Remarks at eResources Day 2026.',
    topicLabel: 'Role',
    topic: 'Welcome Remarks — Opening Ceremonies'
  },
  lapuz: {
    photo: 'img/speakerswbg/lapuz.png',
    name: 'Elvira B. Lapuz, RL, MLIS',
    title: 'University Librarian, UP Diliman',
    bio: 'Ms. Elvira B. Lapuz serves as the University Librarian of the University of the Philippines Diliman. She will deliver the Opening Remarks at eResources Day 2026.',
    topicLabel: 'Role',
    topic: 'Opening Remarks — Opening Ceremonies'
  }
};

function openModal(id) {
  const d = speakerData[id];
  if (!d) return;
  document.getElementById('modal-photo').src = d.photo;
  document.getElementById('modal-photo').alt = d.name;
  document.getElementById('modal-name').textContent = d.name;
  document.getElementById('modal-title').innerHTML = d.title;
  document.getElementById('modal-bio').textContent = d.bio;
  document.getElementById('modal-topic-label').textContent = d.topicLabel;
  document.getElementById('modal-topic').textContent = d.topic;
  document.getElementById('spk-modal-overlay').classList.add('open');
  document.body.style.overflow = 'hidden';
}
function closeModal() {
  document.getElementById('spk-modal-overlay').classList.remove('open');
  document.body.style.overflow = '';
}
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });
</script>

<style>
.spk-group-label ~ .spk-grid--2:last-of-type {
  max-width: 760px;
  margin-left: auto;
  margin-right: auto;
}
.slide-left, .slide-right { opacity: 1; transform: none; }
.slide-left.visible, .slide-right.visible { opacity: 1; transform: none; }
.sched-reveal { opacity: 1; transform: none; }
.sched-reveal.visible { opacity: 1; transform: none; }
</style>

<script>
(function () {

})();
</script>

</body>
</html>
