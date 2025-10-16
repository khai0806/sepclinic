<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hubungi Kami - SepClinic</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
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
            height: 60vh;
            display: flex;
            align-items: center;
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), 
                        url('https://images.unsplash.com/photo-1586773860418-d37222d8fce3?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2073&q=80') center/cover no-repeat;
            color: white;
            padding: 0 5%;
            margin-top: 80px;
            text-align: center;
        }

        .hero-content {
            max-width: 800px;
            margin: 0 auto;
        }

        .hero h1 {
            font-size: 3rem;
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
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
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

        /* Map Container */
        .map-container {
            height: 400px;
            margin: 40px 0;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--shadow);
        }

        .map-container iframe {
            width: 100%;
            height: 100%;
            border: none;
        }

        /* Contact Container */
        .contact-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
            margin-bottom: 80px;
        }

        .contact-card {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: var(--shadow);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .contact-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, var(--primary) 0%, var(--accent) 100%);
        }

        .contact-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .contact-card h2 {
            color: var(--primary);
            margin-bottom: 20px;
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .contact-card h2 i {
            font-size: 1.5rem;
        }

        .contact-info {
            margin-bottom: 20px;
        }

        .contact-info h3 {
            color: var(--dark);
            margin-bottom: 8px;
            font-size: 1.1rem;
        }

        .contact-info p, .contact-info a {
            color: #636e72;
            text-decoration: none;
            transition: var(--transition);
        }

        .contact-info a:hover {
            color: var(--primary);
            text-decoration: underline;
        }

        /* Emergency Notice */
        .emergency-notice {
            background: linear-gradient(135deg, #fff8f8, #fff8f8);
            border-left: 4px solid var(--accent);
            padding: 20px;
            margin-top: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
            border-radius: 8px;
            box-shadow: var(--shadow);
        }

        .emergency-notice i {
            color: var(--accent);
            font-size: 1.8rem;
        }

        .emergency-notice h3 {
            color: var(--accent);
            margin-bottom: 5px;
        }

        /* Contact Form */
        .contact-form {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: var(--shadow);
            margin-bottom: 80px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--dark);
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            transition: var(--transition);
            background-color: #f8f9fa;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(0, 168, 168, 0.1);
            background-color: white;
        }

        .form-group textarea {
            height: 150px;
            resize: vertical;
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
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: translateY(-3px);
        }

        .btn i {
            margin-right: 10px;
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

        .footer-contact {
            color: #ccc;
        }

        .footer-contact li {
            margin-bottom: 10px;
            display: flex;
            align-items: flex-start;
        }

        .footer-contact i {
            margin-right: 10px;
            color: var(--primary);
            margin-top: 3px;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: #aaa;
        }

        .footer-bottom a {
            color: #aaa;
            text-decoration: none;
        }

        .footer-bottom a:hover {
            color: white;
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .hero h1 {
                font-size: 2.5rem;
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

            .contact-container {
                grid-template-columns: 1fr;
            }

            .section-title h2 {
                font-size: 2rem;
            }

            .hero {
                height: 40vh;
                min-height: 350px;
            }
            
            .contact-form {
                padding: 30px;
            }
            
            .hero-buttons {
                flex-direction: column;
                align-items: center;
            }
        }

        @media (max-width: 576px) {
            .hero {
                height: 35vh;
                min-height: 300px;
            }

            .hero h1 {
                font-size: 2rem;
            }

            .hero p {
                font-size: 1.1rem;
            }

            .section {
                padding: 60px 16px;
            }
            
            .contact-form {
                padding: 20px;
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
            <a href="index.php" class="nav-link">Utama</a>
            <a href="service_page.php" class="nav-link">Perkhidmatan</a>
            <a href="doctor_page.php" class="nav-link">Doktor</a>
            <a href="about_page.php" class="nav-link">Tentang Kami</a>
            <a href="contact.php" class="nav-link active">Hubungi</a>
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
        <a href="index.php" class="nav-link">Utama</a>
        <a href="service_page.php" class="nav-link">Perkhidmatan</a> 
        <a href="doctor_page.php" class="nav-link">Doktor</a>
        <a href="about_page.php" class="nav-link">Tentang Kami</a>
        <a href="contact.php" class="nav-link active">Hubungi</a>
        <a href="admin_login.php" class="navbar-cta">ADMIN</a>
    </div>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Hubungi Kami</h1>
            <p>Kami di sini untuk membantu anda dengan semua keperluan penjagaan kesihatan anda</p>
            <div class="hero-buttons">
                <a href="#contact-form" class="btn btn-primary">
                    <i class="fas fa-paper-plane"></i> Hantar Mesej
                </a>
                <a href="tel:+601159591066" class="btn btn-secondary">
                    <i class="fas fa-phone-alt"></i> Hubungi Sekarang
                </a>
            </div>
        </div>
    </section>

    <!-- Contact Information Section -->
    <section class="container">
        <div class="map-container">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3986.565271171052!2d101.74772231533095!3d2.890626457801076!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31cdc9e5a5b3f4a1%3A0x3a7f6a1f5b0e3b1f!2sJenderam%20Hilir%2C%2043800%20Sepang%2C%20Selangor!5e0!3m2!1sen!2smy!4v1620000000000!5m2!1sen!2smy" 
                    allowfullscreen="" loading="lazy"></iframe>
        </div>
        
        <div class="contact-container">
            <div class="contact-card">
                <h2><i class="fas fa-map-marker-alt"></i> Lokasi</h2>
                <div class="contact-info">
                    <h3>Alamat</h3>
                    <p>Klinik Kesihatan Dengkil, Batu 30 Jalan Kajang/Dengkil<br>
                    43800 Dengkil Sepang, 43800 Dengkil Selangor</p>
                </div>
                <div class="contact-info">
                    <h3>Peta Kampus</h3>
                    <a href="#"><i class="fas fa-download"></i> Muat Turun Peta Kampus (PDF)</a>
                </div>
            </div>
            
            <div class="contact-card">
                <h2><i class="fas fa-phone-alt"></i> Hubungi</h2>
                <div class="contact-info">
                    <h3>Telefon Klinik</h3>
                    <p><a href="tel:+60387686355"><i class="fas fa-phone"></i> +603 8768 6355</a></p>
                </div>
                <div class="contact-info">
                    <h3>Hubungan Kecemasan</h3>
                    <p><a href="tel:+60123456789"><i class="fas fa-ambulance"></i> +6012 345 6789</a></p>
                </div>
                <div class="contact-info">
                    <h3>E-mel</h3>
                    <p><a href="mailto:info@sepclinic.com"><i class="fas fa-envelope"></i> info@sepclinic.com</a></p>
                </div>
            </div>
            
            <div class="contact-card">
                <h2><i class="far fa-clock"></i> Waktu Operasi</h2>
                <div class="contact-info">
                    <h3>Waktu Operasi</h3>
                    <p>Isnin - Jumaat: 8:00 PG - 8:00 MLM</p>
                    <p>Sabtu: 9:00 PG - 5:00 PTG</p>
                    <p>Ahad: Tutup</p>
                </div>
                
                <div class="emergency-notice">
                    <i class="fas fa-exclamation-triangle"></i>
                    <div>
                        <h3>Kecemasan Selepas Waktu Operasi</h3>
                        <p>Hubungi Warden Asrama di <a href="tel:+60198765432">+6019 876 5432</a></p>
                    </div>
                </div>
            </div>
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

        // Form handling
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = {
                name: document.getElementById('name').value,
                email: document.getElementById('email').value,
                phone: document.getElementById('phone').value,
                subject: document.getElementById('subject').value,
                message: document.getElementById('message').value
            };
            
            // In a real implementation, you would send this data to a server
            console.log('Form submitted:', formData);
            
            // Show success message
            alert(`Terima kasih, ${formData.name}! Mesej anda telah dihantar. Kami akan menghubungi anda tidak lama lagi.`);
            
            // Reset form
            this.reset();
        });

        // Simple animation for contact cards
        document.querySelectorAll('.contact-card').forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'all 0.5s ease ' + (index * 0.1) + 's';
            
            setTimeout(() => {
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, 100);
        });

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>
</body>
</html>