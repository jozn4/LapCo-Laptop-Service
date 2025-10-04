<?php
session_start();
include_once("../dboperation.php");
$obj = new dboperation();
$rid=$_POST['requestid'];
// Ensure service center is logged in
if (!isset($_SESSION['centerid'])) {
    echo "<script>alert('Please login first!'); window.location='login.php';</script>";
    exit();
}


// When form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $date       = $_POST['date'];

    $amount        = $_POST['amount'];
$s="updated";
    $sql = "UPDATE tbl_request 
            SET amount='$amount', return_date='$date', status='$s'
            WHERE request_id='$rid'";

    $result = $obj->executequery($sql);

    if ($result) {
        echo "<script>alert('Assigned successfully!'); window.location='viewrequest.php';</script>";
    } else {
        echo "<script>alert('Failed to assign technician!'); window.location='viewrequest.ph.php';</script>";
    }
    exit();
}
    ?>