<?php
// doctors-schedule.php - All Doctors and Their Schedules
$doctors = [
    [
        'id' => 1,
        'name' => 'Dr. Navindra Nageswaran',
        'photo' => 'doctor1.jpeg',
        'role' => 'General Practitioner',
        'specialty' => 'Family Medicine',
        'interests' => 'Chronic Disease Management, Youth Health',
        'qualifications' => 'MBBS (UM), MMed (FamMed)',
        'bio' => 'With over 15 years of experience, Dr. Ahmad specializes in comprehensive family care.',
        'schedule' => [
            'Monday' => '9:00 AM - 5:00 PM',
            'Wednesday' => '9:00 AM - 5:00 PM',
            'Friday' => '9:00 AM - 5:00 PM'
        ],
        'available_for_booking' => true,
        'department' => 'General Practice'
    ],
    [
        'id' => 2,
        'name' => 'Dr. Asmunni Bin Yahya',
        'photo' => 'doctor2.png',
        'role' => 'Pediatrician',
        'specialty' => 'Child Health',
        'interests' => 'Vaccinations, Childhood Development',
        'qualifications' => 'MD (USM), MRCPCH (UK)',
        'bio' => 'Specializing in pediatric care with a gentle approach to children\'s health needs.',
        'schedule' => [
            'Tuesday' => '10:00 AM - 6:00 PM',
            'Thursday' => '10:00 AM - 6:00 PM',
            'Saturday' => '9:00 AM - 1:00 PM'
        ],
        'available_for_booking' => true,
        'department' => 'Pediatrics'
    ],
    [
        'id' => 3,
        'name' => 'Dr. Ashikin Binti Mohd Nordin',
        'photo' => 'doctor3.jpeg',
        'role' => 'Senior Nurse',
        'specialty' => 'Community Health',
        'interests' => 'Health Education, Wound Care',
        'qualifications' => 'RN, BSc Nursing',
        'bio' => 'Provides compassionate nursing care and health education for patients.',
        'schedule' => [
            'Monday-Friday' => '8:00 AM - 4:00 PM'
        ],
        'available_for_booking' => false,
        'department' => 'Nursing'
    ],
    [
        'id' => 4,
        'name' => 'Dr. Lim Bee Chian',
        'photo' => 'doctor4.jpg',
        'role' => 'Dermatologist',
        'specialty' => 'Skin Health',
        'interests' => 'Acne Treatment, Skin Cancer Screening',
        'qualifications' => 'MBBS (UM), MRCP (UK)',
        'bio' => 'Specializes in diagnosing and treating skin conditions for all ages.',
        'schedule' => [
            'Monday' => '8:00 AM - 12:00 PM',
            'Wednesday' => '1:00 PM - 5:00 PM',
            'Friday' => '8:00 AM - 12:00 PM'
        ],
        'available_for_booking' => true,
        'department' => 'Dermatology'
    ],
];

// Get unique departments for filter
$departments = array_unique(array_column($doctors, 'department'));
sort($departments);

// Get today's day
$today = date('l');

// Filter parameters
$department_filter = $_GET['department'] ?? 'all';
$availability_filter = $_GET['availability'] ?? 'all';

