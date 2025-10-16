<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perkhidmatan Kami - SepClinic</title>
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

        .back-home-btn {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            color: white;
            padding: 12px 25px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: var(--transition);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .back-home-btn:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: translateY(-2px);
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
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
            margin-bottom: 80px;
        }

        .service-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
            position: relative;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .service-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, var(--primary) 0%, var(--accent) 100%);
        }

        .service-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            padding: 25px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .service-header i {
            font-size: 1.8rem;
            background: rgba(255, 255, 255, 0.2);
            padding: 12px;
            border-radius: 12px;
        }

        .service-header h3 {
            font-size: 1.4rem;
            font-weight: 600;
        }

        .service-body {
            padding: 25px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .service-description {
            margin-bottom: 20px;
            color: #666;
        }

        .service-details {
            margin-bottom: 25px;
        }

        .service-detail {
            margin-bottom: 12px;
            display: flex;
        }

        .label {
            font-weight: 600;
            color: var(--primary);
            min-width: 100px;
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

        /* Emergency Banner */
        .emergency-banner {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            padding: 40px;
            border-radius: 12px;
            margin-top: 70px;
            text-align: center;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 168, 168, 0.3);
        }

        .emergency-banner::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 200%;
            background: rgba(255, 255, 255, 0.05);
            transform: rotate(30deg);
        }

        .emergency-banner h3 {
            font-size: 1.8rem;
            margin-bottom: 10px;
            position: relative;
        }

        .emergency-banner h3 i {
            color: var(--accent);
            margin-right: 10px;
        }

        .emergency-banner p {
            font-size: 1.1rem;
            position: relative;
        }

        .emergency-banner .phone {
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--accent);
            margin-top: 10px;
            display: inline-block;
            background: rgba(255, 255, 255, 0.1);
            padding: 10px 20px;
            border-radius: 8px;
        }

        /* Features Section */
        .features-section {
            background: var(--white);
            padding: 80px 5%;
            margin-top: 60px;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-top: 50px;
        }

        .feature-card {
            text-align: center;
            padding: 30px 20px;
            border-radius: 12px;
            transition: var(--transition);
            background: var(--light);
            border: 1px solid rgba(0, 168, 168, 0.1);
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow);
        }

        .feature-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #2d3436 0%, #636e72 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    color: white;
    font-size: 1.8rem;
    box-shadow: 0 5px 15px rgba(45, 52, 54, 0.4);
}

        .feature-card h3 {
            margin-bottom: 15px;
            color: var(--primary);
        }

        .feature-card p {
            color: #666;
        }

        /* Testimonials */
        .testimonials {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            padding: 80px 5%;
            color: white;
            text-align: center;
            margin-top: 80px;
        }

        .testimonial {
            font-style: italic;
            color: white;
            max-width: 800px;
            margin: 0 auto 30px;
            font-size: 1.2rem;
            line-height: 1.8;
            position: relative;
        }

        .testimonial::before, .testimonial::after {
            content: '"';
            font-size: 4rem;
            color: rgba(255, 255, 255, 0.3);
            opacity: 0.3;
            position: absolute;
            line-height: 1;
        }

        .testimonial::before {
            top: -20px;
            left: -40px;
        }

        .testimonial::after {
            bottom: -50px;
            right: -40px;
        }

        .patient-info {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }

        .patient-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-weight: 600;
            font-size: 1.2rem;
        }

        .patient-name {
            font-weight: 600;
            color: white;
        }

        .patient-role {
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.9rem;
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

        /* Floating Action */
        .floating-action {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: var(--accent);
            color: white;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            box-shadow: 0 5px 15px rgba(255, 126, 95, 0.4);
            z-index: 100;
            transition: var(--transition);
            text-decoration: none;
        }

        .floating-action:hover {
            transform: scale(1.1);
            background: #ff9a8b;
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

            .services-grid {
                grid-template-columns: 1fr;
            }

            .service-detail {
                flex-direction: column;
            }

            .label {
                min-width: auto;
                margin-bottom: 5px;
            }
        }

        @media (max-width: 576px) {
            .hero h1 {
                font-size: 2rem;
            }

            .section-title h2 {
                font-size: 2rem;
            }

            .service-header {
                flex-direction: column;
                text-align: center;
                gap: 10px;
            }

            .floating-action {
                bottom: 20px;
                right: 20px;
                width: 50px;
                height: 50px;
                font-size: 1.3rem;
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
            <a href="service_page.php" class="nav-link active">Perkhidmatan</a>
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
        <a href="index.php" class="nav-link">Utama</a>
        <a href="service_page.php" class="nav-link active">Perkhidmatan</a>
        <a href="doctor_page.php" class="nav-link">Doktor</a>
        <a href="about_page.php" class="nav-link">Tentang Kami</a>
        <a href="contact.php" class="nav-link">Hubungi</a>
        <a href="admin_login.php" class="navbar-cta">ADMIN</a>
    </div>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Perkhidmatan Perubatan Kami</h1>
            <p>Perkhidmatan penjagaan kesihatan komprehensif yang direka dengan kesejahteraan anda dalam fikiran</p>
        </div>
    </section>

    <!-- Services Section -->
    <section class="container">
        <div class="section-title">
            <h2>Perkhidmatan Kesihatan Kami</h2>
            <p>Kami menawarkan pelbagai perkhidmatan perubatan yang disediakan oleh profesional penjagaan kesihatan yang berpengalaman menggunakan teknologi canggih.</p>
        </div>
        
        <div class="services-grid">
            <?php 
            $services = [
                'Pemeriksaan Umum' => [
                    'icon' => 'fas fa-stethoscope',
                    'description' => 'Pemeriksaan fizikal dan penilaian kesihatan menyeluruh untuk mengesan masalah potensi awal.',
                    'duration' => '30-45 minit',
                    'preparation' => 'Berpuasa 8 jam sebelum temujanji',
                    'price' => 'RM 120'
                ],
                'Penjagaan Pergigian' => [
                    'icon' => 'fas fa-tooth',
                    'description' => 'Perkhidmatan pergigian lengkap termasuk pembersihan, tampalan, dan rawatan kecemasan.',
                    'duration' => '45-60 minit',
                    'preparation' => 'Tiada persediaan khas diperlukan',
                    'price' => 'RM 150-300'
                ],
                'Vaksinasi' => [
                    'icon' => 'fas fa-syringe',
                    'description' => 'Imunisasi untuk semua peringkat umur termasuk vaksin perjalanan dan vaksinasi rutin.',
                    'duration' => '15-30 minit',
                    'preparation' => 'Bawa rekod vaksinasi',
                    'price' => 'RM 50-200'
                ],
            ];

            foreach ($services as $name => $detail): ?>
                <div class="service-card" id="<?php echo strtolower(str_replace(' ', '-', $name)); ?>">
                    <div class="service-header">
                        <i class="<?php echo $detail['icon']; ?>"></i>
                        <h3><?php echo $name; ?></h3>
                    </div>
                    <div class="service-body">
                        <p class="service-description"><?php echo $detail['description']; ?></p>
                        <div class="service-details">
                            <div class="service-detail">
                                <span class="label">Tempoh:</span>
                                <span><?php echo $detail['duration']; ?></span>
                            </div>
                            <div class="service-detail">
                                <span class="label">Persediaan:</span>
                                <span><?php echo $detail['preparation']; ?></span>
                            </div>
                            <div class="service-detail">
                                <span class="label">Harga:</span>
                                <span><?php echo $detail['price']; ?></span>
                            </div>
                        </div>
                        <a href="book_appointment.php?service=<?php echo urlencode($name); ?>" class="btn btn-primary">
                            <i class="fas fa-calendar-check"></i> Tempah Janji Temu
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="emergency-banner">
            <h3><i class="fas fa-exclamation-triangle"></i> Perkhidmatan Kecemasan Tersedia 24/7</h3>
            <p>Penjagaan perubatan segera apabila anda paling memerlukannya</p>
            <div class="phone">03-87686355</div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section">
        <div class="container">
            <div class="section-title">
                <h2>Mengapa Pilih SepClinic</h2>
                <p>Kami komited untuk menyediakan penjagaan kesihatan yang luar biasa dengan faedah utama ini</p>
            </div>
            
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-user-md"></i>
                    </div>
                    <h3>Doktor Pakar</h3>
                    <p>Pasukan kami terdiri daripada profesional perubatan yang berkelayakan tinggi dan berpengalaman.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3>Masa Menunggu Minimum</h3>
                    <p>Kami menghargai masa anda dengan penjadualan yang cekap dan perkhidmatan yang pantas.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-laptop-medical"></i>
                    </div>
                    <h3>Peralatan Moden</h3>
                    <p>Teknologi perubatan canggih untuk diagnosis dan rawatan yang tepat.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-hand-holding-usd"></i>
                    </div>
                    <h3>Penjagaan Mampu Milik</h3>
                    <p>Perkhidmatan penjagaan kesihatan berkualiti pada harga yang kompetitif dan telus.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials">
        <div class="container">
            <h2>Apa Kata Pesakit Kami</h2>
            <p class="testimonial">"SepClinic menyediakan perkhidmatan yang cemerlang dan pantas. Doktor dan kakitangan sangat baik dan profesional. Mereka mengambil masa untuk menerangkan segala-galanya dengan jelas dan membuatkan saya berasa selesa sepanjang lawatan saya. Sangat disyorkan!"</p>
            
            <div class="patient-info">
                <div class="patient-avatar">SR</div>
                <div>
                    <div class="patient-name">Sarah R.</div>
                    <div class="patient-role">Pesakit Tetap</div>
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

    <a href="tel:0312345678" class="floating-action">
        <i class="fas fa-phone"></i>
    </a>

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