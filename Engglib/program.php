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
      <a href="program.php" class="nav-active">Program</a>
       <a href="speakers.php" >Guest Speakers</a>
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
    <span class="title-word">Program</span>
    <span class="title-bar"></span>
  </h1>
</section>

<section class="schedule-section">
  <div class="container">
    <h2 class="section-title">Program</h2>
    <div class="schedule-tabs">
      <button class="tab-btn active" data-day="1"><span>June 30</span></button>
      <button class="tab-btn" data-day="2"><span>July 1</span></button>
      <button class="tab-btn" data-day="3"><span>July 2</span></button>
    </div>
    <div class="schedule-content">
     
      <div class="day-panel active" id="day-1">
         <h2 class="section-day">Day 1 | Mini-Conference and Fellowship Hour</h2>
        <div class="sched-item"><span class="sched-time">8:30 – 9:00</span><span class="sched-event">Registration</span></div>
        <div class="sched-item ">
          <span class="sched-time">9:00 – 9:05</span>
          <span class="sched-event">
            <strong>Welcome Remarks</strong><br>
            Dr. Louis Angelo M. Danao<br>
            <em>Chair, COE Library Faculty Committee (LFC)</em>
          </span>
        </div>
        <div class="sched-item ">
          <span class="sched-time">9:05 – 9:10</span>
          <span class="sched-event">
            <strong>Opening Remarks</strong><br>
            Elvira B. Lapuz, RL, MLIS<br>
            <em>University Librarian, University of the Philippines Diliman</em>
          </span>
        </div>
        <div class="sched-item ">
          <span class="sched-time">9:10 – 9:30</span>
          <span class="sched-event">
            <em>Keynote Speech 1</em><br>
            <strong>"The College Towards the National Institutes of Engineering (NIE)"</strong><br>
            Dr. Maria Antonia N. Tanchuling<br>
            <em>Dean, UPD College of Engineering (COE)</em>
          </span>
        </div>
        <div class="sched-item">
          <span class="sched-time">9:30 – 9:45</span>
          <span class="sched-event">
            <em>Library Orientation</em><br>
            <strong>"Leveraging University Electronic Resources and Digital Tools for Engineering"</strong><br>
            A.B. Gideon N. De Castro, RL<br>
            <em>Librarian, University Library</em>
          </span>
        </div>
        <div class="sched-item"><span class="sched-time">9:45 – 10:00</span><span class="sched-event"><em>Health Break</em></span></div>
        <div class="sched-item ">
          <span class="sched-time">10:00 – 11:00</span>
          <span class="sched-event">
            <em>Keynote Speech 2</em><br>
            <strong>"Confident AI in Academia: Building Competency, Integrity, and Smarter Research Practices from the US Institutional Experience"</strong><br>
            Dr. Wong Woei Fuh<br>
            <em>Innovative Education Services – General Manager in Consulting, iGroup Asia</em>
          </span>
        </div>
        <div class="sched-item ">
          <span class="sched-time">11:00 – 11:30</span>
          <span class="sched-event">
            <em>Topic 1</em><br>
            <strong>"Practical AI Workflows for Discovery, Evidence, and Integrity"</strong><br>
            Iris Hsu<br>
            <em>General Manager, Grey DPI Hong Kong</em>
          </span>
        </div>
        <div class="sched-item"><span class="sched-time">11:30 – 1:00</span><span class="sched-event"><em>Lunch</em></span></div>
        <div class="sched-item ">
          <span class="sched-time">1:00 – 1:30</span>
          <span class="sched-event">
            <em>Topic 2</em><br>
            <strong>"Forbidden Love Affair: The Core Challenges of AI in Research"</strong><br>
            Dr. Johan Jang<br>
            <em>Strategic Engagement Manager, Elsevier Southeast Asia</em>
          </span>
        </div>
        <div class="sched-item ">
          <span class="sched-time">1:30 – 2:00</span>
          <span class="sched-event">
            <strong>"Stronger Together: Advancing Open Access through Collaboration"</strong><br>
            <em>[Speaker TBA]</em>
          </span>
        </div>
        <div class="sched-item ">
          <span class="sched-time">2:00 – 2:30</span>
          <span class="sched-event">
            <strong>"Simplifying Academic Writing and Publishing for Researchers"</strong><br>
            Eric G. Eugenio<br>
            <em>Chief Operating Officer, CE Nexus Pte. Ltd.</em>
          </span>
        </div>
        <div class="sched-item"><span class="sched-time">2:30 – 3:00</span><span class="sched-event">Q&amp;A Session, Awarding of Certificates, and Synthesis</span></div>
        <div class="sched-item"><span class="sched-time">3:00 – 5:00</span><span class="sched-event">Fellowship Hour / Cocktails with LFC/COE Officials with Guests and Library Partners</span></div>
      </div>

   
      <div class="day-panel" id="day-2">
        <h2 class="section-day">Day 2 | eResources Fair</h2>
        <div class="sched-item"><span class="sched-time">8:30 – 9:00</span><span class="sched-event">Registration</span></div>
        <div class="sched-item "><span class="sched-time">9:00 – 10:30</span><span class="sched-event"><strong>MegaTEXTS Phil., Inc.</strong></span></div>
        <div class="sched-item"><span class="sched-time">10:30 – 10:40</span><span class="sched-event"><em>Health Break</em></span></div>
        <div class="sched-item "><span class="sched-time">10:40 – 12:10</span><span class="sched-event"><strong>CE-Logic</strong></span></div>
        <div class="sched-item"><span class="sched-time">12:10 – 1:10</span><span class="sched-event"><em>Lunch</em></span></div>
        <div class="sched-item "><span class="sched-time">1:10 – 2:40</span><span class="sched-event"><strong>LibTech Source Philippines Inc.</strong></span></div>
        <div class="sched-item"><span class="sched-time">2:40 – 2:50</span><span class="sched-event"><em>Health Break</em></span></div>
        <div class="sched-item "><span class="sched-time">2:50 – 4:20</span><span class="sched-event"><strong>Academic Paradigm Inc.</strong></span></div>
        <div class="sched-item "><span class="sched-time">4:20 – 4:30</span><span class="sched-event"><strong>Serv Enterprises</strong></span></div>
        <div class="sched-item "><span class="sched-time">4:30 – 4:40</span><span class="sched-event"><strong>EBSCO</strong></span></div>
        <div class="sched-item"><span class="sched-time">4:40 – 5:00</span><span class="sched-event">Individual Consultation Session (LFC and Library Partners)</span></div>
      </div>

      <div class="day-panel" id="day-3">
        <h2 class="section-day">Day 3 | Faculty Committee Annual Workshop</h2>
        <div class="sched-item"><span class="sched-time">8:30 – 9:00</span><span class="sched-event">Registration</span></div>
        <div class="sched-item highlght">
          <span class="sched-time">9:00 – 10:00</span>
          <span class="sched-event">
            <strong>Part I: Library Faculty Committee Meeting</strong><br>
            – Approval of Agenda<br>
            – Review of the Minutes of the Previous Meeting<br>
            – Business Arising from the Minutes of Meeting<br>
            – Status of Library/ERDT Funds
          </span>
        </div>
        <div class="sched-item"><span class="sched-time">10:00 – 10:15</span><span class="sched-event"><em>Health Break</em></span></div>
        <div class="sched-item ">
          <span class="sched-time">10:15 – 11:00</span>
          <span class="sched-event"><strong>Part II: Report on Usage of eResources, Return on Investment (ROI), Cost per Article (CPA), and Cost per Reading (CPR)</strong></span>
        </div>
        <div class="sched-item ">
          <span class="sched-time">11:00 – 12:00</span>
          <span class="sched-event"><strong>Part III: Summary of 2027 Products Presented</strong></span>
        </div>
        <div class="sched-item"><span class="sched-time">12:00 – 1:30</span><span class="sched-event"><em>Lunch Break</em></span></div>
        <div class="sched-item ">
          <span class="sched-time">1:30 – 3:00</span>
          <span class="sched-event"><strong>Part IV: Selection, Final Deliberation, and Decision-Making for the Acquisition of eResources for AY 2027-2028</strong></span>
        </div>
        <div class="sched-item"><span class="sched-time">3:00 – 3:25</span><span class="sched-event">Approval and Signing of 2027 eResources</span></div>
        <div class="sched-item"><span class="sched-time">3:25 – 3:30</span><span class="sched-event">Wrap-up</span></div>
      </div>
    </div>

    <!-- Download Program Button -->
    <div class="prog-download-wrap">
      <button class="prog-download-btn" onclick="openPdfModal()">
        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6zm-1 7V3.5L18.5 9H13zM8 17v-2h8v2H8zm0-4v-2h8v2H8z"/></svg>
        Download Program (PDF)
      </button>
    </div>
  </div>
