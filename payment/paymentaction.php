<?php
include_once("../dboperation.php");
$obj = new dboperation();

if (isset($_POST['submit'])) {
   
    $rid = intval($_POST['rid']);
    $amount = floatval($_POST['amount']);
    $status = "paid";
    $date = date('Y-m-d'); 
    $adminCommission = ($amount * 3) / 100;
    $centerAmount   = $amount - $adminCommission;
    

    if ($rid <= 0 || $amount <= 0) {
        echo "<script>alert('Invalid input'); window.location='../customer/myrequest.php';</script>";
        exit;
    }

   
    $checkQuery = "SELECT * FROM tbl_payment WHERE request_id = '$rid'";
    $checkResult = $obj->executequery($checkQuery);

    if (mysqli_num_rows($checkResult) >= 1) {
        echo "<script>alert('Already paid!'); window.location='../customer/myrequest.php';</script>";
        exit;
    }

  
    $insertQuery = "INSERT INTO tbl_payment(request_id, status, date, amount,admin_commision) 
                    VALUES ('$rid', '$status', '$date', '$centerAmount',$adminCommission)";

    $insertResult = $obj->executequery($insertQuery);

    if ($insertResult) {

  $update = "UPDATE tbl_request SET status = 'paid' WHERE request_id = '$rid'";
        $res = $obj->executequery($update);

        echo "<script>alert('Payment successful!'); window.location='../customer/myrequest.php';</script>";
    } else {
        echo "<script>alert('Payment failed!'); window.location='../customer/myrequest.php';</script>";
    }
} else {
    echo "<script>alert('Invalid form submission'); window.location='../customer/myrequest.php';</script>";
}
?>
