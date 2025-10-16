<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - SepClinic</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        <?php
        // PHP data for the clinic
        $clinicInfo = [
            'name' => "SepClinic",
            'established' => "2010",
            'serves' => "semua pelajar dan kakitangan berdaftar di Kolej Kediaman Sepang",
            'mission' => "Menyediakan perkhidmatan penjagaan kesihatan yang pantas, berpatutan dan mesra pelajar",
            'vision' => "Menjadi penyedia penjagaan kesihatan kampus terkemuka yang mempromosikan kesejahteraan pelajar",
            'partnerships' => [
                "Hospital Besar Sepang - Rujukan kecemasan",
                "Pusat Kesihatan Universiti - Program kesihatan bersama",
                "Bulan Sabit Merah - Kempen pendermaan darah"
            ],
            'services' => [
                "Konsultasi perubatan umum",
                "Penjagaan kecemasan 24/7",
                "Kaunseling kesihatan mental",
                "Program vaksinasi",
                "Bengkel pendidikan kesihatan"
            ]
        ];

        $gallery = [
            'https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2053&q=80' => "Bangunan klinik kami",
            'https://images.unsplash.com/photo-1576091160399-112ba8d25d1f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80' => "Kempen kesedaran kesihatan tahunan",
            'https://images.unsplash.com/photo-1615461066841-6116e61058f4?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2080&q=80' => "Kempen pendermaan darah dengan Bulan Sabit Merah",
            'https://images.unsplash.com/photo-1582750433449-648ed127bb54?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2069&q=80' => "Pasukan perubatan kami"
        ];
        ?>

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
                        url('https://images.unsplash.com/photo-1579684385127-1ef15d508118?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80') center/cover no-repeat;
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

        /* About Container */
        .about-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            align-items: center;
            margin-bottom: 80px;
        }

        .about-image {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--shadow);
            height: 450px;
        }

        .about-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: var(--transition);
        }

        .about-image:hover img {
            transform: scale(1.05);
        }

        .about-content h2 {
            color: var(--primary);
            margin-bottom: 20px;
            font-size: 2rem;
        }

        .about-content p {
            margin-bottom: 20px;
            font-size: 1.1rem;
        }

        /* Highlight Box */
        .highlight-box {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: var(--shadow);
            margin-bottom: 80px;
            border-left: 5px solid var(--primary);
        }

        .highlight-box h3 {
            color: var(--primary);
            margin-bottom: 20px;
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .highlight-box p {
            font-size: 1.1rem;
            line-height: 1.8;
        }

        /* Grid Container */
        .grid-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
            margin-bottom: 80px;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: var(--shadow);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, var(--primary) 0%, var(--accent) 100%);
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .card h3 {
            color: var(--primary);
            margin-bottom: 20px;
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card h3 i {
            font-size: 1.5rem;
        }

        .card ul {
            list-style-position: inside;
            padding-left: 5px;
        }

        .card li {
            margin-bottom: 12px;
            padding-left: 10px;
            position: relative;
        }

        .card li::before {
            content: '✓';
            color: var(--primary);
            font-weight: bold;
            position: absolute;
            left: -15px;
        }

        /* Gallery */
        .gallery {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 80px;
        }

        .gallery-item {
            position: relative;
            border-radius: 12px;
            overflow: hidden;
            height: 250px;
            box-shadow: var(--shadow);
            transition: var(--transition);
        }

        .gallery-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
        }

        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: var(--transition);
        }

        .gallery-item:hover img {
            transform: scale(1.1);
        }

        .gallery-caption {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(transparent, rgba(0, 0, 0, 0.8));
            color: white;
            padding: 20px;
            transform: translateY(100%);
            transition: var(--transition);
        }

        .gallery-item:hover .gallery-caption {
            transform: translateY(0);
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
            
            .about-container {
                gap: 30px;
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

            .about-container {
                grid-template-columns: 1fr;
            }

            .section-title h2 {
                font-size: 2rem;
            }

            .hero {
                height: 40vh;
                min-height: 350px;
            }
            
            .grid-container {
                grid-template-columns: 1fr;
            }
            
            .gallery {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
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
            
            .highlight-box, .card {
                padding: 25px;
            }
            
            .gallery {
                grid-template-columns: 1fr;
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
            <a href="about_page.php" class="nav-link active">Tentang Kami</a>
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
        <a href="index.php" class="nav-link">Utama</a>
        <a href="service_page.php" class="nav-link">Perkhidmatan</a>
        <a href="doctor_page.php" class="nav-link">Doktor</a>
        <a href="about_page.php" class="nav-link active">Tentang Kami</a>
        <a href="contact.php" class="nav-link">Hubungi</a>
        <a href="admin_login.php" class="navbar-cta">ADMIN</a>
    </div>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Tentang Klinik Kami</h1>
            <p>Didedikasikan untuk memenuhi keperluan kesihatan komuniti kampus kami</p>
        </div>
    </section>

    <!-- About Section -->
    <section class="container">
        <div class="about-container">
            <div class="about-image">
                <img src="https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2053&q=80" alt="<?php echo $clinicInfo['name']; ?>">
            </div>
            <div class="about-content">
                <h2>Kisah Kami</h2>
                <p>Ditubuhkan pada tahun <?php echo $clinicInfo['established']; ?>, <?php echo $clinicInfo['name']; ?> telah menyediakan perkhidmatan penjagaan kesihatan berkualiti kepada komuniti kampus kami selama lebih <?php echo date('Y') - $clinicInfo['established']; ?> tahun.</p>
                <p>Kami berbangga untuk melayani <?php echo $clinicInfo['serves']; ?> dengan penjagaan perubatan yang komprehensif yang disesuaikan dengan keperluan pelajar dan kakitangan.</p>
                <a href="service_page.php" class="btn btn-primary">
                    <i class="fas fa-medkit"></i> Perkhidmatan Kami
                </a>
            </div>
        </div>

        <!-- Mission Section -->
        <div class="highlight-box">
            <h3><i class="fas fa-bullseye"></i> Misi Kami</h3>
            <p><?php echo $clinicInfo['mission']; ?></p>
            
            <h3 style="margin-top: 30px;"><i class="fas fa-eye"></i> Visi Kami</h3>
            <p><?php echo $clinicInfo['vision']; ?></p>
        </div>

        <!-- Services and Partnerships -->
        <div class="section-title">
            <h2>Apa Yang Kami Tawarkan</h2>
            <p>Kami komited untuk menyediakan penjagaan kesihatan yang komprehensif dan berkualiti</p>
        </div>
        
        <div class="grid-container">
            <div class="card">
                <h3><i class="fas fa-medkit"></i> Perkhidmatan Kami</h3>
                <ul>
                    <?php foreach ($clinicInfo['services'] as $service): ?>
                        <li><?php echo $service; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            
            <div class="card">
                <h3><i class="fas fa-handshake"></i> Perkongsian</h3>
                <ul>
                    <?php foreach ($clinicInfo['partnerships'] as $partner): ?>
                        <li><?php echo $partner; ?></li>
                    <?php endforeach; ?>
                </ul>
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

        // Simple animation for gallery items
        document.querySelectorAll('.gallery-item').forEach((item, index) => {
            item.style.transitionDelay = `${index * 0.1}s`;
            item.style.opacity = '0';
            item.style.transform = 'translateY(20px)';
            
            setTimeout(() => {
                item.style.opacity = '1';
                item.style.transform = 'translateY(0)';
            }, 500 + (index * 100));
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