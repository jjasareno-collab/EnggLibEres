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
<script type="text/javascript"
        src="https://cdn.jsdelivr.net/npm/@emailjs/browser@4/dist/email.min.js">
</script>
<script type="text/javascript">
   (function(){
      emailjs.init({
        publicKey: "5Zov86kEpFw5hzup4",
      });
   })();
</script>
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
      <a href="venue.php">Venue</a>
      <a href="partners.php">Partners</a>
      <a href="contact.php" class="nav-active">Contact Us</a>
      <a href="invitation.php">Invitation</a>
    </nav>
  </div>
</header>


<section class="page-banner page-banner--contact" id="about">
  <div class="page-banner-bg"></div>
  <div class="page-banner-scan"></div>
  <canvas class="page-banner-canvas" id="bannerCanvas"></canvas>


  <h1 class="page-banner-title">
    <span class="title-word">Contact Us</span>
    <span class="title-bar"></span>
  </h1>
  
</section>


<section class="contact-section" id="contact">
  <div class="container contact-inner">
    <div class="contact-info">
      <h2>Get in Touch</h2>
      <p>Have questions, concerns, or inquiries about eResources Day 2026? We'd be happy to assist you. Please complete the form, <br>and we will get back to you as soon as possible.
</p>
      <div class="contact-detail"><span><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20" fill="#000000"><path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4-8 5-8-5V6l8 5 8-5v2z"/></svg></span><a href="mailto:library@engglib.upd.edu.ph">library@engglib.upd.edu.ph</a></div>
      <div class="contact-detail"><span><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20" fill="#000000"><path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/></svg></span><span>(+63 2) 8981 8500 loc. 3257-58</span></div>

    </div>
    <form class="contact-form" id="contactForm">
      <div class="form-group">
        <label for="name">Full Name</label>
        <input type="text" id="name" name="name" placeholder=" e.g. Dela Cruz, Juan A." required />
      </div>
      <div class="form-group">
        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" placeholder="Please provide an active email address" required />
      </div>
      <div class="form-group">
        <label for="subject">Subject</label>
        <input type="text" id="subject" name="subject" placeholder="" />
      </div>
      <div class="form-group">
        <label for="message">Message</label>
        <textarea id="message" name="message" rows="4" placeholder="Type your question, concern, or request here." required></textarea>
      </div>
      <button type="submit" class="form-submit" onclick="sendEmail()">Send Message →</button>
      <div class="form-feedback" id="formFeedback"></div>
    </form>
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
</div>

<script src="js/banner.js"></script>
<script src="js/chatbot.js"></script>

<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/@emailjs/browser@4/dist/email.min.js"></script>

<script type="text/javascript">
  // Initialize EmailJS with your Public Key
  (function() {
      emailjs.init({
          publicKey: "N8Vzbb_TI83JmBaTR",
      });
  })();

  // Handle form submission
  document.getElementById('contact-form').addEventListener('submit', function(event) {
      event.preventDefault(); // Prevent standard page reload

      // Send form data using your Service ID and Template ID
      emailjs.sendForm('service_b48n6ko', 'template_ttlgtky', this)
          .then(function() {
              alert('Email sent successfully!');
          }, function(error) {
              alert('Failed to send email. Error: ' + JSON.stringify(error));
          });
  });
</script>
</body>
</html>
