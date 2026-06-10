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
  <style>

  
    .venue-section, .venue-section * {
      font-family: Arial, sans-serif !important;
    }
    .venue-section {
      background: #ffffff;
      padding: 4rem 1.5rem 5rem;
      position: relative;
      overflow: hidden;
    }
    .venue-section::before {
      content: '';
      position: absolute; top: 0; left: 0; right: 0;
      height: 4px;
      background: linear-gradient(90deg, #901335, #fdba25, #901335);
      background-size: 200% 100%;
      animation: borderFlow 4s linear infinite;
    }
    @keyframes borderFlow {
      0%   { background-position: 0% 0%; }
      100% { background-position: 200% 0%; }
    }
    .venue-grid-bg {
      position: absolute; inset: 0;
      background-image: radial-gradient(rgba(144,19,53,0.05) 1px, transparent 1px);
      background-size: 40px 40px;
      pointer-events: none;
      opacity: 0.5;
    }
    .venue-section .section-title {
      color: #00573f;
    }

  
    .venue-cards-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 1.5rem;
      max-width: 1000px;
      margin: 0 auto;
    }
    @media (max-width: 700px) {
      .venue-cards-grid { grid-template-columns: 1fr; }
    }

   
    .vc {
      border-radius: 18px;
      overflow: hidden;
      border: 1.5px solid rgba(144,19,53,0.15);
      background: #ffffff;
      box-shadow: 0 4px 24px rgba(144,19,53,0.07), 0 1.5px 8px rgba(0,0,0,0.05);
      display: flex;
      flex-direction: column;
      transition: box-shadow .25s, transform .25s;
      animation: pulse-border-maroon 3s ease-in-out infinite;
    }
    .vc:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 40px rgba(144,19,53,0.13), 0 3px 14px rgba(0,0,0,0.08);
    }
  

   
    .vc-photo {
      position: relative;
      flex: 1;
      min-height: 220px;
    }
    .vc-photo img {
      width: 100%; height: 100%;
      object-fit: cover;
      display: block;
      transition: transform .45s ease;
    }
    .vc:hover .vc-photo img { transform: scale(1.04); }
    .vc-photo-overlay {
      position: absolute;
      bottom: 0; left: 0; right: 0;
      padding: 1.4rem 1.2rem 1rem;
      background: linear-gradient(to top, rgba(0,87,63,0.88) 0%, rgba(0,87,63,0.3) 60%, transparent 100%);
    }
    .vc-photo-tag {
      font-size: 0.68rem;
      color: #fdba25;
      letter-spacing: 1.5px;
      font-weight: 700;
      text-transform: uppercase;
      display: block;
      margin-bottom: 0.25rem;
    }
    .vc-photo-name {
      font-size: 1.05rem;
      font-weight: 800;
      color: #ffffff;
      margin: 0;
    }
    .vc-photo-addr {
      font-size: 0.78rem;
      color: rgba(255,255,255,0.85);
      margin: 0.25rem 0 0;
      line-height: 1.5;
    }

    
    .vc-map {
      display: flex;
      flex-direction: column;
      min-height: 300px;
    }
    .vc-map iframe {
      flex: 1;
      width: 100%;
      border: 0;
      display: block;
      min-height: 240px;
    }
    .vc-map-bar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 0.5rem;
      padding: 0.75rem 1rem;
      background: #f7faf8;
      border-top: 1.5px solid rgba(0,87,63,0.1);
    }
    .vc-map-label {
      font-size: 0.78rem;
      color: #262626;
      font-weight: 600;
    }
    .vc-map-btn {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      background: #ff8400;
      color: white;
      font-size: 0.75rem;
      font-weight: 700;
      padding: 0.42rem 1rem;
      border-radius: 8px;
      text-decoration: none;
      transition: .2s;
      box-shadow: 0 2px 8px rgba(253,186,37,0.3);
    }
    .vc-map-btn:hover { opacity: 0.88; transform: translateY(-1px); }

  
    .vc-card-header {
      padding: 0.75rem 1.1rem 0.65rem;
      background: #f7faf8;
      border-bottom: 1.5px solid rgba(0,87,63,0.1);
      display: flex;
      align-items: center;
      gap: 0.55rem;
    }
    .vc-card-header .vc-p-icon {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 24px; height: 24px;
      background: #4285f4;
      border-radius: 5px;
      color: #fff;
      font-size: 0.72rem;
      font-weight: 900;
      flex-shrink: 0;
      letter-spacing: 0;
    }
    .vc-card-header .vc-card-label {
      font-size: 0.72rem;
      font-weight: 600;
      color: #262626;
      text-transform: uppercase;
      letter-spacing: 1.5px;
    }

 
    .vc-parking-map {
      display: flex;
      flex-direction: column;
      min-height: 300px;
    }
    .vc-parking-map .vc-map-img-wrap {
      flex: 1;
      position: relative;
      cursor: zoom-in;
      overflow: hidden;
    }
    .vc-parking-map .vc-map-img-wrap img {
      width: 100%;
      height: 100%;
      object-fit: contain;
      display: block;
      background: #fafafa;
      transition: transform .3s ease;
    }
    .vc-parking-map .vc-map-img-wrap:hover img { transform: scale(1.03); }
    .vc-map-zoom-hint {
      position: absolute;
      bottom: 8px; right: 10px;
      background: rgba(0,0,0,0.55);
      color: #fff;
      font-size: 0.68rem;
      font-weight: 700;
      padding: 3px 9px;
      border-radius: 20px;
      pointer-events: none;
      letter-spacing: 0.5px;
    }

    
    .vc-pass {
      display: flex;
      flex-direction: column;
      align-items: stretch;
      background: linear-gradient(135deg, #fff 60%, rgba(144,19,53,0.04) 100%);
      min-height: 300px;
    }
    .vc-pass-body {
      flex: 1;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 1.5rem 1.5rem 1.75rem;
      gap: 1rem;
    }
    .vc-pass-preview {
      width: 100%;
      max-width: 420px;
      height: auto;
      object-fit: contain;
      border-radius: 10px;
      border: 1.5px solid rgba(144,19,53,0.12);
      box-shadow: 0 4px 18px rgba(0,0,0,0.08);
      background: #fff;
    }
    .vc-pass-qr {
      width: 240px;
      height: 240px;
      object-fit: contain;
      border-radius: 10px;
      border: 2px solid rgba(144,19,53,0.15);
      padding: 8px;
      background: #fff;
      box-shadow: 0 4px 18px rgba(0,0,0,0.08);
    }
    .vc-pass-hint {
      font-size: 0.82rem;
      color: #495057;
      text-align: center;
      font-weight: 600;
      line-height: 1.6;
    }
    .vc-pass-badge {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      background: white;
      border: 1px solid rgba(144,19,53,0.2);
      color: #ff8400;
      font-size: 0.74rem;
      font-weight: 700;
      padding: 0.35rem 0.9rem;
      border-radius: 20px;
    }
    .vc-pass-download {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      background: #ff8400;
      color: #fff;
      font-size: 0.78rem;
      font-weight: 700;
      padding: 0.5rem 1.3rem;
      border-radius: 10px;
      text-decoration: none;
      transition: background .2s, transform .2s, box-shadow .2s;
      box-shadow: 0 3px 12px rgba(144,19,53,0.3);
      font-family: Arial, sans-serif;
    }
    .vc-pass-download:hover {
      background: #ff8400;
      transform: translateY(-2px);
      box-shadow: 0 6px 18px rgba(144,19,53,0.4);
    }
    .vc-pass-download svg {
      width: 15px; height: 15px;
      fill: currentColor;
      flex-shrink: 0;
    }

  
    .map-modal-overlay {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,0.75);
      z-index: 9999;
      align-items: center;
      justify-content: center;
      padding: 1.5rem;
      backdrop-filter: blur(4px);
    }
    .map-modal-overlay.open { display: flex; }
    .map-modal-box {
      background: #fff;
      border-radius: 16px;
      overflow: hidden;
      max-width: 900px;
      width: 100%;
      box-shadow: 0 20px 60px rgba(0,0,0,0.4);
      position: relative;
      animation: modalIn .25s ease;
    }
    @keyframes modalIn {
      from { opacity: 0; transform: scale(0.93); }
      to   { opacity: 1; transform: scale(1); }
    }
    .map-modal-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0.75rem 1.1rem;
      background: #f7faf8;
      border-bottom: 1.5px solid rgba(87, 46, 0, 0.1);
    }
    .map-modal-title {
      display: flex;
      align-items: center;
      gap: 0.55rem;
      font-size: 0.78rem;
      font-weight: 600;
      color: #262626;
      text-transform: uppercase;
      letter-spacing: 1.5px;
    }
    .map-modal-close {
      background: none;
      border: none;
      cursor: pointer;
      color: 	#ff8400;
      font-size: 1.3rem;
      line-height: 1;
      padding: 2px 6px;
      border-radius: 6px;
      transition: background .2s;
    }
    .map-modal-close:hover { background: rgba(144,19,53,0.1); }
    .map-modal-img {
      width: 100%;
      display: block;
      object-fit: contain;
      max-height: 80vh;
    }

    .vfade { opacity: 1; transform: none; }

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
      <a href="venue.php" class="nav-active">Venue</a>
      <a href="partners.php">Partners</a>
      <a href="contact.php">Contact Us</a>
      <a href="invitation.php">Invitation</a>
    </nav>
  </div>
