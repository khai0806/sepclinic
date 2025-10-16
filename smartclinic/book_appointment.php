<?php
session_start();
include 'config.php';

// Initialize variables
$name = $phone = $date = $time = $reason = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate and sanitize inputs
    $name = htmlspecialchars(trim($_POST['name'] ?? ''));
    $phone = htmlspecialchars(trim($_POST['phone'] ?? ''));
    $date = htmlspecialchars(trim($_POST['date'] ?? ''));
    $time = htmlspecialchars(trim($_POST['time'] ?? ''));
    $reason = htmlspecialchars(trim($_POST['reason'] ?? ''));

    // Validate inputs
    if (empty($name)) {
        $errors['name'] = 'Name is required';
    }
    if (empty($phone)) {
        $errors['phone'] = 'Phone number is required';
    }
    if (empty($date)) {
        $errors['date'] = 'Date is required';
    }
    if (empty($time)) {
        $errors['time'] = 'Time is required';
    }
    if (empty($reason)) {
        $errors['reason'] = 'Reason is required';
    }

    // If no errors, proceed with database insertion
    if (empty($errors)) {
        $stmt = $connect->prepare("INSERT INTO appointments (name, phone, date, time, reason) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $phone, $date, $time, $reason);
        
        if ($stmt->execute()) {
            $_SESSION['booking_data'] = [
                'name' => $name,
                'phone' => $phone,
                'date' => $date,
                'time' => $time,
                'reason' => $reason
            ];
            header("Location: book_submit.php");
            exit();
        } else {
            $errors['database'] = 'Failed to save appointment. Please try again.';
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment - SepClinic</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --primary-light: #dbeafe;
            --secondary: #059669;
            --secondary-light: #d1fae5;
            --accent: #7c3aed;
            --dark: #1e293b;
            --dark-light: #475569;
            --light: #ffffff;
            --gray: #f8fafc;
            --gray-medium: #e2e8f0;
            --dark-gray: #64748b;
            --error: #dc2626;
            --error-light: #fef2f2;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-hover: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            --border-radius: 16px;
            --border-radius-sm: 8px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Inter', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            color: var(--dark);
            line-height: 1.6;
            min-height: 100vh;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 60px 24px;
        }

        .booking-header {
            text-align: center;
            margin-bottom: 48px;
        }

        .booking-header h1 {
            font-family: 'Playfair Display', serif;
            color: var(--primary);
            font-size: 2.8rem;
            margin-bottom: 16px;
            font-weight: 700;
        }

        .booking-header p {
            font-size: 1.2rem;
            color: var(--dark-light);
            font-weight: 400;
        }

        .booking-form {
            background: var(--light);
            border-radius: var(--border-radius);
            padding: 48px;
            box-shadow: var(--shadow-hover);
            border: 1px solid var(--gray-medium);
        }

        .form-group {
            margin-bottom: 28px;
        }

        .form-group label {
            display: block;
            margin-bottom: 12px;
            font-weight: 600;
            color: var(--dark);
            font-size: 1.05rem;
        }

        .form-control {
            width: 100%;
            padding: 16px;
            border: 2px solid var(--gray-medium);
            border-radius: var(--border-radius-sm);
            font-size: 1rem;
            transition: var(--transition);
            background: var(--light);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .error-message {
            color: var(--error);
            font-size: 0.95rem;
            margin-top: 8px;
            display: none;
            font-weight: 500;
        }

        .has-error .form-control {
            border-color: var(--error);
            background: var(--error-light);
        }

        .has-error .error-message {
            display: block;
        }

        .btn {
            background: var(--primary);
            color: var(--light);
            border: 2px solid transparent;
            padding: 16px 32px;
            border-radius: var(--border-radius-sm);
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: var(--shadow);
        }

        .btn:hover {
            background: var(--light);
            color: var(--primary);
            border-color: var(--primary);
            transform: translateY(-2px);
            box-shadow: var(--shadow-hover);
        }

        .alert {
            padding: 16px;
            border-radius: var(--border-radius-sm);
            margin-bottom: 24px;
            font-weight: 500;
        }

        .alert-danger {
            background: var(--error-light);
            color: var(--error);
            border-left: 4px solid var(--error);
        }

        @media (max-width: 768px) {
            .container {
                padding: 40px 16px;
            }
            
            .booking-header h1 {
                font-size: 2.2rem;
            }
            
            .booking-form {
                padding: 32px 24px;
            }
        }

        @media (max-width: 480px) {
            .booking-header h1 {
                font-size: 1.8rem;
            }
            
            .booking-header p {
                font-size: 1rem;
            }
            
            .booking-form {
                padding: 24px 16px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="booking-header">
            <h1>Book Your Appointment</h1>
            <p>Schedule your visit with our medical professionals</p>
        </div>

        <form id="appointmentForm" class="booking-form" method="POST" action="">
            <?php if (!empty($errors['database'])): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i> <?= $errors['database'] ?>
                </div>
            <?php endif; ?>

            <div class="form-group <?= isset($errors['name']) ? 'has-error' : '' ?>">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" class="form-control" value="<?= htmlspecialchars($name) ?>" required>
                <span class="error-message"><?= $errors['name'] ?? '' ?></span>
            </div>

            <div class="form-group <?= isset($errors['phone']) ? 'has-error' : '' ?>">
                <label for="phone">Phone Number</label>
                <input type="tel" id="phone" name="phone" class="form-control" value="<?= htmlspecialchars($phone) ?>" required>
                <span class="error-message"><?= $errors['phone'] ?? '' ?></span>
            </div>

            <div class="form-group <?= isset($errors['date']) ? 'has-error' : '' ?>">
                <label for="date">Appointment Date</label>
                <input type="date" id="date" name="date" class="form-control" value="<?= htmlspecialchars($date) ?>" required min="<?= date('Y-m-d') ?>">
                <span class="error-message"><?= $errors['date'] ?? '' ?></span>
            </div>

            <div class="form-group <?= isset($errors['time']) ? 'has-error' : '' ?>">
                <label for="time">Preferred Time</label>
                <select id="time" name="time" class="form-control" required>
                    <option value="">Select a time</option>
                    <option value="09:00:00" <?= $time === '09:00:00' ? 'selected' : '' ?>>9:00 AM</option>
                    <option value="10:00:00" <?= $time === '10:00:00' ? 'selected' : '' ?>>10:00 AM</option>
                    <option value="11:00:00" <?= $time === '11:00:00' ? 'selected' : '' ?>>11:00 AM</option>
                    <option value="14:00:00" <?= $time === '14:00:00' ? 'selected' : '' ?>>2:00 PM</option>
                    <option value="15:00:00" <?= $time === '15:00:00' ? 'selected' : '' ?>>3:00 PM</option>
                    <option value="16:00:00" <?= $time === '16:00:00' ? 'selected' : '' ?>>4:00 PM</option>
                </select>
                <span class="error-message"><?= $errors['time'] ?? '' ?></span>
            </div>

            <div class="form-group <?= isset($errors['reason']) ? 'has-error' : '' ?>">
                <label for="reason">Reason for Visit</label>
                <textarea id="reason" name="reason" class="form-control" rows="4" required><?= htmlspecialchars($reason) ?></textarea>
                <span class="error-message"><?= $errors['reason'] ?? '' ?></span>
            </div>

            <button type="submit" class="btn">
                <i class="fas fa-calendar-check"></i> Book Appointment
            </button>
        </form>
    </div>

    <script>
        // Form validation
        document.getElementById('appointmentForm').addEventListener('submit', function(e) {
            let valid = true;
            
            // Validate name
            const nameInput = document.getElementById('name');
            if (nameInput.value.trim() === '') {
                nameInput.closest('.form-group').classList.add('has-error');
                nameInput.nextElementSibling.textContent = 'Name is required';
                nameInput.nextElementSibling.style.display = 'block';
                valid = false;
            }
            
            // Validate phone
            const phoneInput = document.getElementById('phone');
            if (phoneInput.value.trim() === '') {
                phoneInput.closest('.form-group').classList.add('has-error');
                phoneInput.nextElementSibling.textContent = 'Phone number is required';
                phoneInput.nextElementSibling.style.display = 'block';
                valid = false;
            }
            
            // Validate date
            const dateInput = document.getElementById('date');
            if (dateInput.value.trim() === '') {
                dateInput.closest('.form-group').classList.add('has-error');
                dateInput.nextElementSibling.textContent = 'Date is required';
                dateInput.nextElementSibling.style.display = 'block';
                valid = false;
            }
            
            // Validate time
            const timeInput = document.getElementById('time');
            if (timeInput.value.trim() === '') {
                timeInput.closest('.form-group').classList.add('has-error');
                timeInput.nextElementSibling.textContent = 'Time is required';
                timeInput.nextElementSibling.style.display = 'block';
                valid = false;
            }
            
            // Validate reason
            const reasonInput = document.getElementById('reason');
            if (reasonInput.value.trim() === '') {
                reasonInput.closest('.form-group').classList.add('has-error');
                reasonInput.nextElementSibling.textContent = 'Reason is required';
                reasonInput.nextElementSibling.style.display = 'block';
                valid = false;
            }
            
            if (!valid) {
                e.preventDefault();
                // Scroll to first error
                document.querySelector('.has-error').scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
            }
        });

        // Remove error class when user starts typing
        document.querySelectorAll('.form-control').forEach(input => {
            input.addEventListener('input', function() {
                this.closest('.form-group').classList.remove('has-error');
                const errorMessage = this.nextElementSibling;
                if (errorMessage && errorMessage.classList.contains('error-message')) {
                    errorMessage.style.display = 'none';
                }
            });
        });

        // Set minimum date to today
        document.getElementById('date').min = new Date().toISOString().split('T')[0];
    </script>
</body>
</html>