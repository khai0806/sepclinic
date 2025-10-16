<?php
session_start();
if (!isset($_SESSION['booking_data'])) {
    header("Location: book_appointment.php");
    exit();
}

$booking = $_SESSION['booking_data'];
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengesahan Tempahan - SepClinic</title>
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
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        /* Confirmation Box */
        .confirmation-container {
            max-width: 600px;
            width: 100%;
            text-align: center;
        }

        .confirmation-box {
            background: white;
            border-radius: 16px;
            padding: 50px 40px;
            box-shadow: var(--shadow);
            position: relative;
            overflow: hidden;
            transition: var(--transition);
        }

        .confirmation-box::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, var(--primary) 0%, var(--accent) 100%);
        }

        .confirmation-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .success-icon {
            font-size: 5rem;
            color: #4CAF50;
            margin-bottom: 25px;
            animation: bounce 1s ease;
        }

        .confirmation-box h2 {
            color: var(--dark);
            font-size: 2.2rem;
            margin-bottom: 15px;
            font-weight: 700;
        }

        .confirmation-box p {
            color: #636e72;
            font-size: 1.1rem;
            margin-bottom: 30px;
        }

        .booking-details {
            background: linear-gradient(135deg, #f8f9fa, #f1f3f4);
            border-radius: 12px;
            padding: 25px;
            margin: 30px 0;
            text-align: left;
            border-left: 4px solid var(--primary);
        }

        .booking-details h3 {
            color: var(--primary);
            margin-bottom: 20px;
            font-size: 1.3rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .booking-details h3 i {
            font-size: 1.3rem;
        }

        .detail-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            padding-bottom: 12px;
            border-bottom: 1px dashed #dfe6e9;
        }

        .detail-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .detail-label {
            font-weight: 600;
            color: var(--dark);
            min-width: 120px;
        }

        .detail-value {
            color: #636e72;
            text-align: right;
            flex: 1;
        }

        .instructions {
            background: linear-gradient(135deg, #e0f7f7, #e0f7f7);
            border-radius: 10px;
            padding: 20px;
            margin: 25px 0;
            text-align: left;
            border-left: 4px solid var(--primary);
        }

        .instructions h4 {
            color: var(--dark);
            margin-bottom: 12px;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .instructions ul {
            list-style-position: inside;
            padding-left: 5px;
        }

        .instructions li {
            margin-bottom: 8px;
            color: #636e72;
            font-size: 0.95rem;
        }

        .instructions li::before {
            content: '✓';
            color: var(--primary);
            font-weight: bold;
            margin-right: 8px;
        }

        /* Progress Bar */
        .progress-container {
            margin: 30px 0;
        }

        .progress-text {
            color: #636e72;
            margin-bottom: 10px;
            font-size: 0.95rem;
        }

        .progress-bar {
            width: 100%;
            height: 8px;
            background-color: #dfe6e9;
            border-radius: 10px;
            overflow: hidden;
            position: relative;
        }

        .progress {
            width: 0%;
            height: 100%;
            background: linear-gradient(90deg, var(--primary), var(--primary-dark));
            border-radius: 10px;
            transition: width 3s ease-in-out;
            animation: fillProgress 3s ease-in-out forwards;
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
            margin: 10px;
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

        .btn-secondary {
            background: white;
            color: var(--primary);
            border: 2px solid var(--primary);
        }

        .btn-secondary:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-3px);
        }

        .btn i {
            margin-right: 10px;
        }

        /* Animations */
        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {
                transform: translateY(0);
            }
            40% {
                transform: translateY(-20px);
            }
            60% {
                transform: translateY(-10px);
            }
        }

        @keyframes fillProgress {
            from {
                width: 0%;
            }
            to {
                width: 100%;
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-in {
            animation: fadeInUp 0.8s ease;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .confirmation-box {
                padding: 40px 25px;
            }
            
            .confirmation-box h2 {
                font-size: 1.8rem;
            }
            
            .success-icon {
                font-size: 4rem;
            }
            
            .detail-item {
                flex-direction: column;
                gap: 5px;
            }
            
            .detail-value {
                text-align: left;
            }
            
            .btn {
                width: 100%;
                margin: 5px 0;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 15px;
            }
            
            .confirmation-box {
                padding: 30px 20px;
            }
            
            .confirmation-box h2 {
                font-size: 1.6rem;
            }
            
            .booking-details, .instructions {
                padding: 20px 15px;
            }
        }
    </style>
</head>
<body>
    <div class="confirmation-container">
        <div class="confirmation-box fade-in">
            <i class="fas fa-check-circle success-icon"></i>
            <h2>Tempahan Diterima!</h2>
            <p>Terima kasih kerana membuat tempahan dengan SepClinic. Butiran temujanji anda sedang disediakan...</p>
            
            <!-- Booking Details -->
            <div class="booking-details fade-in" style="animation-delay: 0.2s">
                <h3><i class="fas fa-calendar-check"></i> Butiran Tempahan</h3>
                <div class="detail-item">
                    <span class="detail-label">Nama:</span>
                    <span class="detail-value"><?= htmlspecialchars($booking['name']) ?></span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Tarikh:</span>
                    <span class="detail-value"><?= htmlspecialchars($booking['date']) ?></span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Masa:</span>
                    <span class="detail-value"><?= htmlspecialchars($booking['time']) ?></span>
                </div>
                <?php if (isset($booking['doctor'])): ?>
                <div class="detail-item">
                    <span class="detail-label">Doktor:</span>
                    <span class="detail-value"><?= htmlspecialchars($booking['doctor']) ?></span>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- Instructions -->
            <div class="instructions fade-in" style="animation-delay: 0.4s">
                <h4><i class="fas fa-info-circle"></i> Arahan Penting</h4>
                <ul>
                    <li>Sila hadir 15 minit lebih awal sebelum temujanji</li>
                    <li>Bawa kad pengenalan dan kad insurans (jika ada)</li>
                    <li>Hubungi kami sekiranya perlu menukar temujanji</li>
                    <li>Gunakan topeng muka dan ikut protokol kesihatan</li>
                </ul>
            </div>
            
            <!-- Progress Bar -->
            <div class="progress-container fade-in" style="animation-delay: 0.6s">
                <div class="progress-text">Mengarahkan anda ke halaman utama...</div>
                <div class="progress-bar">
                    <div class="progress"></div>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="action-buttons fade-in" style="animation-delay: 0.8s">
                <button type="button" class="btn btn-secondary" onclick="printConfirmation()">
                    <i class="fas fa-print"></i> Cetak Pengesahan
                </button>
                <button type="button" class="btn btn-primary" onclick="redirectNow()">
                    <i class="fas fa-home"></i> Ke Halaman Utama
                </button>
            </div>
            
            <!-- Hidden Form for Auto Redirect -->
            <form id="redirectForm" action="index.php" method="post" style="display: none;">
                <input type="hidden" name="booking_success" value="1">
                <input type="hidden" name="name" value="<?= htmlspecialchars($booking['name']) ?>">
                <input type="hidden" name="service" value="<?= htmlspecialchars($booking['service']) ?>">
                <input type="hidden" name="date" value="<?= htmlspecialchars($booking['date']) ?>">
                <input type="hidden" name="time" value="<?= htmlspecialchars($booking['time']) ?>">
                <?php if (isset($booking['doctor'])): ?>
                <input type="hidden" name="doctor" value="<?= htmlspecialchars($booking['doctor']) ?>">
                <?php endif; ?>
            </form>
        </div>
    </div>

    <script>
        // Auto redirect after 5 seconds
        let redirectTimer = setTimeout(() => {
            document.getElementById('redirectForm').submit();
        }, 5000);
        
        // Manual redirect function
        function redirectNow() {
            clearTimeout(redirectTimer);
            document.getElementById('redirectForm').submit();
        }
        
        // Print confirmation function
        function printConfirmation() {
            const printContent = `
                <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px;">
                    <div style="text-align: center; margin-bottom: 20px;">
                        <h1 style="color: #00a8a8; margin-bottom: 10px;">SepClinic</h1>
                        <h2 style="color: #2d3436;">Pengesahan Tempahan</h2>
                    </div>
                    <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
                        <h3 style="color: #00a8a8; margin-bottom: 15px;">Butiran Tempahan</h3>
                        <p><strong>Nama:</strong> <?= htmlspecialchars($booking['name']) ?></p>
                        <p><strong>Perkhidmatan:</strong> <?= htmlspecialchars($booking['service']) ?></p>
                        <p><strong>Tarikh:</strong> <?= htmlspecialchars($booking['date']) ?></p>
                        <p><strong>Masa:</strong> <?= htmlspecialchars($booking['time']) ?></p>
                        <?php if (isset($booking['doctor'])): ?>
                        <p><strong>Doktor:</strong> <?= htmlspecialchars($booking['doctor']) ?></p>
                        <?php endif; ?>
                    </div>
                    <div style="border-top: 2px dashed #ddd; padding-top: 20px; font-size: 12px; color: #666;">
                        <p>Dicetak pada: ${new Date().toLocaleString('ms-MY')}</p>
                        <p>Terima kasih kerana memilih SepClinic</p>
                    </div>
                </div>
            `;
            
            const printWindow = window.open('', '_blank');
            printWindow.document.write(`
                <html>
                    <head>
                        <title>Pengesahan Tempahan - SepClinic</title>
                        <style>
                            body { font-family: Arial, sans-serif; margin: 20px; }
                            @media print {
                                body { margin: 0; }
                            }
                        </style>
                    </head>
                    <body>${printContent}</body>
                </html>
            `);
            printWindow.document.close();
            printWindow.focus();
            printWindow.print();
            printWindow.close();
        }
        
        // Add event listener for beforeunload to clear session
        window.addEventListener('beforeunload', function() {
            // Clear the booking session data when leaving the page
            fetch('index.php', { method: 'POST' });
        });
    </script>
</body>
</html>
<?php 
// Clear session data after display
unset($_SESSION['booking_data']); 
?>