</section>

<!-- PDF Preview Modal -->
<div id="pdf-modal-overlay" onclick="closePdfModal(event)">
  <div id="pdf-modal">
    <div id="pdf-modal-header">
      <div id="pdf-modal-title">
        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6zm-1 7V3.5L18.5 9H13z"/></svg>
        eResources Day 2026 — Program
      </div>
      
    </div>
    <div id="pdf-modal-body">
      <iframe id="pdf-iframe" src="" title="Program PDF Preview" allowfullscreen></iframe>
      <div id="pdf-fallback">
        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6zm-1 7V3.5L18.5 9H13zM8 17v-2h8v2H8zm0-4v-2h8v2H8z"/></svg>
        <p>Unable to preview the PDF in your browser.</p>
        <a href="docs/program.pdf" download="eResourcesDay2026_Program.pdf" class="pdf-action-btn pdf-action-download">
          <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M12 16l-5-5h3V4h4v7h3l-5 5zm-7 4h14v-2H5v2z"/></svg>
          Download Instead
        </a>
      </div>
    </div>
  </div>
</div>

<style>

.section-day{

  font-size: 1.2rem; font-weight: 700;
  color: #262626; margin-bottom: 1.5rem;  
  text-align: left;
}
/* ── Download Button ── */
.prog-download-wrap {
  display: flex;
  justify-content: center;
  margin-top: 2.5rem;
  padding-bottom: 0.5rem;
}
.prog-download-btn {
  display: inline-flex;
  align-items: center;
  gap: 9px;
  background: #ff8400;
  color: #fff;
  font-family: 'Exo 2', Arial, sans-serif;
  font-size: 0.95rem;
  font-weight: 700;
  padding: 0.75rem 2rem;
  border: none;
  border-radius: 12px;
  cursor: pointer;
  box-shadow: 0 4px 18px rgba(255,132,0,0.4);
  transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s;
  letter-spacing: 0.02em;
}
.prog-download-btn svg {
  width: 18px; height: 18px;
  fill: currentColor;
  flex-shrink: 0;
}
.prog-download-btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 28px rgba(255,132,0,0.55);
  background: #e07500;
}
.prog-download-btn:active {
  transform: translateY(0);
  box-shadow: 0 3px 12px rgba(255,132,0,0.3);
}

