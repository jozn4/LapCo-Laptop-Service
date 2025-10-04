<?php
include_once('header.php');
include_once("../dboperation.php");
$obj = new dboperation();

// Count Service Centers
$q1 = "SELECT COUNT(*) as totalCenters FROM tbl_servicecenter WHERE status='accepted'";
$res1 = $obj->executequery($q1);
$row1 = mysqli_fetch_assoc($res1);
$totalCenters = $row1['totalCenters'];

// Count Paid Services
$q2 = "SELECT COUNT(*) as paidServices FROM tbl_request WHERE status='paid'";
$res2 = $obj->executequery($q2);
$row2 = mysqli_fetch_assoc($res2);
$paidServices = $row2['paidServices'];

// Total Admin Commission
$q3 = "SELECT SUM(admin_commision) as totalCommission FROM tbl_payment";
$res3 = $obj->executequery($q3);
$row3 = mysqli_fetch_assoc($res3);
$totalCommission = $row3['totalCommission'] ?? 0;

// Count Customers
$q4 = "SELECT COUNT(*) as totalCustomers FROM tbl_customer";
$res4 = $obj->executequery($q4);
$row4 = mysqli_fetch_assoc($res4);
$totalCustomers = $row4['totalCustomers'];

// Service Center Earnings = already stored as amount in tbl_payment
$q5 = "SELECT SUM(amount) as totalPaid FROM tbl_payment";
$res5 = $obj->executequery($q5);
$row5 = mysqli_fetch_assoc($res5);
$totalPaid = $row5['totalPaid'] ?? 0;
$centerEarnings = $totalPaid;
?>
<br><br><br><br>
<!DOCTYPE html>
<html>
<head>
  <title>Admin Reports</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 20px;
      background: #f9f9f9;
    }
    h2 {
      text-align: center;
      margin-bottom: 30px;
    }
    .card-container {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      justify-content: center;
      margin-bottom: 40px;
    }
    .card {
      flex: 1 1 calc(20% - 20px);
      background: #fff;
      border-radius: 12px;
      padding: 20px;
      text-align: center;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      min-width: 200px;
      transition: 0.3s;
    }
    .card:hover {
      transform: translateY(-5px);
    }
    .card h3 {
      margin: 10px 0 0;
      font-size: 1.8rem;
      color: #333;
    }
    .card p {
      margin: 5px 0 0;
      color: #777;
      font-size: 0.95rem;
    }
    .card i {
      font-size: 2rem;
      margin-bottom: 10px;
      color: #36a2eb;
    }
    .chart-container {
      display: flex;
      gap: 40px;
      justify-content: center;
      flex-wrap: wrap;
    }
    canvas {
      max-width: 500px !important;
      max-height: 500px !important;
    }
  </style>
</head>
<body>
  <h2>Overall Reports</h2>

  <!-- Cards -->
  <div class="card-container">
    <div class="card">
      <i class="fas fa-building"></i>
      <h3><?php echo $totalCenters; ?></h3>
      <p>Total Service Centers</p>
    </div>
    <div class="card">
      <i class="fas fa-tools"></i>
      <h3><?php echo $paidServices; ?></h3>
      <p>Paid Services</p>
    </div>
    <div class="card">
      <i class="fas fa-coins"></i>
      <h3>₹<?php echo $totalCommission; ?></h3>
      <p>Admin Commission</p>
    </div>
    
    <div class="card">
      <i class="fas fa-users"></i>
      <h3><?php echo $totalCustomers; ?></h3>
      <p>Total Customers</p>
    </div>
  </div>

  <!-- Charts -->
  <div class="chart-container">
    <canvas id="pieChart"></canvas>
    <canvas id="barChart"></canvas>
  </div>

  <script>
    // Pie Chart (without Service Center Earnings)
    const pieCtx = document.getElementById('pieChart').getContext('2d');
    new Chart(pieCtx, {
      type: 'pie',
      data: {
        labels: [
          'Admin Commission (₹)',
          'Service Centers',
          'Paid Services',
          'Customers'
        ],
        datasets: [{
          data: [
            <?php echo $totalCommission; ?>,
            <?php echo $totalCenters; ?>,
            <?php echo $paidServices; ?>,
            <?php echo $totalCustomers; ?>
          ],
          backgroundColor: ['#ff6384', '#36a2eb', '#4caf50', '#9c27b0']
        }]
      }
    });

    // Bar Chart (keep everything)
    const barCtx = document.getElementById('barChart').getContext('2d');
    new Chart(barCtx, {
      type: 'bar',
      data: {
        labels: [
          'Service Centers',
          'Paid Services',
          'Admin Commission',
          'Service Center Earnings',
          'Customers'
        ],
        datasets: [{
          label: 'Report Data',
          data: [
            <?php echo $totalCenters; ?>,
            <?php echo $paidServices; ?>,
            <?php echo $totalCommission; ?>,
            <?php echo $centerEarnings; ?>,
            <?php echo $totalCustomers; ?>
          ],
          backgroundColor: ['#36a2eb', '#4caf50', '#ff6384', '#ff9800', '#9c27b0']
        }]
      },
      options: {
        responsive: true,
        scales: {
          y: { beginAtZero: true }
        }
      }
    });
  </script>
</body>
</html>
<br><br><br><br>
<?php
include_once('footer.php');
?>