// Filter doctors based on selected filters
$filteredDoctors = array_filter($doctors, function($doctor) use ($department_filter, $availability_filter, $today) {
    // Department filter
    if ($department_filter !== 'all' && $doctor['department'] !== $department_filter) {
        return false;
    }
    
    // Availability filter
    if ($availability_filter === 'available') {
        if (!$doctor['available_for_booking']) {
            return false;
        }
        
        // Check if available today
        foreach ($doctor['schedule'] as $day => $time) {
            if (strpos($day, '-') !== false) {
                list($startDay, $endDay) = explode('-', $day);
                $daysOfWeek = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
                $startIndex = array_search($startDay, $daysOfWeek);
                $endIndex = array_search($endDay, $daysOfWeek);
                $todayIndex = array_search($today, $daysOfWeek);
                
                if ($todayIndex >= $startIndex && $todayIndex <= $endIndex) {
                    return true;
                }
            } elseif ($day === $today) {
                return true;
            }
        }
        return false;
    }
    
    return true;
});
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctors Schedule - SepClinic</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #50c9ba;
            --primary-dark: #3fb3a7;
            --primary-light: #e8f8f6;
            --secondary: #4a90e2;
            --secondary-light: #e8f0fe;
            --dark: #282c34;
            --dark-light: #444;
            --light: #ffffff;
            --gray: #f8f9fa;
            --gray-medium: #e9ecef;
            --dark-gray: #6c757d;
            --shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            --shadow-hover: 0 10px 25px rgba(0, 0, 0, 0.15);
            --border-radius: 12px;
            --transition: all 0.3s ease;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
        }

        body {
            line-height: 1.6;
            color: #333;
            background-color: var(--gray);
        }

        /* Header and Navigation */
        .page-header {
            background: var(--light);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .back-home-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--primary);
            color: white;
            padding: 10px 20px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 500;
            transition: var(--transition);
            box-shadow: var(--shadow);
        }

        .back-home-btn:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 7px 15px rgba(80, 201, 186, 0.4);
        }

        .today-badge {
            background: var(--secondary);
            color: white;
            padding: 8px 16px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.9rem;
            box-shadow: var(--shadow);
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, rgba(80, 201, 186, 0.9), rgba(74, 144, 226, 0.8)), 
                        url('clinic-hero.jpg') center/cover no-repeat;
            height: 40vh;
            min-height: 300px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: var(--light);
            padding: 0 20px;
            position: relative;
        }

        .hero-content h1 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        }

        .hero-content p {
            font-size: 1.2rem;
            max-width: 700px;
            margin: 0 auto;
            opacity: 0.9;
        }

        /* Main Content */
        .section {
            padding: 60px 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-title {
            text-align: center;
            margin-bottom: 40px;
            color: var(--dark);
            position: relative;
            font-size: 2rem;
        }

        .section-title::after {
            content: '';
            display: block;
            width: 80px;
            height: 4px;
            background: var(--primary);
            margin: 15px auto;
            border-radius: 2px;
        }

        /* Filters */
        .filters-container {
            background: var(--light);
            padding: 25px;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            margin-bottom: 30px;
        }

        .filters-title {
            margin-bottom: 20px;
            color: var(--dark);
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .filter-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 15px;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
        }

        .filter-group label {
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--dark);
        }

        .filter-select {
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            background: var(--light);
            transition: var(--transition);
        }

        .filter-select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(80, 201, 186, 0.2);
        }

        .filter-actions {
            display: flex;
            gap: 15px;
            justify-content: flex-end;
            margin-top: 10px;
        }

        .filter-btn {
            padding: 10px 20px;
            border: none;
            border-radius: 50px;
            background: var(--primary);
            color: white;
            cursor: pointer;
            font-weight: 500;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .filter-btn:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
        }

        .filter-btn.reset {
            background: var(--dark-gray);
        }

        .filter-btn.reset:hover {
            background: #5a6268;
        }

        /* Results Summary */
        .results-summary {
            margin-bottom: 30px;
            padding: 15px 20px;
            background: var(--primary-light);
            border-radius: var(--border-radius);
            border-left: 4px solid var(--primary);
        }

        /* Schedule View Options */
        .view-options {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 30px;
        }

        .view-btn {
            padding: 10px 20px;
            border: 2px solid var(--primary);
            background: var(--light);
            color: var(--primary);
            border-radius: 50px;
            cursor: pointer;
            font-weight: 500;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .view-btn.active {
            background: var(--primary);
            color: var(--light);
        }

        .view-btn:hover:not(.active) {
            background: var(--primary-light);
        }

        /* Doctors Grid View */
        .doctors-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 30px;
        }

        /* Schedule Table View */
        .schedule-table {
            display: none;
            background: var(--light);
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow);
        }

        .schedule-table.active {
            display: block;
        }

        .table-header {
            background: linear-gradient(to right, var(--primary), var(--secondary));
            color: white;
            padding: 20px;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr 1fr 1fr 1fr;
            gap: 1px;
            font-weight: 600;
        }

        .table-row {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr 1fr 1fr 1fr;
            gap: 1px;
            border-bottom: 1px solid var(--gray-medium);
        }

        .table-row:last-child {
            border-bottom: none;
        }

        .table-cell {
            padding: 15px;
            display: flex;
            align-items: center;
            min-height: 60px;
        }

        .table-row:nth-child(even) {
            background: var(--gray);
        }

        .doctor-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .doctor-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }

        .doctor-name {
            font-weight: 600;
            color: var(--dark);
        }

        .doctor-department {
            font-size: 0.8rem;
            color: var(--dark-gray);
        }

        .schedule-slot {
            padding: 6px 10px;
            background: var(--primary-light);
            border-radius: 6px;
            font-size: 0.85rem;
            text-align: center;
            color: var(--dark);
        }

        .schedule-slot.empty {
            background: var(--gray-medium);
            color: var(--dark-gray);
        }

        /* Doctor Cards */
        .profile-card {
            background: var(--light);
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
            position: relative;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .profile-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-hover);
        }

        .profile-header {
            position: relative;
            height: 200px;
            overflow: hidden;
        }

        .profile-photo {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: top center;
            transition: var(--transition);
        }

        .profile-card:hover .profile-photo {
            transform: scale(1.05);
        }

        .profile-role {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to right, var(--primary), var(--secondary));
            color: white;
            padding: 10px;
            text-align: center;
            font-weight: 600;
            font-size: 0.85rem;
        }

        .availability-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: var(--secondary);
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .availability-badge.not-available {
            background: var(--dark-gray);
        }

        .profile-body {
            padding: 20px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .profile-name {
            font-size: 1.3rem;
            margin-bottom: 5px;
            color: var(--dark);
        }

        .profile-department {
            color: var(--primary);
            margin-bottom: 10px;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .profile-specialty {
            color: var(--dark-gray);
            margin-bottom: 15px;
            font-size: 0.9rem;
        }

        .schedule-days {
            margin-top: 15px;
            flex-grow: 1;
        }

        .today-schedule {
            background-color: var(--primary-light);
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 15px;
            border-left: 4px solid var(--primary);
        }

        .today-schedule h4 {
            color: var(--dark);
            margin-bottom: 8px;
            font-size: 0.9rem;
        }

        .schedule-day {
            display: flex;
            justify-content: space-between;
            margin-bottom: 6px;
            padding-bottom: 6px;
            border-bottom: 1px dashed var(--gray-medium);
            font-size: 0.85rem;
        }

        .schedule-day:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .schedule-days h4 {
            color: var(--dark);
            margin-bottom: 10px;
            font-size: 0.95rem;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: var(--primary);
            color: var(--light);
            padding: 10px 20px;
            border: none;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
            cursor: pointer;
            text-align: center;
            width: 100%;
            margin-top: 15px;
            font-size: 0.9rem;
        }

        .btn:hover {
            background: var(--primary-dark);
            box-shadow: 0 5px 15px rgba(80, 201, 186, 0.4);
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: var(--secondary);
        }

        .btn-secondary:hover {
            background: #3a7bc8;
            box-shadow: 0 5px 15px rgba(74, 144, 226, 0.4);
        }

        .btn-disabled {
            background: var(--dark-gray);
            cursor: not-allowed;
        }

        .btn-disabled:hover {
            transform: none;
            box-shadow: var(--shadow);
        }

        /* No Results */
        .no-results {
            text-align: center;
            grid-column: 1 / -1;
            padding: 60px 40px;
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
        }

        .no-results i {
            font-size: 4rem;
            color: var(--dark-gray);
            margin-bottom: 20px;
        }

        .no-results h3 {
            margin-bottom: 15px;
            color: var(--dark);
        }

        .no-results p {
            color: var(--dark-gray);
            max-width: 500px;
            margin: 0 auto 25px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-content h1 {
                font-size: 2rem;
            }
            
            .doctors-grid {
                grid-template-columns: 1fr;
            }
            
            .header-content {
                flex-direction: column;
                gap: 15px;
            }
            
            .section-title {
                font-size: 1.7rem;
            }
            
            .filter-grid {
                grid-template-columns: 1fr;
            }
            
            .view-options {
                flex-direction: column;
                align-items: center;
            }
            
            .view-btn {
                width: 100%;
                max-width: 250px;
                justify-content: center;
            }
            
            /* Table view responsive */
            .schedule-table {
                overflow-x: auto;
            }
            
            .table-header, .table-row {
                grid-template-columns: 200px 100px 100px 100px 100px 100px 100px;
            }
        }

        @media (max-width: 480px) {
            .hero {
                height: 35vh;
                min-height: 250px;
            }
            
            .hero-content h1 {
                font-size: 1.7rem;
            }
            
            .hero-content p {
                font-size: 1rem;
            }
            
            .filter-actions {
                flex-direction: column;
            }
            
            .filter-btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <!-- Page Header -->
    <header class="page-header">
        <div class="header-content">
            <a href="index.php" class="back-home-btn">
                <i class="fas fa-arrow-left"></i> Back Home
            </a>
            <div class="today-badge">
                <i class="fas fa-calendar-day"></i> Today: <?php echo $today; ?>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Doctors Schedule</h1>
            <p>View all our medical professionals and their working schedules</p>
        </div>
    </section>

    <!-- Main Content -->
    <section class="section">
        <h2 class="section-title">Our Medical Team</h2>
        
        <!-- Filters -->
        <div class="filters-container">
            <h3 class="filters-title">
                <i class="fas fa-filter"></i> Filter Doctors
            </h3>
            <form id="filterForm" method="GET">
                <div class="filter-grid">
                    <div class="filter-group">
                        <label for="department">Department:</label>
                        <select id="department" name="department" class="filter-select">
                            <option value="all">All Departments</option>
                            <?php foreach ($departments as $dept): ?>
                                <option value="<?php echo $dept; ?>" <?php echo $department_filter === $dept ? 'selected' : ''; ?>>
                                    <?php echo $dept; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <label for="availability">Availability:</label>
                        <select id="availability" name="availability" class="filter-select">
                            <option value="all" <?php echo $availability_filter === 'all' ? 'selected' : ''; ?>>All Doctors</option>
                            <option value="available" <?php echo $availability_filter === 'available' ? 'selected' : ''; ?>>Available Today</option>
                        </select>
                    </div>
                </div>
                
                <div class="filter-actions">
                    <button type="submit" class="filter-btn">
                        <i class="fas fa-search"></i> Apply Filters
                    </button>
                    <a href="doctors-schedule.php" class="filter-btn reset">
                        <i class="fas fa-redo"></i> Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Results Summary -->
        <div class="results-summary">
            <strong><?php echo count($filteredDoctors); ?> doctors found</strong>
            <?php if ($department_filter !== 'all'): ?>
                in <strong><?php echo $department_filter; ?></strong> department
            <?php endif; ?>
            <?php if ($availability_filter === 'available'): ?>
                who are <strong>available today</strong>
            <?php endif; ?>
        </div>

        <!-- View Options -->
        <div class="view-options">
            <button class="view-btn active" onclick="switchView('grid')">
                <i class="fas fa-th"></i> Grid View
            </button>
            <button class="view-btn" onclick="switchView('table')">
                <i class="fas fa-table"></i> Schedule Table
            </button>
        </div>

        <!-- Grid View -->
        <div class="doctors-grid" id="gridView">
            <?php if (count($filteredDoctors) > 0): ?>
                <?php foreach ($filteredDoctors as $doctor): ?>
                    <div class="profile-card">
                        <div class="profile-header">
                            <img src="<?php echo $doctor['photo']; ?>" alt="<?php echo $doctor['name']; ?>" class="profile-photo">
                            <div class="profile-role"><?php echo $doctor['role']; ?></div>
                            <div class="availability-badge <?php echo $doctor['available_for_booking'] ? '' : 'not-available'; ?>">
                                <?php echo $doctor['available_for_booking'] ? 'Available' : 'By Appointment'; ?>
                            </div>
                        </div>
                        <div class="profile-body">
                            <h3 class="profile-name"><?php echo $doctor['name']; ?></h3>
                            <div class="profile-department"><?php echo $doctor['department']; ?></div>
                            <div class="profile-specialty"><?php echo $doctor['specialty']; ?></div>
                            
                            <div class="schedule-days">
                                <?php 
                                $isAvailableToday = false;
                                foreach ($doctor['schedule'] as $day => $time): 
                                    if (strpos($day, '-') !== false || $day === $today): 
                                        $isAvailableToday = true;
                                ?>
                                    <div class="today-schedule">
                                        <h4>Today's Hours (<?php echo $today; ?>):</h4>
                                        <div class="schedule-day">
                                            <span><?php echo $day; ?></span>
                                            <span><?php echo $time; ?></span>
                                        </div>
                                    </div>
                                <?php 
                                    endif;
                                endforeach; 
                                
                                if (!$isAvailableToday): 
                                ?>
                                    <div class="today-schedule">
                                        <h4>Today's Hours (<?php echo $today; ?>):</h4>
                                        <div class="schedule-day">
                                            <span>Not Available</span>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                
                                <h4>Weekly Schedule:</h4>
                                <?php foreach ($doctor['schedule'] as $day => $time): ?>
                                    <div class="schedule-day">
                                        <span><?php echo $day; ?></span>
                                        <span><?php echo $time; ?></span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            
                            <?php if ($doctor['available_for_booking']): ?>
                                <a href="available-doctors.php?doctor=<?php echo $doctor['id']; ?>" class="btn">
                                    <i class="fas fa-calendar-check"></i> Book Appointment
                                </a>
                            <?php else: ?>
                                <button class="btn btn-disabled" disabled>
                                    <i class="fas fa-phone-alt"></i> Contact Clinic
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-results">
                    <i class="fas fa-user-md"></i>
                    <h3>No Doctors Found</h3>
                    <p>No doctors match your current filter criteria. Please try different filters.</p>
                    <a href="doctors-schedule.php" class="btn" style="width: auto; display: inline-block; margin-top: 20px;">
                        <i class="fas fa-redo"></i> Reset Filters
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <!-- Table View -->
        <div class="schedule-table" id="tableView">
            <div class="table-header">
                <div class="table-cell">Doctor</div>
                <div class="table-cell">Monday</div>
                <div class="table-cell">Tuesday</div>
                <div class="table-cell">Wednesday</div>
                <div class="table-cell">Thursday</div>
                <div class="table-cell">Friday</div>
                <div class="table-cell">Saturday</div>
            </div>
            
            <?php foreach ($filteredDoctors as $doctor): ?>
                <div class="table-row">
                    <div class="table-cell">
                        <div class="doctor-info">
                            <img src="<?php echo $doctor['photo']; ?>" alt="<?php echo $doctor['name']; ?>" class="doctor-avatar">
                            <div>
                                <div class="doctor-name"><?php echo $doctor['name']; ?></div>
                                <div class="doctor-department"><?php echo $doctor['department']; ?></div>
                            </div>
                        </div>
                    </div>
                    
                    <?php 
                    $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
                    foreach ($days as $day): 
                        $scheduleTime = '';
                        foreach ($doctor['schedule'] as $scheduleDay => $time) {
                            if (strpos($scheduleDay, '-') !== false) {
                                list($startDay, $endDay) = explode('-', $scheduleDay);
                                $daysOfWeek = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
                                $startIndex = array_search($startDay, $daysOfWeek);
                                $endIndex = array_search($endDay, $daysOfWeek);
                                $dayIndex = array_search($day, $daysOfWeek);
                                
                                if ($dayIndex >= $startIndex && $dayIndex <= $endIndex) {
                                    $scheduleTime = $time;
                                    break;
                                }
                            } elseif ($scheduleDay === $day) {
                                $scheduleTime = $time;
                                break;
                            }
                        }
                    ?>
                        <div class="table-cell">
                            <?php if ($scheduleTime): ?>
                                <div class="schedule-slot"><?php echo $scheduleTime; ?></div>
                            <?php else: ?>
                                <div class="schedule-slot empty">Not Available</div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <script>
        // Switch between grid and table view
        function switchView(viewType) {
            const gridView = document.getElementById('gridView');
            const tableView = document.getElementById('tableView');
            const viewButtons = document.querySelectorAll('.view-btn');
            
            viewButtons.forEach(btn => btn.classList.remove('active'));
            
            if (viewType === 'grid') {
                gridView.style.display = 'grid';
                tableView.classList.remove('active');
                document.querySelector('.view-btn:first-child').classList.add('active');
            } else {
                gridView.style.display = 'none';
                tableView.classList.add('active');
                document.querySelector('.view-btn:last-child').classList.add('active');
            }
        }

        // Auto-submit form when filters change (optional)
        document.getElementById('department').addEventListener('change', function() {
            document.getElementById('filterForm').submit();
        });

        document.getElementById('availability').addEventListener('change', function() {
            document.getElementById('filterForm').submit();
        });

        // Highlight today in table view
        document.addEventListener('DOMContentLoaded', function() {
            const today = '<?php echo $today; ?>';
            const days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
            const todayIndex = days.indexOf(today);
            
            if (todayIndex !== -1) {
                const tableHeaders = document.querySelectorAll('.table-header .table-cell');
                if (tableHeaders[todayIndex + 1]) {
                    tableHeaders[todayIndex + 1].style.background = 'rgba(80, 201, 186, 0.2)';
                    tableHeaders[todayIndex + 1].style.fontWeight = 'bold';
                }
            }
        });
    </script>
</body>
</html>