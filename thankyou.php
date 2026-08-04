<?php ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

<style>
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
  }

  body {
    background: #edf1eb;
    overflow-x: hidden;
  }

  /* Background */

  .thankyou-page {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 30px;
    position: relative;
    overflow: hidden;
    background: linear-gradient(135deg, #f6f7f2, #eef3ea);
  }

  /* Left Triangle */

  .thankyou-page:before {
    content: "";
    position: absolute;
    left: 0;
    top: 0;
    width: 35%;
    height: 100%;
    background: #dca600;
    clip-path: polygon(0 0, 100% 0, 0 100%);
    z-index: 0;
  }

  /* Right Triangle */

  .thankyou-page:after {
    content: "";
    position: absolute;
    right: 0;
    bottom: 0;
    width: 35%;
    height: 100%;
    background: #00c98d;
    clip-path: polygon(100% 0, 100% 100%, 0 100%);
    z-index: 0;
  }

  /* Floating Icons */

  .bg-icons {
    position: absolute;
    inset: 0;
    overflow: hidden;
    pointer-events: none;
    z-index: 1;
  }

  .bg-icons i {
    position: absolute;
    color: rgba(255, 255, 255, .20);
    animation: floatIcon linear infinite;
  }

  .bg-icons i:nth-child(1) {
    left: 5%;
    top: 100%;
    font-size: 60px;
    animation-duration: 18s;
  }

  .bg-icons i:nth-child(2) {
    left: 15%;
    top: 100%;
    font-size: 80px;
    animation-duration: 20s;
  }

  .bg-icons i:nth-child(3) {
    left: 30%;
    top: 100%;
    font-size: 70px;
    animation-duration: 22s;
  }

  .bg-icons i:nth-child(4) {
    left: 45%;
    top: 100%;
    font-size: 90px;
    animation-duration: 24s;
  }

  .bg-icons i:nth-child(5) {
    left: 65%;
    top: 100%;
    font-size: 75px;
    animation-duration: 19s;
  }

  .bg-icons i:nth-child(6) {
    left: 85%;
    top: 100%;
    font-size: 65px;
    animation-duration: 21s;
  }

  @keyframes floatIcon {

    0% {
      transform: translateY(0) rotate(0deg);
      opacity: 0;
    }

    20% {
      opacity: .20;
    }

    100% {
      transform: translateY(-130vh) rotate(360deg);
      opacity: 0;
    }

  }

  /* Glow */

  .glow {
    position: absolute;
    border-radius: 50%;
    filter: blur(90px);
    animation: glow 8s infinite ease-in-out;
    z-index: 0;
  }

  .glow1 {
    width: 250px;
    height: 250px;
    background: rgba(0, 201, 141, .25);
    left: 5%;
    top: 10%;
  }

  .glow2 {
    width: 350px;
    height: 350px;
    background: rgba(220, 166, 0, .25);
    right: 5%;
    bottom: 5%;
  }

  @keyframes glow {

    0%,
    100% {
      transform: scale(1);
    }

    50% {
      transform: scale(1.3);
    }

  }

  /* Card */

  .success-card {
    position: relative;
    z-index: 5;
    width: 1000px;
    max-width: 100%;
    background: #fff;
    border-radius: 25px;
    padding: 50px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, .08);
    animation: cardShow .8s ease,
      floatingCard 5s infinite ease-in-out;
  }

  @keyframes cardShow {

    from {
      opacity: 0;
      transform: translateY(40px);
    }

    to {
      opacity: 1;
      transform: translateY(0);
    }

  }

  @keyframes floatingCard {

    0%,
    100% {
      transform: translateY(0);
    }

    50% {
      transform: translateY(-10px);
    }

  }

  /* Success Message */

  .success-box {
    background: linear-gradient(135deg, #00c98d, #00a86b);
    border-radius: 20px;
    padding: 30px;
    display: flex;
    align-items: center;
    gap: 20px;
    color: #fff;
    margin-bottom: 35px;
    position: relative;
    overflow: hidden;
  }

  .success-box:before {
    content: "";
    position: absolute;
    width: 180px;
    height: 180px;
    border-radius: 50%;
    background: rgba(255, 255, 255, .08);
    right: -60px;
    top: -60px;
  }

  .success-icon {
    width: 90px;
    height: 90px;
    background: #fff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 40px;
    color: #00c98d;
    flex-shrink: 0;
    animation: bounce 2s infinite;
  }

  @keyframes bounce {

    0%,
    100% {
      transform: translateY(0);
    }

    50% {
      transform: translateY(-8px);
    }

  }

  .success-content h1 {
    font-size: 42px;
    margin-bottom: 10px;
  }

  .success-content p {
    line-height: 1.8;
    font-size: 16px;
  }

  /* Buttons */

  .button-grid {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 15px;
    margin-top: 30px;
  }

  .button-grid a {
    text-decoration: none;
    padding: 15px 25px;
    border-radius: 10px;
    font-weight: 600;
    color: #fff;
    transition: .4s;
  }

  .button-grid a:hover {
    transform: translateY(-5px);
  }

  .download {
    background: #ff9800;
  }

  .enquiry {
    background: #2196f3;
  }

  .whatsapp {
    background: #25d366;
  }

  .home {
    background: #111827;
  }

  /* Contact */

  .contact-box {
    margin-top: 35px;
    background: #f8f8f8;
    padding: 30px;
    border-radius: 15px;
  }

  .contact-box h3 {
    margin-bottom: 20px;
    color: #111827;
  }

  .contact-box p {
    margin: 15px 0;
    font-size: 16px;
    color: #444;
  }

  .contact-box i {
    width: 30px;
    color: #00c98d;
  }

  .submitted-box {
    background: #f7fbf8;
    border: 1px solid rgba(0, 201, 141, .18);
  }

  .submitted-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
  }

  .submitted-item {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 12px 13px;
    border-radius: 10px;
    background: #fff;
    color: #444;
    line-height: 1.5;
  }

  .submitted-item i {
    flex: 0 0 24px;
    margin-top: 3px;
  }

  .submitted-item strong {
    display: block;
    margin-bottom: 2px;
    color: #111827;
  }

  .submitted-item.full {
    grid-column: 1 / -1;
  }

  .mail-note {
    margin-top: 14px;
    padding: 12px 14px;
    border-radius: 10px;
    background: rgba(0, 201, 141, .1);
    color: #155c44;
    font-size: 14px;
    line-height: 1.6;
  }

  /* Social */

  .social {
    margin-top: 30px;
    text-align: center;
  }

  .social h3 {
    margin-bottom: 15px;
  }

  .social-links {
    display: flex;
    justify-content: center;
    gap: 12px;
    flex-wrap: wrap;
  }

  .social-links a {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    text-decoration: none;
    font-size: 20px;
    transition: .4s;
  }

  .social-links a:hover {
    transform: scale(1.1);
  }

  .fb {
    background: #1877f2;
  }

  .insta {
    background: #e1306c;
  }

  .linkedin {
    background: #0077b5;
  }

  .youtube {
    background: #ff0000;
  }

  /* Responsive */

  @media(max-width:768px) {

    .success-card {
      padding: 25px;
    }

    .success-box {
      flex-direction: column;
      text-align: center;
    }

    .success-content h1 {
      font-size: 30px;
    }

    .button-grid a {
      width: 100%;
      text-align: center;
    }

    .submitted-grid {
      grid-template-columns: 1fr;
    }

  }
