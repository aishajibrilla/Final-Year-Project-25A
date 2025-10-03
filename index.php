<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>VentureSync - Where Innovation Meets Investment</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    body {
      font-family: 'Inter', sans-serif;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      min-height: 100vh;
      color: #333;
    }
    /* NAVBAR */
    .navbar {
      width: 100%;
      padding: 20px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
      position: fixed;
      top: 0;
      left: 0;
      z-index: 10;
      color: white;
    }
    .nav-logo {
      font-weight: 800;
      font-size: 24px;
    }
    .nav-banner {
      font-size: 20px;
      font-weight: bold;
    }
    .nav-links a {
      color: white;
      font-weight: 600;
      margin-left: 20px;
      text-decoration: none;
    }
    /* CONTAINER */
    .container {
      max-width: 1200px;
      width: 90%;
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      border-radius: 24px;
      box-shadow: 0 32px 64px rgba(0, 0, 0, 0.1);
      padding: 60px 40px;
      margin: 120px auto 60px;
      text-align: center;
      overflow: hidden;
    }
    /* SLIDER */
    .slider-wrapper {
      margin-bottom: 50px;
      overflow: hidden;
      border-radius: 20px;
      height: 400px;
    }
    .slider {
      position: relative;
      height: 100%;
    }
    .slides {
      display: flex;
      transition: transform 1s ease;
      height: 100%;
    }
    .slide {
      min-width: 100%;
      position: relative;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .slide img {
      max-width: 100%;
      max-height: 100%;
      width: auto;
      height: auto;
      object-fit: contain;
    }
    .caption {
      position: absolute;
      bottom: 30px;
      left: 30px;
      color: white;
      background: rgba(0, 0, 0, 0.7);
      padding: 15px 25px;
      border-radius: 10px;
      font-size: 20px;
      backdrop-filter: blur(10px);
    }
    /* HEADER */
    .header {
      margin-bottom: 50px;
    }
    .logo {
      font-size: 48px;
      font-weight: 800;
      background: linear-gradient(135deg, #667eea, #764ba2);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      margin-bottom: 20px;
      letter-spacing: -2px;
    }
    .tagline {
      font-size: 24px;
      color: #666;
      font-weight: 300;
      margin-bottom: 15px;
    }
    .description {
      font-size: 18px;
      color: #777;
      max-width: 600px;
      margin: 0 auto;
      line-height: 1.6;
    }
    /* USER CARDS */
    .user-types {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 30px;
      margin: 60px 0;
    }
    .user-card {
      background: white;
      border-radius: 20px;
      padding: 40px 30px;
      box-shadow: 0 12px 32px rgba(0, 0, 0, 0.08);
      transition: all 0.4s ease;
      position: relative;
      cursor: pointer;
    }
    .user-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 6px;
      background: var(--accent-color);
      transform: scaleX(0);
      transition: transform 0.3s ease;
    }
    .user-card:hover::before {
      transform: scaleX(1);
    }
    .user-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
    }
    .startup-card {
      --accent-color: #667eea;
    }
    .investor-card {
      --accent-color: #764ba2;
    }
    .mentor-card {
      --accent-color: #f093fb;
    }
    .user-icon {
      width: 80px;
      height: 80px;
      border-radius: 50%;
      background: var(--accent-color);
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 25px;
      font-size: 32px;
      color: white;
      transition: all 0.3s ease;
    }
    .user-card:hover .user-icon {
      transform: scale(1.1);
    }
    .user-title {
      font-size: 28px;
      font-weight: 700;
      color: #333;
      margin-bottom: 15px;
    }
    .user-description {
      color: #666;
      line-height: 1.6;
      font-size: 16px;
      margin-bottom: 25px;
    }
    .cta-button {
      background: var(--accent-color);
      color: white;
      border: none;
      padding: 14px 32px;
      border-radius: 50px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      text-transform: uppercase;
      letter-spacing: 1px;
      text-decoration: none;
      display: inline-block;
    }
    .cta-button:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
      filter: brightness(1.1);
    }
    /* FOOTER */
    .footer {
      background: linear-gradient(135deg, #333 0%, #555 100%);
      color: white;
      padding: 60px 40px 40px;
      margin-top: 80px;
    }
    .footer-content {
      max-width: 1200px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 40px;
      margin-bottom: 40px;
    }
    .footer-section h3 {
      font-size: 20px;
      font-weight: 700;
      margin-bottom: 20px;
      color: #f093fb;
    }
    .footer-section p, .footer-section li {
      color: #ccc;
      line-height: 1.6;
      margin-bottom: 10px;
    }
    .footer-section ul {
      list-style: none;
    }
    .footer-section a {
      color: #ccc;
      text-decoration: none;
      transition: color 0.3s ease;
    }
    .footer-section a:hover {
      color: #f093fb;
    }
    .contact-info {
      display: flex;
      align-items: center;
      margin-bottom: 15px;
    }
    .contact-info span {
      margin-left: 10px;
    }
    .social-links {
      display: flex;
      gap: 20px;
      margin-top: 20px;
    }
    .social-links a {
      width: 40px;
      height: 40px;
      background: rgba(255, 255, 255, 0.1);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 18px;
      transition: all 0.3s ease;
    }
    .social-links a:hover {
      background: #f093fb;
      transform: translateY(-2px);
    }
    .footer-bottom {
      text-align: center;
      padding-top: 40px;
      border-top: 1px solid #666;
      color: #999;
    }
    /* RESPONSIVE */
    @media (max-width: 768px) {
      .nav-banner {
        display: none;
      }
      .nav-links a {
        font-size: 14px;
        margin-left: 10px;
      }
      .slider-wrapper,
      .slider {
        height: 250px;
      }
      .caption {
        font-size: 16px;
        padding: 10px 15px;
      }
      .logo {
        font-size: 36px;
      }
      .tagline {
        font-size: 20px;
      }
      .user-types {
        grid-template-columns: 1fr;
      }
      .user-card {
        padding: 30px 20px;
      }
      .footer-content {
        grid-template-columns: 1fr;
        gap: 30px;
      }
      .footer {
        padding: 40px 20px 30px;
      }
      .social-links {
        justify-content: center;
      }
    }
  </style>
</head>
<body>
  <!-- NAVBAR -->
  <nav class="navbar">
    <div class="nav-logo">VentureSync</div>
    <div class="nav-banner">Where Innovation Meets Investment</div>
    <div class="nav-links">
      <a href="login.php">Login</a>
      <a href="register.php">Register</a>
    </div>
  </nav>
  <!-- Main Container -->
  <div class="container">
    <!-- SLIDER -->
    <div class="slider-wrapper">
      <div class="slider">
        <div class="slides">
          <div class="slide">
            <img src="img/image1.jpg" alt="Startup workspace" />
            <div class="caption">Empowering Startups to Launch and Scale</div>
          </div>
          <div class="slide">
            <img src="img/image.jpg" alt="Investment meeting" />
            <div class="caption">Investors Backing the Future of Innovation</div>
          </div>
          <div class="slide">
            <img src="img/invest.jpg" alt="Mentorship session" />
            <div class="caption">Mentors Guiding the Next Generation</div>
          </div>
        </div>
      </div>
    </div>
    <!-- HEADER -->
    <div class="header">
      <h1 class="logo">VentureSync</h1>
      <p class="tagline">Where Innovation Meets Investment</p>
      <p class="description">
        The premier platform connecting ambitious startups with visionary investors and experienced mentors.
        Build the future together.
      </p>
    </div>
    <!-- USER TYPES -->
    <div class="user-types">
      <div class="user-card startup-card" onclick="selectUserType('startup')">
        <div class="user-icon">🚀</div>
        <h3 class="user-title">Startup</h3>
        <p class="user-description">
          Have a groundbreaking idea? Get the funding and mentorship you need to turn your vision into reality.
          Connect with investors who believe in your mission.
        </p>
        <a class="cta-button" href="startupMainpage.php">Get Funded</a>
      </div>
      <div class="user-card investor-card" onclick="selectUserType('investor')">
        <div class="user-icon">💼</div>
        <h3 class="user-title">Investor</h3>
        <p class="user-description">
          Discover the next unicorn. Access pre-vetted startups with high growth potential and be part of
          the innovation that shapes tomorrow.
        </p>
        <a class="cta-button" href="investorMainpage.php">Find Startups</a>
      </div>
      <div class="user-card mentor-card" onclick="selectUserType('mentor')">
        <div class="user-icon">🎯</div>
        <h3 class="user-title">Mentor</h3>
        <p class="user-description">
          Share your expertise and guide the next generation of entrepreneurs. Help startups navigate
          challenges and accelerate their growth journey.
        </p>
        <a class="cta-button" href="#mentor">Start Mentoring</a>
      </div>
    </div>
  </div>
  <!-- FOOTER -->
  <footer class="footer">
    <div class="footer-content">
      <div class="footer-section">
        <h3>Contact Information</h3>
        <div class="contact-info">
          <span>📧</span>
          <span>hello@venturesync.com</span>
        </div>
        <div class="contact-info">
          <span>📞</span>
          <span>+234 8039900095 </span>
        </div>
        <div class="contact-info">
          <span>📍</span>
          <span>House No 18, Road 22 Kado Estate, Abuja</span>
        </div>
        <div class="social-links">
          <a href="#" aria-label="Twitter">🐦</a>
          <a href="#" aria-label="LinkedIn">💼</a>
          <a href="#" aria-label="Facebook">📘</a>
          <a href="#" aria-label="Instagram">📷</a>
        </div>
      </div>
      <div class="footer-section">
        <h3>Quick Links</h3>
        <ul>
          <li><a href="#about">About Us</a></li>
          <li><a href="#how-it-works">How It Works</a></li>
          <li><a href="#success-stories">Success Stories</a></li>
          <li><a href="#blog">Blog</a></li>
          <li><a href="#careers">Careers</a></li>
        </ul>
      </div>
      <div class="footer-section">
        <h3>For Startups</h3>
        <ul>
          <li><a href="#startup-guide">Getting Started</a></li>
          <li><a href="#funding-tips">Funding Tips</a></li>
          <li><a href="#pitch-deck">Pitch Deck Builder</a></li>
          <li><a href="#resources">Resources</a></li>
          <li><a href="#community">Community</a></li>
        </ul>
      </div>
      <div class="footer-section">
        <h3>For Investors</h3>
        <ul>
          <li><a href="#deal-flow">Deal Flow</a></li>
          <li><a href="#due-diligence">Due Diligence Tools</a></li>
          <li><a href="#portfolio">Portfolio Management</a></li>
          <li><a href="#market-insights">Market Insights</a></li>
          <li><a href="#investor-network">Investor Network</a></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <p>&copy; 2025 VentureSync. All rights reserved. | <a href="#privacy">Privacy Policy</a> | <a href="#terms">Terms of Service</a></p>
    </div>
  </footer>
  <!-- SCRIPT -->
  <script>
    function selectUserType(type) {
      const cards = document.querySelectorAll('.user-card');
      cards.forEach(card => {
        card.style.transform = 'scale(0.95)';
        setTimeout(() => {
          card.style.transform = '';
        }, 150);
      });
    }
    let currentIndex = 0;
    const slides = document.querySelector(".slides");
    const totalSlides = slides.children.length;
    setInterval(() => {
      currentIndex = (currentIndex + 1) % totalSlides;
      slides.style.transform = `translateX(-${currentIndex * 100}%)`;
    }, 4000);
  </script>
</body>
</html>
