<?php
session_start();
include('header.php');
include_once("../dboperation.php");
$obj = new dboperation();
// Assuming servicecenter id is stored in session after login
if (!isset($_SESSION['centerid'])) {
    echo "<script>alert('Please login first!'); window.location='login.php';</script>";
    exit();
}
$cusid = $_SESSION['customerid'];
// Fetch requests for this service center
$sql = "SELECT r.request_id,r.amount, c.cus_name, m.model_name, comp.company_name, r.reason, r.status, r.reg_date, r.return_date, r.amount
        FROM tbl_request r
        JOIN tbl_customer c ON r.cus_id = c.cus_id
        JOIN tbl_model m ON r.model_id = m.model_id
        JOIN tb_company comp ON r.company_id = comp.company_id
        WHERE r.cus_id = '$cusid'
        ORDER BY r.request_id DESC ";
$result = $obj->executequery($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Requests</title>
         <link rel="stylesheet" type="text/css" href="css/myrequest.css">
</head>
<body>
<br><br><br><br>
<h2>My Requests</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Company</th>
        <th>Model</th>
        <th>Reason</th>
        <th>Request Date</th>
        <th>Amount</th>
        <th>Status</th>
        <th>Action</th>
    </tr>
    <?php
    if (mysqli_num_rows($result) > 0) {
       $i=1;
while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
            <td> $i </td>
            <td>{$row['company_name']}</td>
            <td>{$row['model_name']}</td>
            <td>{$row['reason']}</td>
            <td>{$row['reg_date']}</td>
                        <td>{$row['amount']}</td>

            <td>";
    // ✅ Show View Technician button if status = assigned
    if ($row['status'] === 'assigned') {
        echo "<a href='viewtech.php?reqid={$row['request_id']}'><button class='btn approve'>View Details</button></a>";
    } else {
        echo $row['status'];
    }
    echo "</td>
            <td>";
    // ✅ Show Payment only if status=accepted AND amount is set
    if ($row['status'] === 'updated') {
        if (!empty($row['amount']) && $row['amount'] > 0) {
            echo "<a href='../payment/payment.php?rid={$row['request_id']}' class='btn btn-warning btn-sm'>Pay Now</a>";
        } else {
            echo "<button class='btn btn-secondary btn-sm' disabled>Payment</button>";
        }
    } else {
        echo "-";
    }
    echo "</td>
          </tr>";
    $i++;
}
    } else {
        echo "<tr><td colspan='10'>No requests found</td></tr>";
    }
    ?>
</table>
</body>
</html>
<br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>
<?php
include_once('footer.php');
?>
