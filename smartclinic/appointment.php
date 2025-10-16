<?php
include('config.php');

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name   = $_POST['name'] ?? '';
    $phone  = $_POST['phone'] ?? '';
    $date   = $_POST['date'] ?? '';
    $time   = $_POST['time'] ?? '';
    $reason = $_POST['reason'] ?? '';

    if (!empty($name) && !empty($phone) && !empty($date) && !empty($time)) {
        $sql = "INSERT INTO appointments (name, phone, date, time, reason)
                VALUES (
                    '$name',
                    '$phone',
                    '$date',
                    '$time',
                    '$reason'
                )";

        if (mysqli_query($connect, $sql)) {
            // Redirect to view_appointment.php after successful insert
            header("Location: submit_appointment.php");
            exit;
        } else {
            $error = "Database error: " . mysqli_error($connect);
        }
    } else {
        $error = "Sila lengkapkan semua ruangan wajib.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Book Appointment - SepClinic</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap');

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      transition: 0.3s ease;
    }

    body {
      font-family: 'Poppins', sans-serif;
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      background: url('clinic_background.png') no-repeat center center fixed;
      background-size: cover;
      position: relative;
      color: #fff;
      opacity: 0;
      animation: fadeIn 1s ease forwards;
    }

    @keyframes fadeIn {
      to { opacity: 1; }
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

    .booking-container {
      background: rgba(40, 44, 52, 0.95);
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 8px 30px rgba(0, 0, 0, 0.4);
      width: 100%;
      max-width: 500px;
    }

    h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #50c9ba;
    }

    .form-group {
      margin-bottom: 20px;
    }

    .form-group label {
      display: block;
      margin-bottom: 6px;
      font-weight: 500;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
      width: 100%;
      padding: 12px;
      border-radius: 8px;
      border: none;
      font-size: 1em;
    }

    .form-group textarea {
      resize: none;
      height: 100px;
    }

    .submit-btn {
      width: 100%;
      padding: 12px;
      background-color: #50c9ba;
      border: none;
      color: white;
      font-weight: bold;
      border-radius: 8px;
      cursor: pointer;
      margin-top: 10px;
    }

    .submit-btn:hover {
      background-color: #3fb3a7;
    }

    .back-link {
      text-align: center;
      margin-top: 15px;
    }

    .back-link a {
      color: #ccc;
      text-decoration: none;
      font-size: 0.9em;
    }

    .error-message {
      color: #ffb3b3;
      text-align: center;
      margin-bottom: 10px;
    }

    @media (max-width: 500px) {
      .booking-container {
        padding: 30px 20px;
      }
    }
  </style>
</head>
<body>
  <div class="booking-container">
    <h2>Book an Appointment</h2>

    <?php if (!empty($error)): ?>
      <div class="error-message"><?php echo $error; ?></div>
    <?php endif; ?>

    <form id="appointmentForm" action="" method="POST">
      <div class="form-group">
        <label for="name">Full Name</label>
        <input type="text" id="name" name="name" required />
      </div>

      <div class="form-group">
        <label for="phone">Phone Number</label>
        <input type="tel" id="phone" name="phone" required />
      </div>

      <div class="form-group">
        <label for="date">Preferred Date</label>
        <input type="date" id="date" name="date" required />
      </div>

      <div class="form-group">
        <label for="time">Preferred Time</label>
        <input type="time" id="time" name="time" required />
      </div>

      <div class="form-group">
        <label for="reason">Reason for Visit</label>
        <textarea id="reason" name="reason" placeholder="Describe your symptoms or purpose of visit"></textarea>
      </div>

      <input class="submit-btn" type="submit" value="Confirm Appointment" />
    </form>

    <div class="back-link">
      <a href="index.php">← Back to Homepage</a>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const form = document.getElementById('appointmentForm');
      const dateInput = document.getElementById('date');
      if (dateInput) {
        const today = new Date().toISOString().split('T')[0];
        dateInput.setAttribute('min', today);
      }

      form.addEventListener('submit', function (e) {
        const selectedDate = new Date(dateInput.value);
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        if (selectedDate < today) {
          alert('Please select a future date for your appointment.');
          e.preventDefault();
        }
      });
    });
  </script>
</body>
</html>
