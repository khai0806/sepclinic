<?php
// all-staff.php - Clinic Staff Directory
$staff = [
    [
        'id' => 1,
        'name' => 'Dr. Navindra Nageswaran',
        'photo' => 'doctor1.jpeg',
        'role' => 'General Practitioner',
        'department' => 'Family Medicine',
        'specialty' => 'Chronic Disease Management, Youth Health',
        'qualifications' => 'MBBS (UM), MMed (FamMed)',
        'bio' => 'With over 15 years of experience, Dr. Navindra specializes in comprehensive family care.',
        'schedule' => [
            'Monday' => '9:00 AM - 5:00 PM',
            'Wednesday' => '9:00 AM - 5:00 PM',
            'Friday' => '9:00 AM - 5:00 PM'
        ],
        'type' => 'doctor'
    ],
    [
        'id' => 2,
        'name' => 'Dr. Asmunni Bin Yahya',
        'photo' => 'doctor2.png',
        'role' => 'Pediatrician',
        'department' => 'Child Health',
        'specialty' => 'Vaccinations, Childhood Development',
        'qualifications' => 'MD (USM), MRCPCH (UK)',
        'bio' => 'Specializing in pediatric care with a gentle approach to children\'s health needs.',
        'schedule' => [
            'Tuesday' => '10:00 AM - 6:00 PM',
            'Thursday' => '10:00 AM - 6:00 PM',
            'Saturday' => '9:00 AM - 1:00 PM'
        ],
        'type' => 'doctor'
    ],
    [
        'id' => 3,
        'name' => 'Nurse Ashikin Binti Mohd Nordin',
        'photo' => 'nurse1.jpeg',
        'role' => 'Senior Nurse',
        'department' => 'Community Health',
        'specialty' => 'Health Education, Wound Care',
        'qualifications' => 'RN, BSc Nursing',
        'bio' => 'Provides compassionate nursing care and health education for patients.',
        'schedule' => [
            'Monday-Friday' => '8:00 AM - 4:00 PM'
        ],
        'type' => 'nurse'
    ],
    [
        'id' => 4,
        'name' => 'Dr. Lim Wei Chen',
        'photo' => 'doctor4.jpg',
        'role' => 'Dermatologist',
        'department' => 'Skin Health',
        'specialty' => 'Acne Treatment, Skin Cancer Screening',
        'qualifications' => 'MBBS (UM), MRCP (UK)',
        'bio' => 'Specializes in diagnosing and treating skin conditions for all ages.',
        'schedule' => [
            'Monday' => '8:00 AM - 12:00 PM',
            'Wednesday' => '1:00 PM - 5:00 PM',
            'Friday' => '8:00 AM - 12:00 PM'
        ],
        'type' => 'doctor'
    ],
    [
        'id' => 5,
        'name' => 'Ahmad bin Ismail',
        'photo' => 'admin1.jpg',
        'role' => 'Clinic Administrator',
        'department' => 'Administration',
        'specialty' => 'Patient Scheduling, Billing',
        'qualifications' => 'BA Business Administration',
        'bio' => 'Manages clinic operations and patient services.',
        'schedule' => [
            'Monday-Friday' => '8:30 AM - 5:30 PM'
        ],
        'type' => 'admin'
    ],
    [
        'id' => 6,
        'name' => 'Nurse Siti Aisyah',
        'photo' => 'nurse2.jpg',
        'role' => 'Registered Nurse',
        'department' => 'General Practice',
        'specialty' => 'Vaccinations, Health Screening',
        'qualifications' => 'RN, Diploma in Nursing',
        'bio' => 'Provides nursing care and assists doctors with procedures.',
        'schedule' => [
            'Monday-Wednesday' => '8:00 AM - 4:00 PM',
            'Friday' => '8:00 AM - 4:00 PM'
        ],
        'type' => 'nurse'
    ]
];

// Filter staff by type if requested
$filter = $_GET['filter'] ?? 'all';
$filteredStaff = array_filter($staff, function($member) use ($filter) {
    if ($filter !== 'all') {
        return $member['type'] === $filter;
    }
    return true;
});

