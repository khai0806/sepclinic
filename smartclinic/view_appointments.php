<?php
include('config.php');
session_start();

// Handle NEXT (move to history)
if (isset($_GET['finish_id'])) {
    $finish_id = $_GET['finish_id'];
    $res = mysqli_query($connect, "SELECT * FROM appointments WHERE id='$finish_id'");
    $row = mysqli_fetch_assoc($res);
    if ($row) {
        $name = $row['name'];
        $phone = $row['phone'];
        $date = $row['date'];
        $time = $row['time'];
        $reason = $row['reason'];
        mysqli_query($connect, "INSERT INTO history (name, phone, date, time, reason) VALUES ('$name', '$phone', '$date', '$time', '$reason')");
        mysqli_query($connect, "DELETE FROM appointments WHERE id='$finish_id'");
    }
    header("Location: view_appointments.php");
    exit;
}

// Handle DELETE
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    mysqli_query($connect, "DELETE FROM appointments WHERE id='$delete_id'");
    header("Location: view_appointments.php");
    exit;
}

// Pagination setup
$perPage = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $perPage;

// Search functionality
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$searchCondition = '';
if (!empty($search)) {
    $search = mysqli_real_escape_string($connect, $search);
    $searchCondition = "WHERE name LIKE '%$search%' OR phone LIKE '%$search%' OR reason LIKE '%$search%'";
}

// Get total count for pagination
$countSql = "SELECT COUNT(*) as total FROM appointments $searchCondition";
$countResult = mysqli_query($connect, $countSql);
$totalRows = mysqli_fetch_assoc($countResult)['total'];
$totalPages = ceil($totalRows / $perPage);

// Fetch paginated appointments
$sql = "SELECT * FROM appointments $searchCondition ORDER BY date DESC, time DESC LIMIT $offset, $perPage";
$result = mysqli_query($connect, $sql);

$appointments = [];
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $appointments[] = $row;
    }
}

// Helper functions
function formatDisplayDate($date) { return date("d M Y", strtotime($date)); }
function formatDisplayTime($time) { return date("h:i A", strtotime($time)); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Appointment List - SepClinic</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <style>
    :root {
      --primary: #166088;
      --primary-dark: #0f4562;
      --secondary: #4a6fa5;
      --success: #28a745;
      --success-hover: #218838;
      --danger: #dc3545;
      --danger-hover: #c82333;
      --light: #f8f9fa;
      --dark: #343a40;
      --gray: #6c757d;
      --border: #e0e3e7;
      --shadow: rgba(0,0,0,0.08);
      --shadow-hover: rgba(0,0,0,0.12);
    }
    
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    
    body { 
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif; 
      background: linear-gradient(135deg, #f5f7fa 0%, #e4edf5 100%);
      padding: 20px;
      color: var(--dark);
      line-height: 1.6;
    }
    
    .container { 
      max-width: 1200px; 
      margin: 20px auto;
      background: #fff; 
      border-radius: 12px; 
      box-shadow: 0 8px 30px var(--shadow);
      overflow: hidden;
    }
    
    .header { 
      background: linear-gradient(135deg, var(--primary), var(--secondary)); 
      color: white; 
      padding: 25px 30px; 
      display: flex; 
      justify-content: space-between; 
      align-items: center;
      position: relative;
    }
    
    .header::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.5), transparent);
    }
    
    .header h2 {
      font-weight: 600;
      font-size: 1.8rem;
      display: flex;
      align-items: center;
      gap: 12px;
    }
    
    .header i {
      font-size: 1.6rem;
    }
    
    .top-links { 
      display: flex; 
      justify-content: space-between; 
      align-items: center;
      margin: 25px 30px;
      flex-wrap: wrap;
      gap: 15px;
    }
    
    .search-box {
      display: flex;
      max-width: 400px;
      flex-grow: 1;
    }
    
    .search-box input {
      flex-grow: 1;
      padding: 12px 16px;
      border: 1px solid var(--border);
      border-radius: 8px 0 0 8px;
      font-size: 15px;
      transition: all 0.3s;
    }
    
    .search-box input:focus {
      outline: none;
      border-color: var(--secondary);
      box-shadow: 0 0 0 3px rgba(74, 111, 165, 0.2);
    }
    
    .search-btn {
      background: var(--secondary);
      color: white;
      border: none;
      border-radius: 0 8px 8px 0;
      padding: 0 18px;
      cursor: pointer;
      transition: background 0.3s;
    }
    
    .search-btn:hover {
      background: var(--primary);
    }
    
    .btn { 
      padding: 10px 16px; 
      border: none; 
      border-radius: 8px; 
      cursor: pointer; 
      font-size: 14px; 
      text-decoration: none; 
      color: white;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-weight: 500;
      transition: all 0.3s ease;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    
    .btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 8px var(--shadow-hover);
    }
    
    .btn-next { 
      background: var(--success);
    }
    
    .btn-next:hover { 
      background: var(--success-hover);
    }
    
    .btn-delete { 
      background: var(--danger);
    }
    
    .btn-delete:hover { 
      background: var(--danger-hover);
    }
    
    .btn-history { 
      background: var(--secondary); 
    }
    
    .btn-history:hover { 
      background: var(--primary-dark);
    }
    
    table { 
      width: 100%; 
      border-collapse: separate;
      border-spacing: 0;
      margin: 0;
    }
    
    th, td { 
      padding: 16px 20px; 
      text-align: left; 
      border-bottom: 1px solid var(--border);
    }
    
    th { 
      background: var(--secondary); 
      color: white; 
      font-weight: 600;
      position: sticky;
      top: 0;
    }
    
    tr:last-child td {
      border-bottom: none;
    }
    
    tr:hover td { 
      background: var(--light); 
    }
    
    .actions { 
      display: flex; 
      gap: 10px; 
    }
    
    .empty-state {
      text-align: center;
      padding: 40px 20px;
      color: var(--gray);
    }
    
    .empty-state i {
      font-size: 3rem;
      margin-bottom: 15px;
      color: #dee2e6;
    }
    
    .pagination {
      display: flex;
      justify-content: center;
      padding: 25px;
      gap: 8px;
    }
    
    .page-btn {
      padding: 8px 14px;
      border: 1px solid var(--border);
      background: white;
      border-radius: 6px;
      cursor: pointer;
      transition: all 0.3s;
    }
    
    .page-btn:hover {
      background: var(--light);
    }
    
    .page-btn.active {
      background: var(--secondary);
      color: white;
      border-color: var(--secondary);
    }
    
    .stats {
      display: flex;
      gap: 15px;
      margin-bottom: 20px;
      flex-wrap: wrap;
    }
    
    .stat-card {
      background: white;
      border-radius: 10px;
      padding: 18px;
      box-shadow: 0 3px 10px var(--shadow);
      flex: 1;
      min-width: 180px;
      border-left: 4px solid var(--secondary);
    }
    
    .stat-value {
      font-size: 1.8rem;
      font-weight: 700;
      color: var(--primary);
    }
    
    .stat-label {
      font-size: 0.9rem;
      color: var(--gray);
      margin-top: 5px;
    }
    
    @media (max-width: 768px) {
      body {
        padding: 10px;
      }
      
      .container {
        border-radius: 8px;
      }
      
      .header {
        padding: 20px;
      }
      
      .header h2 {
        font-size: 1.4rem;
      }
      
      .top-links {
        margin: 20px;
        flex-direction: column;
        align-items: stretch;
      }
      
      .search-box {
        max-width: 100%;
      }
      
      th, td {
        padding: 12px 15px;
      }
      
      .actions {
        flex-direction: column;
        gap: 8px;
      }
      
      table {
        font-size: 0.9rem;
      }
    }
  </style>