</style>
<div class="thankyou-page">

  <div class="bg-icons">
    <i class="fab fa-facebook-f"></i>
    <i class="fab fa-instagram"></i>
    <i class="fab fa-linkedin-in"></i>
    <i class="fab fa-whatsapp"></i>
    <i class="fab fa-youtube"></i>
    <i class="fas fa-envelope"></i>
  </div>

  <div class="glow glow1"></div>
  <div class="glow glow2"></div>

  <div class="success-card">

    <div class="success-box">

      <div class="success-icon">
        <i class="fa-solid fa-check"></i>
      </div>

      <div class="success-content">
        <h1>Thank You!</h1>

        <p>
          Your enquiry has been submitted successfully.<br>
          Our team will contact you shortly.<br>
          Thank you for showing interest in Mohindra Pharmaceutical Foil Printing Machine.
        </p>

      </div>

    </div>

    <div class="button-grid">

      <a href="catalog.pdf" download class="download">
        <i class="fa-solid fa-download"></i>
        Download Catalog Again
      </a>

      <a href="contact.php" class="enquiry">
        <i class="fa-solid fa-paper-plane"></i>
        Send Enquiry Again
      </a>

      <a href="https://wa.me/919988440777" target="_blank" class="whatsapp">
        <i class="fab fa-whatsapp"></i>
        WhatsApp Us
      </a>

      <a href="../" class="home">
        <i class="fa-solid fa-house"></i>
        Back To Home
      </a>

    </div>

    <div class="social">

      <h3>Follow Us</h3>

      <div class="social-links">

        <a href="https://www.facebook.com/mohindramechanicalworksdelhi/" class="fb">
          <i class="fab fa-facebook-f"></i>
        </a>

        <a href="https://www.instagram.com/mohindramechanical/" class="insta">
          <i class="fab fa-instagram"></i>
        </a>

        <a href="#" class="linkedin">
          <i class="fab fa-linkedin-in"></i>
        </a>

        <a href="https://www.youtube.com/@mohindramechanicalworks" class="youtube">
          <i class="fab fa-youtube"></i>
        </a>

      </div>

    </div>

    <div class="contact-box">

      <h3>Contact Information</h3>

      <p>
        <i class="fa-solid fa-location-dot"></i>
        RZ-73, Nursingh Garden, Near Khayala Village, New Delhi - 110018
      </p>

      <p>
        <i class="fa-solid fa-phone"></i>
        +91-99884 40777
      </p>

      <p>
        <i class="fab fa-whatsapp"></i>
        WhatsApp: +91-99884 40777
      </p>

      <p>
        <i class="fa-solid fa-envelope"></i>
        info@mohindraroto.com
      </p>

    </div>

  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.3/dist/confetti.browser.min.js"></script>

<script>
  window.onload = function() {

    confetti({
      particleCount: 250,
      spread: 180,
      origin: {
        y: 0.6
      }
    });

    setInterval(function() {

      confetti({
        particleCount: 25,
        spread: 60,
        origin: {
          x: Math.random(),
          y: Math.random() - 0.2
        }
      });

    }, 3000);

  };
</script>