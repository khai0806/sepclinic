<?php
include('config.php');
session_start();

$result = mysqli_query($connect, "SELECT * FROM history ORDER BY completed_at DESC");

function formatDisplayDate($date) { return date("d M Y", strtotime($date)); }
function formatDisplayTime($time) { return date("h:i A", strtotime($time)); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Patient History - SepClinic</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
body { font-family:'Inter',sans-serif; background:#f0f2f5; padding:20px; }
.container { max-width:1200px; margin:auto; background:white; border-radius:8px; box-shadow:0 4px 12px rgba(0,0,0,0.08); }
.header { background:linear-gradient(135deg,#4a6fa5,#166088); color:white; padding:25px 30px; display:flex; justify-content:space-between; align-items:center; }
table { width:100%; border-collapse:collapse; margin-top:20px; }
th,td { padding:12px 15px; text-align:left; border-bottom:1px solid #e0e3e7; }
th { background:#4a6fa5; color:white; }
.btn-back { background:#4a6fa5; color:white; text-decoration:none; padding:10px 16px; border-radius:6px; margin:20px; display:inline-block; }
.btn-back:hover { background:#3a5785; }
</style>
</head>
<body>

<div class="container">
  <div class="header">
    <h2><i class="fas fa-clock"></i> Patient History</h2>
  </div>

  <a href="admin_page.php" class="btn-back"><i class="fas fa-arrow-left"></i> Back to Appointments</a>

  <table>
    <thead>
      <tr>
        <th>Name</th>
        <th>Phone</th>
        <th>Date</th>
        <th>Time</th>
        <th>Reason</th>
        <th>Completed At</th>
      </tr>
    </thead>
    <tbody>
      <?php if (mysqli_num_rows($result) > 0): ?>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
          <tr>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['phone']) ?></td>
            <td><?= formatDisplayDate($row['date']) ?></td>
            <td><?= formatDisplayTime($row['time']) ?></td>
            <td><?= htmlspecialchars($row['reason']) ?></td>
            <td><?= $row['completed_at'] ?></td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="6" style="text-align:center;">No history found.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
</body>
</html>
