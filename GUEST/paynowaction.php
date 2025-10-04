<?php
include_once("../dboperation.php");
$obj = new dboperation();

if (isset($_POST['submit'])) {
    $planid       = $_POST['planid'];
     
    $centerid     = $_POST['centerid'];     // optional
    $amount       = $_POST['amount'];
    $status       = "paid";
    $paymentdate  = date('Y-m-d'); 
    $renewvaldate = $_POST['renewvaldate']; 

    // Insert into payment table
    $sqlquery1 = "INSERT INTO tbl_paymentplan(pid, servicecenter_id, amount, regdate, status, renewvaldate) 
                  VALUES('$planid', '$centerid', '$amount', '$paymentdate', '$status', '$renewvaldate')";
    $result1 = $obj->executequery($sqlquery1);


        // If service center id is set → update service center table
        if (!empty($centerid)) {
            $sql1 = "UPDATE tbl_servicecenter 
                     SET pid='$planid', status='$status', renewvaldate='$renewvaldate' 
                     WHERE servicecenter_id='$centerid'";
            $result = $obj->executequery($sql1);

            if ($result == 1) {
                echo "<script>alert('Service Center plan saved successfully!!');window.location='login.php'</script>";
            } else {
                echo "<script>alert('Service Center plan update failed!!');window.location='login.php'</script>";
            }
        }
    } else {
        echo "<script>alert('Plan registration failed!!');window.location='login.php'</script>";
    }

?>
