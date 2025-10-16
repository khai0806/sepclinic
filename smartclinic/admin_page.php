<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard - Sep Clinic</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

    :root {
      --primary: #50c9ba;
      --primary-dark: #3fb3a7;
      --secondary: #4a90e2;
      --dark-bg: rgba(40, 44, 52, 0.95);
      --light-text: #ffffff;
      --light-gray: #f5f5f5;
      --shadow: 0 8px 30px rgba(0, 0, 0, 0.4);
      --card-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      transition: all 0.3s ease;
    }

    body {
      font-family: 'Poppins', sans-serif;
      color: var(--light-text);
      min-height: 100vh;
      background: url('clinic_background.png') no-repeat center center fixed;
      background-size: cover;
      position: relative;
      opacity: 0;
      animation: fadeIn 1.2s ease forwards;
      line-height: 1.6;
    }

    body::after {
      content: '';
      position: fixed;
      top: 0;
      left: 0;
      height: 100%;
      width: 100%;
      background-color: rgba(0, 0, 0, 0.6);
      z-index: -1;
    }

    @keyframes fadeIn {
      to { opacity: 1; }
    }

    .admin-container {
      max-width: 1200px;
      margin: 2rem auto;
      padding: 2rem;
      background: var(--dark-bg);
      border-radius: 16px;
      box-shadow: var(--shadow);
    }

    .header {
      text-align: center;
      margin-bottom: 2.5rem;
      padding-bottom: 1.5rem;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .header h1 {
      font-size: 2.2rem;
      margin-bottom: 0.5rem;
      color: var(--primary);
    }

    .header p {
      color: rgba(255, 255, 255, 0.7);
      font-weight: 300;
    }

    .dashboard-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 1.5rem;
      margin: 2rem 0;
    }

    .card {
      background: linear-gradient(135deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.05));
      backdrop-filter: blur(10px);
      border-radius: 12px;
      padding: 1.8rem;
      text-align: center;
      color: white;
      cursor: pointer;
      box-shadow: var(--card-shadow);
      border: 1px solid rgba(255, 255, 255, 0.1);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      min-height: 180px;
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
      background: linear-gradient(135deg, rgba(255, 255, 255, 0.15), rgba(255, 255, 255, 0.1));
    }

    .card i {
      font-size: 2.5rem;
      margin-bottom: 1rem;
      color: var(--primary);
    }

    .card h3 {
      font-size: 1.2rem;
      margin-bottom: 0.5rem;
    }

    .card p {
      font-size: 0.9rem;
      color: rgba(255, 255, 255, 0.7);
      font-weight: 300;
    }

    .footer {
      text-align: center;
      margin-top: 3rem;
      padding-top: 1.5rem;
      border-top: 1px solid rgba(255, 255, 255, 0.1);
    }

    .logout-btn {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      color: rgba(255, 255, 255, 0.7);
      text-decoration: none;
      font-size: 0.95rem;
      padding: 0.5rem 1rem;
      border-radius: 8px;
      transition: all 0.3s ease;
    }

    .logout-btn:hover {
      color: var(--primary);
      background: rgba(255, 255, 255, 0.05);
    }

    @media (max-width: 768px) {
      .admin-container {
        margin: 1rem;
        padding: 1.5rem;
      }
      
      .header h1 {
        font-size: 1.8rem;
      }
    }
  </style>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
  <div class="admin-container">
    <div class="header">
      <h1>Admin Dashboard</h1>
      <p>Manage clinic operations and settings</p>
    </div>
      
      <a href="view_appointments.php" class="card">
        <i class="fas fa-calendar-check"></i>
        <h3>Appointments</h3>
        <p>View and manage appointments</p>
      </a>
      <div>
      
      <a href="history.php" class="card">
        <i class="fas fa-file-medical"></i>
        <h3>Patient Records</h3>
        <p>Access patient medical history</p>
      </a>
    </div>

    <a href="doctor_schdule.php" class="card">
        <i class="fas fa-file-medical"></i>
        <h3>Doctors Schedule</h3>
        <p>Access to see the doctor schdule</p>
      </a>
    </div>
    
    <div class="footer">
      <a href="admin_login.php" class="logout-btn">
        <i class="fas fa-sign-out-alt"></i>
        Logout
      </a>
    </div>
  </div>
</body>
</html>