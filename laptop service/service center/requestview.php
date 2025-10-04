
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

$centerid = $_SESSION['centerid'];

// Fetch requests for this service center
$sql = "SELECT r.request_id, c.cus_name, m.model_name, comp.company_name, r.reason, r.status, r.reg_date, r.return_date, r.amount
        FROM tbl_request r
        JOIN tbl_customer c ON r.cus_id = c.cus_id
        JOIN tbl_model m ON r.model_id = m.model_id
        JOIN tb_company comp ON r.company_id = comp.company_id
        WHERE status='pending' and r.servicecenter_id = '$centerid'
        ORDER BY r.request_id DESC ";

$result = $obj->executequery($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Requests</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f9fa;
            padding: 20px;
        }
        h2 {
            text-align: center;
            color: navy;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0px 2px 6px rgba(0,0,0,0.1);
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }
        th {
            background: navy;
            color: white;
        }
        tr:nth-child(even) {
            background: #f2f2f2;
        }
        .btn {
            padding: 6px 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .approve { background: green; color: white; }
        .reject { background: red; color: white; }
    </style>
</head>
<body>

<h2>New Service Requests</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Customer</th>
        <th>Company</th>
        <th>Model</th>
        <th>Reason</th>
        <th>Status</th>
        <th>Request Date</th>
       
        <th>Action</th>
    </tr>

    <?php
    if (mysqli_num_rows($result) > 0) {
        $i=1;
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td> $i </td>
                    <td>{$row['cus_name']}</td>
                    <td>{$row['company_name']}</td>
                    <td>{$row['model_name']}</td>
                    <td>{$row['reason']}</td>
                    <td>{$row['status']}</td>
                    <td>{$row['reg_date']}</td>
                   
                    <td>
                        <a href='updaterequest.php?id={$row['request_id']}&action=approve'><button class='btn approve'>Approve</button></a>
                        <a href='updaterequest.php?id={$row['request_id']}&action=reject'><button class='btn reject'>Reject</button></a>
                    </td>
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
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
  <?php
 include_once('footer.php');
 ?>