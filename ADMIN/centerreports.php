<?php
include_once("../dboperation.php");
$obj = new dboperation();

// Default values
$statusFilter = $_POST['status'] ?? 'all';
$fromDate = $_POST['fromDate'] ?? '';
$toDate = $_POST['toDate'] ?? '';

// Check if export button clicked
$export = isset($_POST['export']);

// Build query
$query = "SELECT name, reg_date, status FROM tbl_servicecenter WHERE 1=1";

// Status filter
if ($statusFilter != 'all') {
    $query .= " AND status = '$statusFilter'";
}

// Date filter
if (!empty($fromDate) && !empty($toDate)) {
    $query .= " AND reg_date BETWEEN '$fromDate' AND '$toDate'";
}

$query .= " ORDER BY reg_date DESC";
$res = $obj->executequery($query);

// EXPORT TO EXCEL - must be BEFORE HTML output
if($export){
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=service_center_report.xls");
    echo "S.No.\tService Center Name\tRegistration Date\tStatus\n";
    $sn = 1;
    while($row = mysqli_fetch_assoc($res)){
        echo "{$sn}\t{$row['name']}\t{$row['reg_date']}\t{$row['status']}\n";
        $sn++;
    }
    exit;
}

include_once('header.php');
?>

<br><br><br><br>
<!DOCTYPE html>
<html>
<head>
  <title>Service Center Report</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 20px; }
    .filter-box {
      margin-bottom: 20px;
      padding: 15px;
      border: 1px solid #ccc;
      border-radius: 8px;
      background: #f9f9f9;
      max-width: 650px;
    }
    .filter-box label { display: inline-block; width: 120px; font-weight: bold; }
    .filter-box input, .filter-box select { padding: 6px; margin-bottom: 10px; }
    table { width: 100%; border-collapse: collapse; margin-top: 15px; }
    table, th, td { border: 1px solid #ccc; }
    th { background: #36a2eb; color: #fff; padding: 10px; text-align: left; }
    td { padding: 8px; }
    tr:nth-child(even) { background: #f9f9f9; }
    .export-btn { margin-bottom: 15px; }
    .export-btn button { padding: 8px 12px; background-color: #28a745; color: #fff; border: none; cursor: pointer; border-radius: 5px; }
    .export-btn button:hover { background-color: #218838; }
  </style>
</head>
<body>
  <h2>Service Center Report</h2>

  <!-- Filter Form -->
  <form method="POST" class="filter-box">
    <div>
      <label>Status:</label>
      <select name="status">
        <option value="all" <?php if($statusFilter=='all') echo 'selected'; ?>>All</option>
        <option value="accepted" <?php if($statusFilter=='accepted') echo 'selected'; ?>>Accepted</option>
        <option value="pending" <?php if($statusFilter=='pending') echo 'selected'; ?>>Pending</option>
      </select>
    </div>
    <div>
      <label>From Date:</label>
      <input type="date" name="fromDate" value="<?php echo $fromDate; ?>">
    </div>
    <div>
      <label>To Date:</label>
      <input type="date" name="toDate" value="<?php echo $toDate; ?>">
    </div>
    <div>
      <button type="submit">Generate Report</button>
    </div>
  </form>

  <!-- Excel Export Button -->
  <div class="export-btn">
    <form method="POST" action="">
        <input type="hidden" name="status" value="<?php echo $statusFilter; ?>">
        <input type="hidden" name="fromDate" value="<?php echo $fromDate; ?>">
        <input type="hidden" name="toDate" value="<?php echo $toDate; ?>">
        <button type="submit" name="export">Download Excel</button>
    </form>
  </div>

  <!-- Results Table -->
  <table>
    <tr>
      <th>S.No.</th>
      <th>Service Center Name</th>
      <th>Registration Date</th>
      <th>Status</th>
    </tr>
    <?php
    if (mysqli_num_rows($res) > 0) {
        $sn = 1; // Initialize serial number
        while($row = mysqli_fetch_assoc($res)) {
            echo "<tr>
                    <td>{$sn}</td>
                    <td>{$row['name']}</td>
                    <td>{$row['reg_date']}</td>
                    <td>".ucfirst($row['status'])."</td>
                  </tr>";
            $sn++; // Increment serial number
        }
    } else {
        echo "<tr><td colspan='4' style='text-align:center;'>No records found</td></tr>";
    }
    ?>
  </table>
</body>
</html>
<br><br><br><br><br><br><br><br><br>
<?php
include_once('footer.php');
?>