// Get counts for each staff type
$staffCounts = [
    'all' => count($staff),
    'doctor' => count(array_filter($staff, fn($m) => $m['type'] === 'doctor')),
    'nurse' => count(array_filter($staff, fn($m) => $m['type'] === 'nurse')),
    'admin' => count(array_filter($staff, fn($m) => $m['type'] === 'admin'))
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Clinic Staff - SepClinic</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #50c9ba;
            --primary-dark: #3fb3a7;
            --secondary: #4a90e2;
            --dark: #282c34;
            --light: #ffffff;
            --gray: #f5f5f5;
            --dark-gray: #777;
            --shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            --doctor: #50c9ba;
            --nurse: #4a90e2;
            --admin: #9c5d9a;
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

        .hero {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), 
                        url('clinic-staff.jpg') center/cover no-repeat;
            height: 40vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: var(--light);
            padding: 0 20px;
        }

        .hero-content h1 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }

        .hero-content p {
            font-size: 1.2rem;
            max-width: 700px;
            margin: 0 auto;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5);
        }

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
        }

        .section-title::after {
            content: '';
            display: block;
            width: 80px;
            height: 4px;
            background: var(--primary);
            margin: 15px auto;
        }

        .filter-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .filter-btn {
            padding: 8px 20px;
            border: none;
            border-radius: 50px;
            background: var(--light);
            color: var(--dark);
            cursor: pointer;
            font-weight: 500;
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .filter-btn.active, .filter-btn:hover {
            color: var(--light);
        }

        .filter-btn.all.active, .filter-btn.all:hover {
            background: var(--primary);
        }

        .filter-btn.doctors.active, .filter-btn.doctors:hover {
            background: var(--doctor);
        }

        .filter-btn.nurses.active, .filter-btn.nurses:hover {
            background: var(--nurse);
        }

        .filter-btn.admin.active, .filter-btn.admin:hover {
            background: var(--admin);
        }

        .filter-count {
            background: rgba(255,255,255,0.2);
            padding: 2px 8px;
            border-radius: 20px;
            font-size: 0.8rem;
        }

        .team-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 30px;
        }

        .profile-card {
            background: var(--light);
            border-radius: 10px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: transform 0.3s ease;
            position: relative;
        }

        .profile-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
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
            transition: transform 0.5s ease;
        }

        .profile-card:hover .profile-photo {
            transform: scale(1.05);
        }

        .profile-role {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            color: white;
            padding: 10px;
            text-align: center;
            font-weight: 600;
        }

        .profile-role.doctor {
            background: rgba(80, 201, 186, 0.9);
        }

        .profile-role.nurse {
            background: rgba(74, 144, 226, 0.9);
        }

        .profile-role.admin {
            background: rgba(156, 93, 154, 0.9);
        }

        .profile-body {
            padding: 25px;
        }

        .profile-name {
            font-size: 1.5rem;
            margin-bottom: 10px;
            color: var(--dark);
        }

        .profile-department {
            color: var(--primary);
            margin-bottom: 15px;
            font-weight: 600;
        }

        .profile-specialty {
            font-style: italic;
            color: var(--dark-gray);
            margin-bottom: 15px;
        }

        .profile-detail {
            margin-bottom: 15px;
            display: flex;
        }

        .profile-detail .label {
            font-weight: 600;
            min-width: 120px;
            color: var(--dark-gray);
        }

        .profile-detail .value {
            flex: 1;
        }

        .schedule-days {
            margin-top: 20px;
        }

        .schedule-day {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            padding-bottom: 8px;
            border-bottom: 1px dashed #eee;
        }

        .btn {
            display: inline-block;
            padding: 12px 30px;
            border: none;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            cursor: pointer;
            text-align: center;
            width: 100%;
            margin-top: 20px;
        }

        .btn.doctor {
            background: var(--doctor);
            color: white;
        }

        .btn.doctor:hover {
            background: var(--primary-dark);
            box-shadow: 0 5px 15px rgba(80, 201, 186, 0.4);
        }

        .btn.nurse {
            background: var(--nurse);
            color: white;
        }

        .btn.nurse:hover {
            background: #3a7bc8;
            box-shadow: 0 5px 15px rgba(74, 144, 226, 0.4);
        }

        .btn.admin {
            background: var(--admin);
            color: white;
        }

        .btn.admin:hover {
            background: #7d4a7b;
            box-shadow: 0 5px 15px rgba(156, 93, 154, 0.4);
        }

        .no-staff {
            text-align: center;
            grid-column: 1 / -1;
            padding: 40px;
            background: white;
            border-radius: 10px;
            box-shadow: var(--shadow);
        }

        .no-staff i {
            font-size: 3rem;
            color: var(--dark-gray);
            margin-bottom: 20px;
        }

        @media (max-width: 768px) {
            .hero-content h1 {
                font-size: 2rem;
            }
            
            .filter-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .team-container {
                grid-template-columns: 1fr;
            }
            
            .profile-detail {
                flex-direction: column;
            }
            
            .profile-detail .label {
                margin-bottom: 5px;
            }
        }
    </style>
