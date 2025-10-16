<?php
include('config.php');

// Fetch the most recent appointment (latest ID)
$query = "SELECT * FROM appointments ORDER BY id DESC LIMIT 1";
$result = mysqli_query($connect, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $appointment = mysqli_fetch_assoc($result);
} else {
    $appointment = null;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Appointment Confirmed - SepClinic</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap');
    * { box-sizing: border-box; margin: 0; padding: 0; transition: 0.3s ease; }
    body {
      font-family: 'Poppins', sans-serif;
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      background: url('clinic_background.png') no-repeat center center fixed;
      background-size: cover;
      color: #fff;
      opacity: 0;
      animation: fadeIn 1s ease forwards;
    }
    @keyframes fadeIn { to { opacity: 1; } }
    body::after {
      content: '';
      position: fixed;
      top: 0; left: 0;
      height: 100%; width: 100%;
      background-color: rgba(0, 0, 0, 0.6);
      z-index: -1;
    }
    .confirmation-box {
      background: rgba(40, 44, 52, 0.95);
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 8px 30px rgba(0, 0, 0, 0.4);
      width: 100%;
      max-width: 500px;
      text-align: center;
    }
    .confirmation-icon {
      font-size: 60px;
      color: #50c9ba;
      margin-bottom: 20px;
    }
    .confirmation-details {
      text-align: left;
      background: rgba(255, 255, 255, 0.1);
      padding: 20px;
      border-radius: 8px;
      margin: 25px 0;
    }
    .detail-row {
      margin-bottom: 10px;
      display: flex;
    }
    .detail-label {
      font-weight: 500;
      width: 120px;
      color: #ccc;
    }
    .detail-value {
      flex: 1;
    }
    .home-btn {
      display: inline-block;
      padding: 12px 30px;
      background-color: #50c9ba;
      color: white;
      font-weight: bold;
      border-radius: 8px;
      text-decoration: none;
      margin-top: 10px;
    }
    .confirmation-note {
      margin-top: 20px;
      font-size: 0.9em;
      color: #ccc;
      line-height: 1.5;
    }
  </style>
</head>
<body>
  <div class="confirmation-box">
    <?php if ($appointment): ?>
      <div class="confirmation-icon">✓</div>
      <h2>Appointment Confirmed!</h2>

      <div class="confirmation-details">
        <div class="detail-row">
          <div class="detail-label">Patient Name:</div>
          <div class="detail-value"><?= htmlspecialchars($appointment['name']) ?></div>
        </div>
        <div class="detail-row">
          <div class="detail-label">Phone:</div>
          <div class="detail-value"><?= htmlspecialchars($appointment['phone']) ?></div>
        </div>
        <div class="detail-row">
          <div class="detail-label">Date:</div>
          <div class="detail-value"><?= date('F j, Y', strtotime($appointment['date'])) ?></div>
        </div>
        <div class="detail-row">
          <div class="detail-label">Time:</div>
          <div class="detail-value"><?= date('g:i A', strtotime($appointment['time'])) ?></div>
        </div>
        <div class="detail-row">
          <div class="detail-label">Reason:</div>
          <div class="detail-value"><?= htmlspecialchars($appointment['reason']) ?></div>
        </div>
      </div>

      <p class="confirmation-note">
        We’ve sent a confirmation to your phone number.<br>
        Please arrive 15 minutes before your scheduled time.<br>
        Call (60+) 1159591066 if you need to reschedule.
      </p>

      <a href="index.php" class="home-btn">Back to Homepage</a>
    <?php else: ?>
      <h2>No Appointment Found</h2>
      <p>Please return to the booking page to create one.</p>
      <a href="appointment.php" class="home-btn">Book Now</a>
    <?php endif; ?>
  </div>
</body>
</html>