/* ── PDF Modal Overlay ── */
#pdf-modal-overlay {
  display: none;
  position: fixed;
  inset: 0;
  background: rgba(0,0,0,0.72);
  z-index: 9999;
  align-items: center;
  justify-content: center;
  padding: 1.5rem;
  backdrop-filter: blur(4px);
}
#pdf-modal-overlay.open {
  display: flex;
}

/* ── PDF Modal Box ── */
#pdf-modal {
  background: #ffffff;
  border-radius: 16px;
  width: 100%;
  max-width: 860px;
  max-height: 92vh;
  display: flex;
  flex-direction: column;
  overflow: hidden;
  box-shadow: 0 24px 70px rgba(0,0,0,0.35);
  animation: pdfModalIn 0.28s ease;
}
@keyframes pdfModalIn {
  from { opacity: 0; transform: translateY(20px) scale(0.97); }
  to   { opacity: 1; transform: translateY(0) scale(1); }
}

/* ── Modal Header ── */
#pdf-modal-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0.85rem 1.2rem;
  background: #f7f7f7;
  border-bottom: 1.5px solid #e8e8e8;
  flex-shrink: 0;
  gap: 1rem;
}
#pdf-modal-title {
  display: flex;
  align-items: center;
  gap: 8px;
  font-family: 'Exo 2', Arial, sans-serif;
  font-size: 0.85rem;
  font-weight: 700;
  color: #262626;
  letter-spacing: 0.03em;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