</header>


<section class="page-banner page-banner--venue" id="venue-top">
  <div class="page-banner-bg"></div>
  <div class="page-banner-scan"></div>
  <canvas class="page-banner-canvas" id="bannerCanvas"></canvas>
  <div class="page-banner-spotlight" id="bannerSpot"></div>
  <h1 class="page-banner-title">
    <span class="title-word">Venue Details</span>
    <span class="title-bar"></span>
  </h1>
</section>


<section class="venue-section">
  <div class="venue-grid-bg"></div>
  <div class="container" style="position:relative;z-index:2;">
    <div class="venue-cards-grid">

  
      <div class="vc">
        <div class="vc-photo">
          <img src="img/download.png"
               onerror="this.src='img/hero-bg.png'"
               alt="The Learning Commons exterior" />
          <div class="vc-photo-overlay">
            <p class="vc-photo-name">The Learning Commons</p>
            <p class="vc-photo-addr">Behind UP Alumni Engineers Centennial Hall<br>Velasquez St., University of the Philippines Diliman</p>
          </div>
        </div>
      </div>

      
      <div class="vc vc-map">
        <iframe
          title="The Learning Commons Map"
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d25967.3795737075!2d121.06764178921038!3d14.651736827131908!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3397b7bf2cac5981%3A0x62d456890f88a1e2!2sThe%20Learning%20Commons!5e0!3m2!1sen!2sph!4v1778021797573!5m2!1sen!2sph"
          allowfullscreen
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade">
        </iframe>
        <div class="vc-map-bar">
          <span class="vc-map-label">Velasquez St., UP Diliman, Quezon City</span>
          <a class="vc-map-btn"
             href="https://maps.google.com/?q=The+Learning+Commons+UP+Diliman+Quezon+City"
             target="_blank" rel="noopener noreferrer">
            Get Directions
          </a>
        </div>
      </div>

    
      <div class="vc vc-parking-map">
        <div class="vc-card-header">
       
          <span class="vc-card-label">Parking Map</span>
        </div>
        <div class="vc-map-img-wrap" onclick="openMapModal()">
          <img src="img/TLC Map.png" alt="TLC Parking Map" />
          <span class="vc-map-zoom-hint">Click to enlarge</span>
        </div>
      </div>

  
      <div class="vc vc-pass">
        <div class="vc-card-header">
         
          <span class="vc-card-label">Parking Pass</span>
        </div>
        <div class="vc-pass-body">
          <img
            src="img/pass.png"
            alt="The Learning Commons Parking Pass — eResources Day 2026"
            class="vc-pass-preview" />

          <a href="img/pass.png" download="TLC_Parking_Pass.png" class="vc-pass-download">
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M12 16l-5-5h3V4h4v7h3l-5 5zm-7 4h14v-2H5v2z"/></svg>
            Download Parking Pass
          </a>
        </div>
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
<script src="js/banner.js"></script>
<script src="js/chatbot.js"></script>


<div class="map-modal-overlay" id="mapModal" onclick="closeMapModal(event)">
  <div class="map-modal-box">
    <div class="map-modal-header">
      <div class="map-modal-title">
     
        <span>Parking Map</span>
      </div>
      <button class="map-modal-close" onclick="closeMapModalDirect()">&times;</button>
    </div>
    <img src="img/TLC Map.png" alt="TLC Parking Map Full View" class="map-modal-img" />
  </div>
</div>

<script>
  function openMapModal() {
    document.getElementById('mapModal').classList.add('open');
    document.body.style.overflow = 'hidden';
  }
  function closeMapModal(e) {
    if (e.target === document.getElementById('mapModal')) {
      closeMapModalDirect();
    }
  }
  function closeMapModalDirect() {
    document.getElementById('mapModal').classList.remove('open');
    document.body.style.overflow = '';
  }
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeMapModalDirect();
  });
</script>

</body>
</html>