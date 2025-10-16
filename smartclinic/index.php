<!DOCTYPE html>
<html lang="ms">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SepClinic | Perkhidmatan Kesihatan Premium</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

    :root {
      --primary: #00a8a8;
      --primary-dark: #008080;
      --secondary: #3a7bd5;
      --accent: #ff7e5f;
      --dark: #2d3436;
      --light: #f8f9fa;
      --gray: #dfe6e9;
      --overlay: rgba(0, 0, 0, 0.6);
      --shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: 'Poppins', sans-serif;
    }

    body {
      color: var(--dark);
      position: relative;
      min-height: 100vh;
      overflow-x: hidden;
      background-color: var(--light);
      line-height: 1.6;
    }

    /* Navbar Styles */
    .navbar {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 80px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 5%;
      background-color: white;
      z-index: 1000;
      box-shadow: var(--shadow);
      transition: var(--transition);
    }

    .navbar.scrolled {
      height: 70px;
      box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    }

    .navbar-brand {
      display: flex;
      align-items: center;
      text-decoration: none;
    }

    .navbar-logo {
      width: 50px;
      height: 50px;
      margin-right: 12px;
      border-radius: 12px;
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-weight: bold;
      font-size: 1.5rem;
      transition: var(--transition);
    }

    .navbar-brand-text {
      color: var(--dark);
      font-size: 1.5rem;
      font-weight: 700;
    }

    .navbar-brand-text span {
      color: var(--primary);
    }

    .navbar-links {
      display: flex;
      align-items: center;
      gap: 30px;
    }

    .nav-link {
      color: var(--dark);
      text-decoration: none;
      font-weight: 500;
      font-size: 1rem;
      transition: var(--transition);
      position: relative;
    }

    .nav-link:hover {
      color: var(--primary);
    }

    .nav-link::after {
      content: '';
      position: absolute;
      bottom: -5px;
      left: 0;
      width: 0;
      height: 2px;
      background: var(--primary);
      transition: var(--transition);
    }

    .nav-link:hover::after {
      width: 100%;
    }

    .nav-link.active {
      color: var(--primary);
      font-weight: 600;
    }

    .nav-link.active::after {
      width: 100%;
    }

    .navbar-cta {
      padding: 12px 24px;
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      border-radius: 8px;
      color: white;
      text-decoration: none;
      font-weight: 600;
      transition: var(--transition);
      box-shadow: 0 4px 15px rgba(0, 168, 168, 0.3);
    }

    .navbar-cta:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 25px rgba(0, 168, 168, 0.4);
      background: linear-gradient(135deg, var(--primary-dark), var(--primary));
    }

    .hamburger {
      display: none;
      cursor: pointer;
      width: 30px;
      height: 20px;
      flex-direction: column;
      justify-content: space-between;
    }

    .hamburger span {
      display: block;
      width: 100%;
      height: 3px;
      background: var(--dark);
      border-radius: 3px;
      transition: var(--transition);
    }

    /* Mobile Menu */
    .mobile-menu {
      position: fixed;
      top: 80px;
      left: 0;
      width: 100%;
      background-color: white;
      padding: 20px 5%;
      display: none;
      flex-direction: column;
      gap: 20px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      z-index: 999;
    }

    .mobile-menu.active {
      display: flex;
    }

    .mobile-menu .nav-link {
      padding: 10px 0;
      border-bottom: 1px solid var(--gray);
    }

    /* Hero Section */
    .hero {
      height: 90vh;
      display: flex;
      align-items: center;
      background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), 
                  url('https://images.unsplash.com/photo-1579684385127-1ef15d508118?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80') center/cover no-repeat;
      color: white;
      padding: 0 5%;
      margin-top: 80px;
    }

    .hero-content {
      max-width: 600px;
    }

    .hero h1 {
      font-size: 3.5rem;
      margin-bottom: 20px;
      line-height: 1.2;
    }

    .hero p {
      font-size: 1.2rem;
      color: #f8f9fa;
      margin-bottom: 30px;
      opacity: 0.9;
    }

    .hero-buttons {
      display: flex;
      gap: 20px;
    }

    /* Main Container */
    .container {
      max-width: 1200px;
      margin: 80px auto;
      padding: 0 5%;
    }

    .section-title {
      text-align: center;
      margin-bottom: 60px;
    }

    .section-title h2 {
      font-size: 2.5rem;
      color: var(--dark);
      margin-bottom: 15px;
    }

    .section-title p {
      color: #2d3436;
      max-width: 700px;
      margin: 0 auto;
    }

    /* Services Grid */
    .services-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 30px;
      margin-bottom: 80px;
    }

    .service-card {
      background: white;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: var(--shadow);
      transition: var(--transition);
    }

    .service-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
    }

    .service-img {
      height: 200px;
      overflow: hidden;
    }

    .service-img img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: var(--transition);
    }

    .service-card:hover .service-img img {
      transform: scale(1.05);
    }

    .service-content {
      padding: 25px;
    }

    .service-content h3 {
      font-size: 1.5rem;
      margin-bottom: 15px;
      color: var(--dark);
    }

    .service-content p {
      color: #666;
      margin-bottom: 20px;
    }

    .service-price {
      font-size: 1.3rem;
      font-weight: 700;
      color: var(--primary);
      margin-bottom: 20px;
    }

    /* Buttons */
    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 14px 28px;
      border-radius: 8px;
      font-weight: 600;
      text-decoration: none;
      transition: var(--transition);
      cursor: pointer;
      border: none;
      font-size: 1rem;
    }

    .btn-primary {
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      color: white;
      box-shadow: 0 4px 15px rgba(0, 168, 168, 0.3);
    }

    .btn-primary:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 25px rgba(0, 168, 168, 0.4);
      background: linear-gradient(135deg, var(--primary-dark), var(--primary));
    }

    .btn-secondary {
      background: white;
      color: var(--primary);
      border: 2px solid var(--primary);
    }

    .btn-secondary:hover {
      background: var(--primary);
      color: white;
    }

    .btn i {
      margin-right: 10px;
    }

    /* Testimonials */
    .testimonials {
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      padding: 80px 5%;
      color: white;
    }

    /* Footer */
    footer {
      background: var(--dark);
      color: white;
      padding: 60px 5% 30px;
    }

    .footer-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 40px;
      margin-bottom: 40px;
    }

    .footer-logo {
      font-size: 1.8rem;
      font-weight: 700;
      margin-bottom: 20px;
    }

    .footer-logo span {
      color: var(--primary);
    }

    .footer-links h3 {
      font-size: 1.3rem;
      margin-bottom: 20px;
      color: var(--primary);
    }

    .footer-links ul {
      list-style: none;
    }

    .footer-links li {
      margin-bottom: 10px;
    }

    .footer-links a {
      color: #ccc;
      text-decoration: none;
      transition: var(--transition);
    }

    .footer-links a:hover {
      color: white;
      padding-left: 5px;
    }

    .footer-bottom {
      text-align: center;
      padding-top: 30px;
      border-top: 1px solid rgba(255, 255, 255, 0.1);
      color: #aaa;
    }

    /* Responsive Design */
    @media (max-width: 992px) {
      .hero h1 {
        font-size: 3rem;
      }
    }

    @media (max-width: 768px) {
      .navbar-links {
        display: none;
      }

      .hamburger {
        display: flex;
      }

      .hero {
        height: auto;
        padding: 100px 5%;
        text-align: center;
      }

      .hero-content {
        margin: 0 auto;
      }

      .hero-buttons {
        flex-direction: column;
        gap: 15px;
      }

      .btn {
        width: 100%;
      }
    }

    @media (max-width: 576px) {
      .hero h1 {
        font-size: 2.5rem;
      }

      .section-title h2 {
        font-size: 2rem;
      }
    }
  </style>
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar">
    <a href="index.php" class="navbar-brand">
      <div class="navbar-logo">SC</div>
      <span class="navbar-brand-text">Sep<span>Clinic</span></span>
    </a>
    
    <div class="navbar-links">
      <a href="index.php" class="nav-link active">Utama</a>
      <a href="service_page.php" class="nav-link">Perkhidmatan</a>
      <a href="doctor_page.php" class="nav-link">Doktor</a>
      <a href="about_page.php" class="nav-link">Tentang Kami</a>
      <a href="contact.php" class="nav-link">Hubungi</a>
      <a href="admin_login.php" class="navbar-cta">ADMIN</a>
    </div>
    
    <div class="hamburger" onclick="toggleMobileMenu()">
      <span></span>
      <span></span>
      <span></span>
    </div>
  </nav>

  <!-- Mobile Menu -->
  <div class="mobile-menu">
    <a href="index.php" class="nav-link active">Utama</a>
    <a href="service_page.php" class="nav-link">Perkhidmatan</a>
    <a href="doctor_page.php" class="nav-link">Doktor</a>
    <a href="about_page.php" class="nav-link">Tentang Kami</a>
    <a href="contact.php" class="nav-link">Hubungi</a>
    <a href="admin_login.php" class="navbar-cta">ADMIN</a>
  </div>

  <!-- Hero Section -->
  <section class="hero">
    <div class="hero-content">
      <h1>Perkhidmatan Kesihatan Demi Kesejahteraan Anda dan Keluarga.</h1>
      <p>Alami rawatan perubatan bertaraf dunia dengan pasukan pakar kami. Kami menyediakan penyelesaian penjagaan kesihatan komprehensif yang disesuaikan dengan keperluan anda.</p>
      <div class="hero-buttons">
        <a href="appointment.php" class="btn btn-primary">
          <i class="fas fa-calendar-check"></i> Tempah Temu Janji
        </a>
        <a href="tel:+601159591066" class="btn btn-secondary">
          <i class="fas fa-phone-alt"></i> Hubungi Di Sini
        </a>
      </div>
    </div>
  </section>

  <!-- Services Section -->
  <section class="container">
    <div class="section-title">
      <h2>Perkhidmatan Kami</h2>
      <p>Kami menawarkan pelbagai perkhidmatan perubatan untuk memenuhi semua keperluan penjagaan kesihatan anda. Pasukan pakar kami berada di sini untuk menyediakan penjagaan peribadi.</p>
    </div>
    
    <div class="services-grid">
      <div class="service-card">
        <div class="service-img">
          <img src="https://images.unsplash.com/photo-1576091160550-2173dba999ef?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" alt="Perundingan Umum">
        </div>
        <div class="service-content">
          <h3>Pemeriksaan Umum</h3>
          <p>Penilaian dan rawatan kesihatan yang menyeluruh untuk penyakit biasa dan keadaan kronik.</p>
         
        </div>
      </div>
      
      <div class="service-card">
        <div class="service-img">
          <img src="https://parthadental.com/wp-content/uploads/2022/10/dental-care1.webp" alt="Penjagaan Gigi">
        </div>
        <div class="service-content">
          <h3>Penjagaan Gigi</h3>
          <p>Perkhidmatan pergigian lengkap termasuk pembersihan, tampalan dan rawatan kecemasan.</p>
        </div>
      </div>
      
      <div class="service-card">
        <div class="service-img">
          <img src="https://images.unsplash.com/photo-1588776814546-1ffcf47267a5?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" alt="Vaksinasi">
        </div>
        <div class="service-content">
          <h3>Vaksinasi</h3>
          <p>Perkhidmatan imunisasi lengkap termasuk vaksin perjalanan dan vaksinasi kanak-kanak.</p>
      </div>
    </div>
  </section>

  <!-- Testimonials Section -->
  <section class="testimonials">
    <div class="container">
      <div class="section-title">
        <h2>Apa Kata Pesakit Kami</h2>
        <p>Jangan hanya percaya kata kami. Ini yang dikatakan oleh pesakit kami mengenai pengalaman mereka di SepClinic.</p>
      </div>
      
      <!-- Kad testimoni akan diletakkan di sini -->
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <div class="container">
      <div class="footer-grid">
        <div class="footer-about">
          <div class="footer-logo">Sep<span>Clinic</span></div>
          <p>Menyediakan perkhidmatan penjagaan kesihatan premium dengan belas kasihan dan kecemerlangan sejak 2010.</p>
        </div>
        
        <div class="footer-links">
          <h3>Pautan Pantas</h3>
          <ul>
            <li><a href="index.php">Utama</a></li>
            <li><a href="service_page.php">Perkhidmatan</a></li>
            <li><a href="doctors.php">Doktor</a></li>
            <li><a href="about.php">Tentang Kami</a></li>
            <li><a href="contact.php">Hubungi</a></li>
          </ul>
        </div>
        
        <div class="footer-links">
          <h3>Perkhidmatan</h3>
          <ul>
            <li><a href="book_appointment.php">Pemeriksaan Umum</a></li>
            <li><a href="book_appointment.php">Penjagaan Gigi</a></li>
            <li><a href="book_appointment.php">Vaksinasi</a></li>
          </ul>
        </div>
        
        <div class="footer-contact">
          <h3>Hubungi Kami</h3>
          <ul>
            <li><i class="fas fa-map-marker-alt"></i> Klinik Kesihatan Dengkil, Batu 30 Jalan Kajang/Dengkil
                        43800 Dengkil Sepang, 43800 Dengkil Selangor</li>
            <li><i class="fas fa-phone-alt"></i> +03-87686355</li>
            <li><i class="fas fa-envelope"></i> info@sepclinic.com</li>
            <li><i class="fas fa-clock"></i> Isnin-Jumaat: 8pg-8mlm, Sabtu: 9pg-5ptg</li>
          </ul>
        </div>
      </div>
      
      <div class="footer-bottom">
        <p>&copy; 2025 SepClinic. Hak Cipta Terpelihara. | <a href="privacy.php">Dasar Privasi</a> | <a href="terms.php">Terma Perkhidmatan</a></p>
      </div>
    </div>
  </footer>

  <script>
    // Mobile Menu Toggle
    function toggleMobileMenu() {
      const mobileMenu = document.querySelector('.mobile-menu');
      const hamburger = document.querySelector('.hamburger');
      
      mobileMenu.classList.toggle('active');
      hamburger.classList.toggle('active');
    }

    // Navbar Scroll Effect
    window.addEventListener('scroll', function() {
      const navbar = document.querySelector('.navbar');
      if (window.scrollY > 20) {
        navbar.classList.add('scrolled');
      } else {
        navbar.classList.remove('scrolled');
      }
    });

    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        e.preventDefault();
        
        document.querySelector(this.getAttribute('href')).scrollIntoView({
          behavior: 'smooth'
        });
      });
    });
  </script>
</body>
</html>