#pdf-modal-title svg {
  width: 16px; height: 16px;
  fill: #ff8400;
  flex-shrink: 0;
}
#pdf-modal-actions {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  flex-shrink: 0;
}
.pdf-action-btn {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  font-family: 'Exo 2', Arial, sans-serif;
  font-size: 0.78rem;
  font-weight: 700;
  padding: 0.42rem 1rem;
  border-radius: 8px;
  cursor: pointer;
  transition: all 0.2s;
  text-decoration: none;
  border: none;
  letter-spacing: 0.02em;
}
.pdf-action-btn svg {
  width: 14px; height: 14px;
  fill: currentColor;
  flex-shrink: 0;
}
.pdf-action-download {
  background: #ff8400;
  color: #fff;
  box-shadow: 0 2px 10px rgba(255,132,0,0.35);
}
.pdf-action-download:hover {
  background: #e07500;
  transform: translateY(-1px);
}
.pdf-action-close {
  background: #f0f0f0;
  color: #555;
  font-size: 1rem;
  padding: 0.42rem 0.75rem;
}
.pdf-action-close:hover {
  background: #ffe0e0;
  color: #901335;
}

/* ── PDF iframe Body ── */
#pdf-modal-body {
  flex: 1;
  position: relative;
  min-height: 0;
  background: #f0f0f0;
}
#pdf-iframe {
  width: 100%;
  height: 100%;
  min-height: 60vh;
  border: none;
  display: block;
}
#pdf-fallback {
  display: none;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 1rem;
  padding: 3rem;
  text-align: center;
  height: 100%;
  min-height: 60vh;
}
#pdf-fallback svg {
  width: 56px; height: 56px;
  fill: rgba(0,0,0,0.15);
}
#pdf-fallback p {
  color: #777;
  font-size: 0.9rem;
  font-family: Arial, sans-serif;
  margin: 0;
}

@media (max-width: 600px) {
  #pdf-modal { border-radius: 12px; }
  #pdf-modal-title { font-size: 0.75rem; }
  .pdf-action-download span { display: none; }
  #pdf-iframe { min-height: 55vh; }
}
/* ── Program Tab Subtitles ── */
.tab-btn {
  display: inline-flex !important;
  flex-direction: column;
  align-items: center;
  gap: 2px;
}
.tab-sub {
  font-family: Arial, sans-serif;
  font-size: 0.65rem;
  font-weight: 600;
  letter-spacing: 0.03em;
  opacity: 0.8;
  position: relative;
  z-index: 1;
  white-space: nowrap;
}
.tab-btn:not(.active) .tab-sub { color: #ff8400; }
.tab-btn.active .tab-sub { color: rgba(255,255,255,0.85); }
</style>

<script>
function openPdfModal() {
  const overlay = document.getElementById('pdf-modal-overlay');
  const iframe  = document.getElementById('pdf-iframe');
  const pdfSrc  = 'docs/program.pdf';

  // Load iframe only on open (lazy)
  if (!iframe.src || iframe.src === window.location.href) {
    iframe.src = pdfSrc;
    iframe.onerror = function() {
      iframe.style.display = 'none';
      document.getElementById('pdf-fallback').style.display = 'flex';
    };
  }

  overlay.classList.add('open');
  document.body.style.overflow = 'hidden';
}

function closePdfModal(e) {
  if (e.target === document.getElementById('pdf-modal-overlay')) {
    closePdfModalDirect();
  }
}

function closePdfModalDirect() {
  document.getElementById('pdf-modal-overlay').classList.remove('open');
  document.body.style.overflow = '';
}

document.addEventListener('keydown', function(e) {
  if (e.key === 'Escape') closePdfModalDirect();
});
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
