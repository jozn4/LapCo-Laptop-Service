<?php
include_once("../dboperation.php");
$obj = new dboperation();

// Default filters
$fromDate = $_POST['fromDate'] ?? '';
$toDate = $_POST['toDate'] ?? '';

// Check if export button clicked
$export = isset($_POST['export']);

// Build query
$query = "SELECT sc.name AS center_name, 
                 COUNT(r.request_id) AS total_services, 
                 SUM(CASE WHEN r.status='paid' THEN 1 ELSE 0 END) AS paid_services, 
                 SUM(p.admin_commision) AS total_admin_commission
          FROM tbl_servicecenter sc
          LEFT JOIN tbl_request r ON sc.servicecenter_id = r.servicecenter_id
          LEFT JOIN tbl_payment p ON r.request_id = p.request_id
          WHERE sc.status='accepted'";

if (!empty($fromDate) && !empty($toDate)) {
    $query .= " AND p.date BETWEEN '$fromDate' AND '$toDate'";
}

$query .= " GROUP BY sc.servicecenter_id ORDER BY sc.name ASC";
$res = $obj->executequery($query);

// Calculate grand total admin commission
$grandTotalQuery = "SELECT SUM(admin_commision) as grand_total FROM tbl_payment";
if (!empty($fromDate) && !empty($toDate)) {
    $grandTotalQuery .= " WHERE date BETWEEN '$fromDate' AND '$toDate'";
}
$grandRes = $obj->executequery($grandTotalQuery);
$grandRow = mysqli_fetch_assoc($grandRes);
$grandTotal = $grandRow['grand_total'] ?? 0;

// EXPORT TO EXCEL - must be BEFORE any HTML output
if($export){
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=payments_report.xls");
    echo "S.No.\tService Center Name\tTotal Services\tPaid Services\tAdmin Commission\n";
    $sn = 1;
    while($row = mysqli_fetch_assoc($res)){
        echo "{$sn}\t{$row['center_name']}\t{$row['total_services']}\t{$row['paid_services']}\t{$row['total_admin_commission']}\n";
        $sn++;
    }
    echo "\t\t\tGrand Total\t$grandTotal\n";
    exit;
}

include_once('header.php');
?>

<br><br><br><br>
<!DOCTYPE html>
<html>
<head>
    <title>Payments Report</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .filter-box {
            margin-bottom: 20px;
            padding: 15px;
            border: 1px solid #ccc;
            border-radius: 8px;
            background: #f9f9f9;
            max-width: 700px;
        }
        .filter-box label { display: inline-block; width: 120px; font-weight: bold; }
        .filter-box input { padding: 6px; margin-bottom: 10px; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        table, th, td { border: 1px solid #ccc; }
        th { background: #36a2eb; color: #fff; padding: 10px; text-align: left; }
        td { padding: 8px; }
        tr:nth-child(even) { background: #f9f9f9; }
        .grand-total { margin-top: 15px; font-weight: bold; font-size: 1.1rem; }
        .export-btn { margin-bottom: 15px; }
        .export-btn button { padding: 8px 12px; background-color: #28a745; color: #fff; border: none; cursor: pointer; border-radius: 5px; }
        .export-btn button:hover { background-color: #218838; }
    </style>
</head>
<body>
    <h2>Payments Report</h2>

    <!-- Filter Form -->
    <form method="POST" class="filter-box">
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
            <th>Total Services</th>
            <th>Paid Services</th>
            <th>Admin Commission (₹)</th>
        </tr>
        <?php
        if (mysqli_num_rows($res) > 0) {
            $sn = 1;
            while ($row = mysqli_fetch_assoc($res)) {
                echo "<tr>
                        <td>{$sn}</td>
                        <td>{$row['center_name']}</td>
                        <td>{$row['total_services']}</td>
                        <td>{$row['paid_services']}</td>
                        <td>₹{$row['total_admin_commission']}</td>
                      </tr>";
                $sn++;
            }
        } else {
            echo "<tr><td colspan='5' style='text-align:center;'>No records found</td></tr>";
        }
        ?>
    </table>

    <div class="grand-total">
        Grand Total Admin Commission: ₹<?php echo $grandTotal; ?>
    </div>
</body>
</html>
<br><br><br><br>

<?php
include_once('footer.php');
?>