</head>
<body>

<div class="container">
  <div class="header">
    <h2><i class="fas fa-calendar-alt"></i> Appointment List - SepClinic</h2>
  </div>

  <div class="top-links">
    <a href="admin_page.php" class="btn btn-history"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
    
    <form method="GET" class="search-box">
      <input type="text" name="search" placeholder="Search appointments..." value="<?= htmlspecialchars($search) ?>">
      <button type="submit" class="search-btn"><i class="fas fa-search"></i></button>
    </form>
  </div>

  <div style="padding: 0 30px;">
    <div class="stats">
      <div class="stat-card">
        <div class="stat-value"><?= $totalRows ?></div>
        <div class="stat-label">Total Appointments</div>
      </div>
    </div>
  </div>

  <div style="overflow-x: auto;">
    <table>
      <thead>
        <tr>
          <th>Name</th>
          <th>Phone</th>
          <th>Date</th>
          <th>Time</th>
          <th>Reason</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (count($appointments) > 0): ?>
          <?php foreach ($appointments as $app): ?>
            <tr>
              <td><?= htmlspecialchars($app['name']) ?></td>
              <td><?= htmlspecialchars($app['phone']) ?></td>
              <td><?= formatDisplayDate($app['date']) ?></td>
              <td><?= formatDisplayTime($app['time']) ?></td>
              <td><?= htmlspecialchars($app['reason'] ?: 'N/A') ?></td>
              <td class="actions">
                <a href="?finish_id=<?= $app['id'] ?>" class="btn btn-next" onclick="return confirm('Mark this patient as finished?')"><i class="fas fa-check"></i> Next</a>
                <a href="?delete_id=<?= $app['id'] ?>" class="btn btn-delete" onclick="return confirm('Delete this record?')"><i class="fas fa-trash"></i> Delete</a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="6" class="empty-state">
              <i class="fas fa-calendar-times"></i>
              <h3>No appointments found</h3>
              <p>There are currently no appointments matching your criteria.</p>
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <?php if ($totalPages > 1): ?>
    <div class="pagination">
      <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>" class="page-btn <?= $i == $page ? 'active' : '' ?>"><?= $i ?></a>
      <?php endfor; ?>
    </div>
  <?php endif; ?>
</div>
</body>
</html>