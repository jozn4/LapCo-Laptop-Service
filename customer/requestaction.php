<?php
include_once("../dboperation.php");
$obj = new dboperation();

if (isset($_POST['submit'])) {
    session_start();
$cusid=$_SESSION['customerid'];
    $company_id = $_POST['company_id']; 
    $model_id = $_POST['model_id'];      
    $description = $_POST['description'];
    $tid='null';
    $serviceid=$_POST['serviceid'];//service id
    $cid=$_POST['centerid'];//service center
    $status = "pending";
    $date = date('y-m-d');
    $returndate='null';
    $amount='null';
    
    $sqlquery = "SELECT * 
             FROM tbl_request 
             WHERE cus_id = '$cusid' 
               AND service_id = '$serviceid' 
               AND servicecenter_id = '$cid' 
               AND status = 'pending'";
               
    $result = $obj->executequery($sqlquery);
    $rows = mysqli_num_rows($result);

    if ($rows >= 1) {
     echo "<script>alert('already Booked!'); window.location='index.php';</script>";
    } else {
        // Insert new service
        $sqlquery1 = "INSERT INTO tbl_request (company_id,cus_id,model_id,reason,status,reg_date,amount,servicecenter_id,service_id,tid,return_date) 
                      VALUES ('$company_id', '$cusid','$model_id', '$description','$status','$date','$amount','$cid','$serviceid','$tid','$returndate')";

        $result1 = $obj->executequery($sqlquery1);

        if ($result1) {
           echo "<script>alert('Request sended Successfully!'); window.location='index.php';</script>";
        } else {
            echo "<script>alert('Request Failed!'); window.location='index.php';</script>";
        }
    }
}
?>
