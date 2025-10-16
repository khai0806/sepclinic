<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doktor Kami - SepClinic</title>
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

        /* Today Info */
        .today-info {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 40px;
            text-align: center;
            box-shadow: var(--shadow);
        }

        .today-info h3 {
            font-size: 1.5rem;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .today-info p {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        /* Filter Buttons */
        .filter-buttons {
            display: flex;
            justify-content: center;
            gap: 16px;
            margin-bottom: 40px;
            flex-wrap: wrap;
        }

        .filter-btn {
            padding: 14px 28px;
            border: 2px solid var(--primary);
            border-radius: 8px;
            background: white;
            color: var(--primary);
            cursor: pointer;
            font-weight: 600;
            box-shadow: var(--shadow);
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1rem;
        }

        .filter-btn.active, .filter-btn:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 168, 168, 0.4);
        }

        /* Doctors Grid */
        .doctors-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 30px;
            margin-bottom: 80px;
        }

        .doctor-card {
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

        .doctor-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .doctor-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, var(--primary) 0%, var(--accent) 100%);
        }

        .doctor-header {
            position: relative;
            height: 280px;
            width: 100%;
            overflow: hidden;
        }

        .doctor-photo {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center center;
            display: block;
            transition: var(--transition);
        }

        .doctor-card:hover .doctor-photo {
            transform: scale(1.08);
        }

        .doctor-status {
            position: absolute;
            top: 15px;
            right: 15px;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.85rem;
            z-index: 2;
        }

        .status-available {
            background: #4CAF50;
            color: white;
        }

        .status-off {
            background: #f44336;
            color: white;
        }

        .status-soon {
            background: #FF9800;
            color: white;
        }

        .doctor-role {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            padding: 14px;
            text-align: center;
            font-weight: 600;
            font-size: 0.95rem;
            letter-spacing: 0.5px;
        }

        .doctor-body {
            padding: 28px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .doctor-name {
            font-size: 1.6rem;
            margin-bottom: 8px;
            color: var(--dark);
            font-weight: 600;
        }

        .doctor-specialty {
            color: var(--primary);
            margin-bottom: 20px;
            font-weight: 600;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .doctor-specialty::before {
            content: '🎯';
            font-size: 1.2rem;
        }

        .doctor-detail {
            margin-bottom: 16px;
            display: flex;
            align-items: flex-start;
        }

        .doctor-detail .label {
            font-weight: 600;
            min-width: 150px;
            color: #636e72;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .doctor-detail .label::before {
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            font-size: 0.9rem;
            opacity: 0.7;
        }

        .doctor-detail.interests .label::before { content: '\f005'; }
        .doctor-detail.qualifications .label::before { content: '\f19d'; }
        .doctor-detail.schedule .label::before { content: '\f017'; }

        .doctor-detail .value {
            flex: 1;
            font-size: 0.95rem;
            line-height: 1.5;
        }

        .today-schedule {
            background: linear-gradient(135deg, #e0f7f7, #e0f7f7);
            padding: 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid var(--primary);
            box-shadow: var(--shadow);
        }

        .today-schedule h4 {
            color: var(--dark);
            margin-bottom: 10px;
            font-size: 1rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .today-schedule h4::before {
            content: '🕒';
            font-size: 1.1rem;
        }

        .schedule-day {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px dashed #dfe6e9;
            font-size: 0.95rem;
        }

        .schedule-day:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        /* Weekly Schedule */
        .weekly-schedule {
            margin-top: 20px;
            border-top: 1px solid var(--gray);
            padding-top: 20px;
        }

        .weekly-schedule h4 {
            color: var(--dark);
            margin-bottom: 15px;
            font-size: 1rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .weekly-schedule h4::before {
            content: '\f073';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            font-size: 1rem;
        }

        .schedule-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            padding: 8px 12px;
            border-radius: 6px;
            transition: var(--transition);
        }

        .schedule-item.today {
            background: linear-gradient(135deg, #e0f7f7, #e0f7f7);
            border-left: 3px solid var(--primary);
            font-weight: 600;
        }

        .schedule-item:hover {
            background-color: #f8f9fa;
        }

        .day-name {
            font-weight: 500;
        }

        .day-schedule {
            color: var(--primary);
            font-weight: 500;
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

        .btn-disabled {
            background: #636e72;
            cursor: not-allowed;
            opacity: 0.6;
            box-shadow: none;
        }

        .btn-disabled:hover {
            transform: none;
            box-shadow: none;
            background: #636e72;
            color: white;
            border-color: transparent;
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

            .doctors-grid {
                grid-template-columns: 1fr;
            }

            .doctor-detail {
                flex-direction: column;
                gap: 8px;
            }

            .doctor-detail .label {
                min-width: auto;
            }

            .header-content {
                flex-direction: column;
                gap: 16px;
            }

            .section-title h2 {
                font-size: 2rem;
            }

            .hero {
                height: 40vh;
                min-height: 350px;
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

            .filter-buttons {
                flex-direction: column;
                align-items: center;
            }

            .filter-btn {
                width: 100%;
                max-width: 280px;
                justify-content: center;
            }

            .section {
                padding: 60px 16px;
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
            <a href="doctor_page.php" class="nav-link active">Doktor</a>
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
        <a href="service_page.php" class="nav-link">Perkhidmatan</a>
        <a href="doctor_page.php" class="nav-link active">Doktor</a>
        <a href="about_page.php" class="nav-link">Tentang Kami</a>
        <a href="contact.php" class="nav-link">Hubungi</a>
        <a href="admin_login.php" class="navbar-cta">ADMIN</a>
    </div>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Doktor dan Pakar Perubatan Kami</h1>
            <p>Bertemu dengan pasukan profesional perubatan kami yang berdedikasi untuk penjagaan kesihatan anda</p>
        </div>
    </section>

    <!-- Doctors Section -->
    <section class="container">
        <div class="section-title">
            <h2>Pasukan Perubatan Kami</h2>
            <p>Dikenali dengan kepakaran dan komitmen mereka terhadap penjagaan pesakit yang berkualiti</p>
        </div>

        <!-- Today's Info -->
        <div class="today-info">
            <h3><i class="fas fa-calendar-day"></i> Maklumat Hari Ini</h3>
            <p id="todayDate">Hari ini: <span id="currentDay"></span>, <span id="currentDate"></span></p>
        </div>
        
        <div class="filter-buttons">
            <button class="filter-btn active" onclick="filterDoctors('all')">
                <i class="fas fa-user-md"></i> Semua Doktor
            </button>
            <button class="filter-btn" onclick="filterDoctors('available')">
                <i class="fas fa-check-circle"></i> Tersedia Hari Ini
            </button>
            <button class="filter-btn" onclick="filterDoctors('specialist')">
                <i class="fas fa-stethoscope"></i> Pakar
            </button>
        </div>
        
        <div class="doctors-grid">
            <!-- Doctor 1 -->
            <div class="doctor-card" data-status="available" data-type="general">
                <div class="doctor-header">
                    <img src="https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" alt="Dr. Navindra Nageswaran" class="doctor-photo">
                    <div class="doctor-status status-available">Bertugas Hari Ini</div>
                    <div class="doctor-role">Pengamal Am</div>
                </div>
                <div class="doctor-body">
                    <h3 class="doctor-name">Dr. Navindra Nageswaran</h3>
                    <div class="doctor-specialty">Perubatan Keluarga</div>
                    
                    <div class="doctor-detail interests">
                        <div class="label">Kepakaran:</div>
                        <div class="value">Pengurusan Penyakit Kronik, Kesihatan Belia</div>
                    </div>
                    
                    <div class="doctor-detail qualifications">
                        <div class="label">Kelayakan:</div>
                        <div class="value">MBBS (UM), MMed (FamMed)</div>
                    </div>
                    
                    <div class="today-schedule">
                        <h4>Waktu Bertugas Hari Ini:</h4>
                        <div class="schedule-day">
                            <span>Hari ini</span>
                            <span>9:00 AM - 5:00 PM</span>
                        </div>
                    </div>
                    
                    <div class="weekly-schedule">
                        <h4>Jadual Mingguan:</h4>
                        <div class="schedule-list" id="schedule-1">
                            <!-- Schedule will be populated by JavaScript -->
                        </div>
                    </div>
                    
                    <a href="book_appointment.php?doctor=1" class="btn btn-primary">
                        <i class="fas fa-calendar-check"></i> Tempah Janji Temu
                    </a>
                </div>
            </div>
            
            <!-- Doctor 2 -->
            <div class="doctor-card" data-status="off" data-type="specialist">
                <div class="doctor-header">
                    <img src="https://images.unsplash.com/photo-1559839734-2b71ea197ec2?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" alt="Dr. Asmunni Bin Yahya" class="doctor-photo">
                    <div class="doctor-status status-off">Cuti Hari Ini</div>
                    <div class="doctor-role">Pakar Pediatrik</div>
                </div>
                <div class="doctor-body">
                    <h3 class="doctor-name">Dr. Asmunni Bin Yahya</h3>
                    <div class="doctor-specialty">Kesihatan Kanak-kanak</div>
                    
                    <div class="doctor-detail interests">
                        <div class="label">Kepakaran:</div>
                        <div class="value">Vaksinasi, Perkembangan Kanak-kanak</div>
                    </div>
                    
                    <div class="doctor-detail qualifications">
                        <div class="label">Kelayakan:</div>
                        <div class="value">MD (USM), MRCPCH (UK)</div>
                    </div>
                    
                    <div class="today-schedule">
                        <h4>Waktu Bertugas Hari Ini:</h4>
                        <div class="schedule-day">
                            <span>Hari ini</span>
                            <span>Cuti</span>
                        </div>
                    </div>
                    
                    <div class="weekly-schedule">
                        <h4>Jadual Mingguan:</h4>
                        <div class="schedule-list" id="schedule-2">
                            <!-- Schedule will be populated by JavaScript -->
                        </div>
                    </div>
                    
                    <button class="btn btn-disabled" disabled>
                        <i class="fas fa-calendar-times"></i> Tidak Tersedia
                    </button>
                </div>
            </div>
            
            
            <!-- Doctor 4 -->
            <div class="doctor-card" data-status="available" data-type="specialist">
                <div class="doctor-header">
                    <img src="https://images.unsplash.com/photo-1551601651-2a8555f1a136?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" alt="Dr. Siti Aishah" class="doctor-photo">
                    <div class="doctor-status status-available">Bertugas Hari Ini</div>
                    <div class="doctor-role">Pakar Pergigian</div>
                </div>
                <div class="doctor-body">
                    <h3 class="doctor-name">Dr. Siti Aishah</h3>
                    <div class="doctor-specialty">Pergigian Umum & Pencegahan</div>
                    
                    <div class="doctor-detail interests">
                        <div class="label">Kepakaran:</div>
                        <div class="value">Pembersihan Gigi, Tampalan, Pencegahan</div>
                    </div>
                    
                    <div class="doctor-detail qualifications">
                        <div class="label">Kelayakan:</div>
                        <div class="value">BDS (UM), MSc (Dentistry)</div>
                    </div>
                    
                    <div class="today-schedule">
                        <h4>Waktu Bertugas Hari Ini:</h4>
                        <div class="schedule-day">
                            <span>Hari ini</span>
                            <span>8:00 AM - 4:00 PM</span>
                        </div>
                    </div>
                    
                    <div class="weekly-schedule">
                        <h4>Jadual Mingguan:</h4>
                        <div class="schedule-list" id="schedule-4">
                            <!-- Schedule will be populated by JavaScript -->
                        </div>
                    </div>
                    
                    <a href="book_appointment.php?doctor=5" class="btn btn-primary">
                        <i class="fas fa-calendar-check"></i> Tempah Janji Temu
                    </a>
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

        // Set current date and day
        function setCurrentDate() {
            const now = new Date();
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            const dayNames = {
                'Monday': 'Isnin',
                'Tuesday': 'Selasa', 
                'Wednesday': 'Rabu',
                'Thursday': 'Khamis',
                'Friday': 'Jumaat',
                'Saturday': 'Sabtu',
                'Sunday': 'Ahad'
            };
            
            const englishDay = now.toLocaleDateString('en-US', { weekday: 'long' });
            const malayDay = dayNames[englishDay] || englishDay;
            const dateString = now.toLocaleDateString('ms-MY', { year: 'numeric', month: 'long', day: 'numeric' });
            
            document.getElementById('currentDay').textContent = malayDay;
            document.getElementById('currentDate').textContent = dateString;
        }

        // Filter doctors
        function filterDoctors(filter) {
            const doctorCards = document.querySelectorAll('.doctor-card');
            const filterButtons = document.querySelectorAll('.filter-btn');
            
            // Update active button
            filterButtons.forEach(btn => {
                btn.classList.remove('active');
            });
            event.target.classList.add('active');
            
            // Filter cards
            doctorCards.forEach(card => {
                switch(filter) {
                    case 'all':
                        card.style.display = 'flex';
                        break;
                    case 'available':
                        if (card.dataset.status === 'available') {
                            card.style.display = 'flex';
                        } else {
                            card.style.display = 'none';
                        }
                        break;
                    case 'specialist':
                        if (card.dataset.type === 'specialist') {
                            card.style.display = 'flex';
                        } else {
                            card.style.display = 'none';
                        }
                        break;
                }
            });
        }

        // Generate weekly schedules for doctors
        function generateWeeklySchedules() {
            const schedules = {
                1: [
                    { day: 'Isnin', time: '9:00 AM - 5:00 PM' },
                    { day: 'Selasa', time: 'Cuti' },
                    { day: 'Rabu', time: '9:00 AM - 5:00 PM' },
                    { day: 'Khamis', time: 'Cuti' },
                    { day: 'Jumaat', time: '9:00 AM - 5:00 PM' },
                    { day: 'Sabtu', time: '9:00 AM - 1:00 PM' },
                    { day: 'Ahad', time: 'Cuti' }
                ],
                2: [
                    { day: 'Isnin', time: 'Cuti' },
                    { day: 'Selasa', time: '10:00 AM - 6:00 PM' },
                    { day: 'Rabu', time: 'Cuti' },
                    { day: 'Khamis', time: '10:00 AM - 6:00 PM' },
                    { day: 'Jumaat', time: 'Cuti' },
                    { day: 'Sabtu', time: '10:00 AM - 2:00 PM' },
                    { day: 'Ahad', time: 'Cuti' }
                ],
                3: [
                    { day: 'Isnin', time: '10:00 AM - 6:00 PM' },
                    { day: 'Selasa', time: '10:00 AM - 6:00 PM' },
                    { day: 'Rabu', time: 'Cuti' },
                    { day: 'Khamis', time: '10:00 AM - 6:00 PM' },
                    { day: 'Jumaat', time: '10:00 AM - 6:00 PM' },
                    { day: 'Sabtu', time: '9:00 AM - 1:00 PM' },
                    { day: 'Ahad', time: 'Cuti' }
                ],
                4: [
                    { day: 'Isnin', time: '8:00 AM - 4:00 PM' },
                    { day: 'Selasa', time: '8:00 AM - 4:00 PM' },
                    { day: 'Rabu', time: '8:00 AM - 4:00 PM' },
                    { day: 'Khamis', time: '8:00 AM - 4:00 PM' },
                    { day: 'Jumaat', time: '8:00 AM - 4:00 PM' },
                    { day: 'Sabtu', time: '9:00 AM - 1:00 PM' },
                    { day: 'Ahad', time: 'Cuti' }
                ]
            };

            // Get current day in Malay
            const dayNames = {
                'Monday': 'Isnin',
                'Tuesday': 'Selasa', 
                'Wednesday': 'Rabu',
                'Thursday': 'Khamis',
                'Friday': 'Jumaat',
                'Saturday': 'Sabtu',
                'Sunday': 'Ahad'
            };
            const today = dayNames[new Date().toLocaleDateString('en-US', { weekday: 'long' })];

            // Populate schedules
            for (const [doctorId, schedule] of Object.entries(schedules)) {
                const scheduleContainer = document.getElementById(`schedule-${doctorId}`);
                scheduleContainer.innerHTML = '';
                
                schedule.forEach(item => {
                    const scheduleItem = document.createElement('div');
                    scheduleItem.className = `schedule-item ${item.day === today ? 'today' : ''}`;
                    
                    scheduleItem.innerHTML = `
                        <span class="day-name">${item.day}</span>
                        <span class="day-schedule">${item.time}</span>
                    `;
                    
                    scheduleContainer.appendChild(scheduleItem);
                });
            }
        }

        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            setCurrentDate();
            generateWeeklySchedules();
        });
    </script>
</body>
</html>