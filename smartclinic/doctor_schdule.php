<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Doctor Schedule Management - Sep Clinic</title>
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
      --success: #4CAF50;
      --warning: #FF9800;
      --danger: #f44336;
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
      max-width: 1400px;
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

    .back-btn {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      color: var(--primary);
      text-decoration: none;
      margin-bottom: 2rem;
      padding: 0.5rem 1rem;
      border-radius: 8px;
      transition: all 0.3s ease;
    }

    .back-btn:hover {
      background: rgba(255, 255, 255, 0.05);
    }

    .management-actions {
      display: flex;
      gap: 1rem;
      margin-bottom: 2rem;
      flex-wrap: wrap;
    }

    .btn {
      padding: 12px 24px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-weight: 600;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      text-decoration: none;
      transition: all 0.3s ease;
    }

    .btn-primary {
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      color: white;
      box-shadow: 0 4px 15px rgba(0, 168, 168, 0.3);
    }

    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(0, 168, 168, 0.4);
    }

    .btn-secondary {
      background: linear-gradient(135deg, var(--secondary), #3a7bd5);
      color: white;
      box-shadow: 0 4px 15px rgba(74, 144, 226, 0.3);
    }

    .btn-secondary:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(74, 144, 226, 0.4);
    }

    .btn-warning {
      background: linear-gradient(135deg, var(--warning), #e68900);
      color: white;
      box-shadow: 0 4px 15px rgba(255, 152, 0, 0.3);
    }

    .btn-warning:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(255, 152, 0, 0.4);
    }

    .doctors-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(400px, 1fr));
      gap: 2rem;
      margin-top: 2rem;
    }

    .doctor-card {
      background: linear-gradient(135deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.05));
      border-radius: 12px;
      overflow: hidden;
      box-shadow: var(--card-shadow);
      border: 1px solid rgba(255, 255, 255, 0.1);
      transition: all 0.3s ease;
    }

    .doctor-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    }

    .doctor-header {
      position: relative;
      height: 200px;
      overflow: hidden;
    }

    .doctor-photo {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .doctor-status {
      position: absolute;
      top: 15px;
      right: 15px;
      padding: 6px 12px;
      border-radius: 20px;
      font-size: 0.8rem;
      font-weight: 600;
    }

    .status-available {
      background: var(--success);
    }

    .status-off {
      background: var(--danger);
    }

    .status-soon {
      background: var(--warning);
    }

    .doctor-body {
      padding: 1.5rem;
    }

    .doctor-name {
      font-size: 1.4rem;
      margin-bottom: 0.5rem;
      color: white;
    }

    .doctor-specialty {
      color: var(--primary);
      margin-bottom: 1rem;
      font-weight: 600;
    }

    .doctor-details {
      margin-bottom: 1.5rem;
    }

    .detail-item {
      display: flex;
      margin-bottom: 0.5rem;
      font-size: 0.9rem;
    }

    .detail-label {
      min-width: 120px;
      color: rgba(255, 255, 255, 0.7);
    }

    .detail-value {
      color: white;
      flex: 1;
    }

    .doctor-actions {
      display: flex;
      gap: 0.5rem;
    }

    .btn-small {
      padding: 8px 16px;
      font-size: 0.8rem;
      flex: 1;
      justify-content: center;
    }

    .btn-edit {
      background: rgba(255, 255, 255, 0.1);
      color: white;
      border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .btn-edit:hover {
      background: rgba(255, 255, 255, 0.2);
    }

    /* Modal Styles */
    .modal {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.8);
      z-index: 1000;
      align-items: center;
      justify-content: center;
    }

    .modal-content {
      background: var(--dark-bg);
      border-radius: 12px;
      padding: 2rem;
      width: 90%;
      max-width: 800px;
      max-height: 90vh;
      overflow-y: auto;
    }

    .modal-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 1.5rem;
    }

    .modal-title {
      font-size: 1.5rem;
      color: var(--primary);
    }

    .close-modal {
      background: none;
      border: none;
      color: rgba(255, 255, 255, 0.7);
      font-size: 1.5rem;
      cursor: pointer;
    }

    .form-group {
      margin-bottom: 1.5rem;
    }

    .form-label {
      display: block;
      margin-bottom: 0.5rem;
      color: rgba(255, 255, 255, 0.8);
    }

    .form-control {
      width: 100%;
      padding: 12px;
      border-radius: 8px;
      border: 1px solid rgba(255, 255, 255, 0.2);
      background: rgba(255, 255, 255, 0.1);
      color: white;
      font-size: 1rem;
    }

    .form-control:focus {
      outline: none;
      border-color: var(--primary);
    }

    .schedule-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 1rem;
      margin-top: 1rem;
    }

    .schedule-day {
      background: rgba(255, 255, 255, 0.05);
      padding: 1rem;
      border-radius: 8px;
    }

    .day-header {
      font-weight: 600;
      margin-bottom: 0.5rem;
      color: var(--primary);
      text-align: center;
    }

    .today-schedule {
      background: rgba(255, 255, 255, 0.1);
      padding: 1rem;
      border-radius: 8px;
      margin: 1rem 0;
      border-left: 4px solid var(--primary);
    }

    .today-schedule h4 {
      color: var(--primary);
      margin-bottom: 0.5rem;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .holiday-toggle {
      display: flex;
      align-items: center;
      gap: 8px;
      margin-top: 0.5rem;
    }

    .toggle-switch {
      position: relative;
      display: inline-block;
      width: 50px;
      height: 24px;
    }

    .toggle-switch input {
      opacity: 0;
      width: 0;
      height: 0;
    }

    .toggle-slider {
      position: absolute;
      cursor: pointer;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-color: #ccc;
      transition: .4s;
      border-radius: 24px;
    }

    .toggle-slider:before {
      position: absolute;
      content: "";
      height: 16px;
      width: 16px;
      left: 4px;
      bottom: 4px;
      background-color: white;
      transition: .4s;
      border-radius: 50%;
    }

    input:checked + .toggle-slider {
      background-color: var(--primary);
    }

    input:checked + .toggle-slider:before {
      transform: translateX(26px);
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
      
      .doctors-grid {
        grid-template-columns: 1fr;
      }
      
      .management-actions {
        flex-direction: column;
      }
      
      .schedule-grid {
        grid-template-columns: 1fr;
      }
      
      .doctor-actions {
        flex-direction: column;
      }
    }
  </style>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
  <div class="admin-container">
    <div class="header">
      <h1>Doctor Schedule Management</h1>
      <p>Manage doctor schedules, holidays, and specialties</p>
    </div>

    <a href="admin_page.php" class="back-btn">
      <i class="fas fa-arrow-left"></i> Back to Dashboard
    </a>

    <div class="management-actions">
      <button class="btn btn-primary" onclick="openAddDoctorModal()">
        <i class="fas fa-plus"></i> Add New Doctor
      </button>
      <button class="btn btn-secondary" onclick="openBulkScheduleModal()">
        <i class="fas fa-calendar-alt"></i> Bulk Schedule Update
      </button>
      <button class="btn btn-warning" onclick="generateScheduleReport()">
        <i class="fas fa-file-pdf"></i> Generate Report
      </button>
    </div>

    <!-- Today's Schedule Overview -->
    <div class="today-schedule">
      <h4><i class="fas fa-calendar-day"></i> Today's Schedule Overview</h4>
      <p id="todayOverview">Loading today's schedule...</p>
    </div>

    <div class="doctors-grid">
      <!-- Doctor 1 -->
      <div class="doctor-card">
        <div class="doctor-header">
          <img src="https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Dr. Navindra" class="doctor-photo">
          <div class="doctor-status status-available">Available Today</div>
        </div>
        <div class="doctor-body">
          <h3 class="doctor-name">Dr. Navindra Nageswaran</h3>
          <div class="doctor-specialty">Family Medicine</div>
          
          <div class="doctor-details">
            <div class="detail-item">
              <span class="detail-label">Specialization:</span>
              <span class="detail-value">Chronic Disease Management, Youth Health</span>
            </div>
            <div class="detail-item">
              <span class="detail-label">Qualifications:</span>
              <span class="detail-value">MBBS (UM), MMed (FamMed)</span>
            </div>
            <div class="detail-item">
              <span class="detail-label">Today's Schedule:</span>
              <span class="detail-value">9:00 AM - 5:00 PM</span>
            </div>
            <div class="detail-item">
              <span class="detail-label">Next Holiday:</span>
              <span class="detail-value">15 Dec 2024</span>
            </div>
          </div>
          
          <div class="doctor-actions">
            <button class="btn btn-primary btn-small" onclick="openEditDoctorModal(1)">
              <i class="fas fa-edit"></i> Edit
            </button>
            <button class="btn btn-edit btn-small" onclick="openScheduleModal(1)">
              <i class="fas fa-calendar"></i> Schedule
            </button>
          </div>
        </div>
      </div>

      <!-- Doctor 2 -->
      <div class="doctor-card">
        <div class="doctor-header">
          <img src="https://images.unsplash.com/photo-1559839734-2b71ea197ec2?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Dr. Asmunni" class="doctor-photo">
          <div class="doctor-status status-off">On Leave</div>
        </div>
        <div class="doctor-body">
          <h3 class="doctor-name">Dr. Asmunni Bin Yahya</h3>
          <div class="doctor-specialty">Pediatrics</div>
          
          <div class="doctor-details">
            <div class="detail-item">
              <span class="detail-label">Specialization:</span>
              <span class="detail-value">Vaccination, Child Development</span>
            </div>
            <div class="detail-item">
              <span class="detail-label">Qualifications:</span>
              <span class="detail-value">MD (USM), MRCPCH (UK)</span>
            </div>
            <div class="detail-item">
              <span class="detail-label">Today's Schedule:</span>
              <span class="detail-value">On Leave</span>
            </div>
            <div class="detail-item">
              <span class="detail-label">Return Date:</span>
              <span class="detail-value">20 Dec 2024</span>
            </div>
          </div>
          
          <div class="doctor-actions">
            <button class="btn btn-primary btn-small" onclick="openEditDoctorModal(2)">
              <i class="fas fa-edit"></i> Edit
            </button>
            <button class="btn btn-edit btn-small" onclick="openScheduleModal(2)">
              <i class="fas fa-calendar"></i> Schedule
            </button>
          </div>
        </div>
      </div>

      <!-- Doctor 3 -->
      <div class="doctor-card">
        <div class="doctor-header">
          <img src="https://images.unsplash.com/photo-1551601651-2a8555f1a136?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Dr. Siti Aishah" class="doctor-photo">
          <div class="doctor-status status-available">Available Today</div>
        </div>
        <div class="doctor-body">
          <h3 class="doctor-name">Dr. Siti Aishah</h3>
          <div class="doctor-specialty">Dentistry</div>
          
          <div class="doctor-details">
            <div class="detail-item">
              <span class="detail-label">Specialization:</span>
              <span class="detail-value">Dental Cleaning, Fillings, Prevention</span>
            </div>
            <div class="detail-item">
              <span class="detail-label">Qualifications:</span>
              <span class="detail-value">BDS (UM), MSc (Dentistry)</span>
            </div>
            <div class="detail-item">
              <span class="detail-label">Today's Schedule:</span>
              <span class="detail-value">8:00 AM - 4:00 PM</span>
            </div>
            <div class="detail-item">
              <span class="detail-label">Next Holiday:</span>
              <span class="detail-value">25 Dec 2024</span>
            </div>
          </div>
          
          <div class="doctor-actions">
            <button class="btn btn-primary btn-small" onclick="openEditDoctorModal(3)">
              <i class="fas fa-edit"></i> Edit
            </button>
            <button class="btn btn-edit btn-small" onclick="openScheduleModal(3)">
              <i class="fas fa-calendar"></i> Schedule
            </button>
          </div>
        </div>
      </div>
    </div>

    <div class="footer">
      <a href="admin_login.php" class="logout-btn">
        <i class="fas fa-sign-out-alt"></i>
        Logout
      </a>
    </div>
  </div>

  <!-- Add Doctor Modal -->
  <div class="modal" id="addDoctorModal">
    <div class="modal-content">
      <div class="modal-header">
        <h3 class="modal-title">Add New Doctor</h3>
        <button class="close-modal" onclick="closeAddDoctorModal()">&times;</button>
      </div>
      <form id="addDoctorForm">
        <div class="form-group">
          <label class="form-label">Full Name</label>
          <input type="text" class="form-control" name="doctorName" required>
        </div>
        <div class="form-group">
          <label class="form-label">Specialty</label>
          <input type="text" class="form-control" name="specialty" required>
        </div>
        <div class="form-group">
          <label class="form-label">Qualifications</label>
          <input type="text" class="form-control" name="qualifications" required>
        </div>
        <div class="form-group">
          <label class="form-label">Specialization</label>
          <input type="text" class="form-control" name="specialization" required>
        </div>
        <div class="form-group">
          <label class="form-label">Photo URL</label>
          <input type="url" class="form-control" name="photoUrl">
        </div>
        <button type="submit" class="btn btn-primary">Add Doctor</button>
      </form>
    </div>
  </div>

  <!-- Schedule Modal -->
  <div class="modal" id="scheduleModal">
    <div class="modal-content">
      <div class="modal-header">
        <h3 class="modal-title">Manage Schedule - <span id="scheduleDoctorName"></span></h3>
        <button class="close-modal" onclick="closeScheduleModal()">&times;</button>
      </div>
      <div class="schedule-grid" id="weeklySchedule">
        <!-- Schedule will be populated by JavaScript -->
      </div>
      <div class="form-group">
        <button class="btn btn-primary" onclick="saveSchedule()">Save Schedule</button>
      </div>
    </div>
  </div>

  <script>
    // Modal functions
    function openAddDoctorModal() {
      document.getElementById('addDoctorModal').style.display = 'flex';
    }

    function closeAddDoctorModal() {
      document.getElementById('addDoctorModal').style.display = 'none';
    }

    function openScheduleModal(doctorId) {
      const doctorName = getDoctorName(doctorId);
      document.getElementById('scheduleDoctorName').textContent = doctorName;
      generateScheduleForm(doctorId);
      document.getElementById('scheduleModal').style.display = 'flex';
    }

    function closeScheduleModal() {
      document.getElementById('scheduleModal').style.display = 'none';
    }

    function openBulkScheduleModal() {
      alert('Bulk schedule update feature would open here');
    }

    function generateScheduleReport() {
      alert('Schedule report would be generated here');
    }

    // Utility functions
    function getDoctorName(doctorId) {
      const doctors = {
        1: 'Dr. Navindra Nageswaran',
        2: 'Dr. Asmunni Bin Yahya',
        3: 'Dr. Siti Aishah'
      };
      return doctors[doctorId] || 'Unknown Doctor';
    }

    function generateScheduleForm(doctorId) {
      const days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
      const scheduleGrid = document.getElementById('weeklySchedule');
      scheduleGrid.innerHTML = '';

      days.forEach(day => {
        const dayElement = document.createElement('div');
        dayElement.className = 'schedule-day';
        dayElement.innerHTML = `
          <div class="day-header">${day}</div>
          <div class="form-group">
            <label class="form-label">Start Time</label>
            <input type="time" class="form-control" value="09:00">
          </div>
          <div class="form-group">
            <label class="form-label">End Time</label>
            <input type="time" class="form-control" value="17:00">
          </div>
          <div class="holiday-toggle">
            <label>Day Off:</label>
            <label class="toggle-switch">
              <input type="checkbox">
              <span class="toggle-slider"></span>
            </label>
          </div>
        `;
        scheduleGrid.appendChild(dayElement);
      });
    }

    function saveSchedule() {
      alert('Schedule saved successfully!');
      closeScheduleModal();
    }

    // Update today's overview
    function updateTodayOverview() {
      const now = new Date();
      const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
      const todayString = now.toLocaleDateString('en-US', options);
      const overview = `Today is ${todayString}. 2 doctors are available, 1 doctor is on leave.`;
      document.getElementById('todayOverview').textContent = overview;
    }

    // Initialize page
    document.addEventListener('DOMContentLoaded', function() {
      updateTodayOverview();
      
      // Handle add doctor form
      document.getElementById('addDoctorForm').addEventListener('submit', function(e) {
        e.preventDefault();
        alert('New doctor added successfully!');
        closeAddDoctorModal();
        this.reset();
      });
    });

    // Close modal when clicking outside
    window.addEventListener('click', function(e) {
      const addModal = document.getElementById('addDoctorModal');
      const scheduleModal = document.getElementById('scheduleModal');
      
      if (e.target === addModal) {
        closeAddDoctorModal();
      }
      if (e.target === scheduleModal) {
        closeScheduleModal();
      }
    });
  </script>
</body>
</html>