</head>
<body>
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Our Clinic Staff</h1>
            <p>Meet the dedicated team of healthcare professionals who make our clinic exceptional</p>
        </div>
    </section>

    <!-- Staff Listing -->
    <section class="section">
        <h2 class="section-title">Clinic Team Members</h2>
        
        <div class="filter-buttons">
            <button class="filter-btn all <?php echo $filter === 'all' ? 'active' : ''; ?>" onclick="filterStaff('all')">
                <i class="fas fa-users"></i> All Staff
                <span class="filter-count"><?php echo $staffCounts['all']; ?></span>
            </button>
            <button class="filter-btn doctors <?php echo $filter === 'doctor' ? 'active' : ''; ?>" onclick="filterStaff('doctor')">
                <i class="fas fa-user-md"></i> Doctors
                <span class="filter-count"><?php echo $staffCounts['doctor']; ?></span>
            </button>
            <button class="filter-btn nurses <?php echo $filter === 'nurse' ? 'active' : ''; ?>" onclick="filterStaff('nurse')">
                <i class="fas fa-user-nurse"></i> Nurses
                <span class="filter-count"><?php echo $staffCounts['nurse']; ?></span>
            </button>
            <button class="filter-btn admin <?php echo $filter === 'admin' ? 'active' : ''; ?>" onclick="filterStaff('admin')">
                <i class="fas fa-user-tie"></i> Administration
                <span class="filter-count"><?php echo $staffCounts['admin']; ?></span>
            </button>
        </div>
        
        <div class="team-container">
            <?php if (count($filteredStaff) > 0): ?>
                <?php foreach ($filteredStaff as $member): ?>
                    <div class="profile-card" id="staff-<?php echo $member['id']; ?>">
                        <div class="profile-header">
                            <img src="<?php echo $member['photo']; ?>" alt="<?php echo $member['name']; ?>" class="profile-photo">
                            <div class="profile-role <?php echo $member['type']; ?>"><?php echo $member['role']; ?></div>
                        </div>
                        <div class="profile-body">
                            <h3 class="profile-name"><?php echo $member['name']; ?></h3>
                            <div class="profile-department"><?php echo $member['department']; ?></div>
                            <div class="profile-specialty"><?php echo $member['specialty']; ?></div>
                            
                            <div class="profile-detail">
                                <div class="label">Qualifications:</div>
                                <div class="value"><?php echo $member['qualifications']; ?></div>
                            </div>
                            
                            <div class="profile-detail">
                                <div class="label">Bio:</div>
                                <div class="value"><?php echo $member['bio']; ?></div>
                            </div>
                            
                            <div class="schedule-days">
                                <h4>Working Hours:</h4>
                                <?php foreach ($member['schedule'] as $day => $time): ?>
                                    <div class="schedule-day">
                                        <span><?php echo $day; ?></span>
                                        <span><?php echo $time; ?></span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            
                            <?php if ($member['type'] === 'doctor'): ?>
                                <button class="btn doctor" onclick="location.href='available-doctors.php?doctor=<?php echo $member['id']; ?>'">
                                    <i class="fas fa-calendar-check"></i> Book Appointment
                                </button>
                            <?php else: ?>
                                <button class="btn <?php echo $member['type']; ?>" onclick="location.href='contact.php'">
                                    <i class="fas fa-envelope"></i> Contact
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-staff">
                    <i class="fas fa-user-slash"></i>
                    <h3>No Staff Members Found</h3>
                    <p>There are no staff members matching your selected filter.</p>
                    <button class="btn all" onclick="filterStaff('all')" style="width: auto; display: inline-block; margin-top: 20px;">
                        Show All Staff
                    </button>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <script>
        // Filter staff
        function filterStaff(type) {
            window.location.href = `all-staff.php?filter=${type}`;
        }

        // Highlight staff if coming from specific link
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const staffId = urlParams.get('staff');
            
            if (staffId) {
                const staffCard = document.getElementById(`staff-${staffId}`);
                if (staffCard) {
                    staffCard.scrollIntoView({ behavior: 'smooth' });
                    staffCard.style.boxShadow = '0 0 0 3px var(--primary)';
                    setTimeout(() => {
                        staffCard.style.boxShadow = '';
                    }, 3000);
                }
            }
        });
    </script>
</body>
</html>