<?php
session_start();
include('header.php');
include_once("../dboperation.php");
$obj = new dboperation();

// Check technician login
if (!isset($_SESSION['tid'])) {
    echo "<script>alert('Please login first!'); window.location='login.php';</script>";
    exit();
}

$tid = $_SESSION['tid'];

// Fetch completed services
$sql = "SELECT r.request_id, c.cus_name, comp.company_name, m.model_name, r.reason, r.status, r.reg_date, r.return_date, r.amount
        FROM tbl_request r
        JOIN tbl_customer c ON r.cus_id = c.cus_id
        JOIN tbl_model m ON r.model_id = m.model_id
        JOIN tb_company comp ON r.company_id = comp.company_id
        WHERE r.status='paid' AND r.tid='$tid'
        ORDER BY r.request_id DESC";

$result = $obj->executequery($sql);
?>
<br><br><br><br>
<!DOCTYPE html>
<html>
<head>
    <title>Completed Works</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f8f9fa; padding: 20px; }
        h2 { text-align: center; color: navy; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; background: #fff; box-shadow: 0px 2px 6px rgba(0,0,0,0.1); }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
        th { background: navy; color: white; }
        tr:nth-child(even) { background: #f2f2f2; }
    </style>
</head>
<body>

<h2>Completed Services</h2>

<table>
    <tr>
        <th>S.No.</th>
        <th>Customer</th>
        <th>Company</th>
        <th>Model</th>
        <th>Reason</th>
        <th>Status</th>
        <th>Request Date</th>
        <th>Return Date</th>
        <th>Amount</th>
    </tr>

    <?php
    if (mysqli_num_rows($result) > 0) {
        $i = 1;
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>{$i}</td>
                    <td>{$row['cus_name']}</td>
                    <td>{$row['company_name']}</td>
                    <td>{$row['model_name']}</td>
                    <td>{$row['reason']}</td>
                    <td>{$row['status']}</td>
                    <td>{$row['reg_date']}</td>
                    <td>{$row['return_date']}</td>
                    <td>{$row['amount']}</td>
                  </tr>";
            $i++;
        }
    } else {
        echo "<tr><td colspan='9'>No completed services found</td></tr>";
    }
    ?>
</table>

</body>
</html>
<br><br><br><br><br><br><br><br><br><br><br>

<?php include_once('footer.php'); ?>
