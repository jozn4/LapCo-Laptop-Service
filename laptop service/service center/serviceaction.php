<?php
include_once("../dboperation.php");
$obj = new dboperation();

if (isset($_POST['submit'])) {
    session_start();
$cid=$_SESSION['centerid'];
    $company_id = $_POST['company_id'];  // Should come from a dropdown or hidden input
    $model_id = $_POST['model_id'];      // Should come from a dropdown or hidden input
    $description = $_POST['description'];
 $servicename = $_POST['servicename'];

    // Check if a service with the same company and model already exists
    $sqlquery = "SELECT * FROM tbl_service WHERE servicename='$servicename'";
    $result = $obj->executequery($sqlquery);
    $rows = mysqli_num_rows($result);

    if ($rows >= 1) {
      echo "<script>alert('Service already exists!'); window.location='index.php';</script>";
    } else {
        // Insert new service
        $sqlquery1 = "INSERT INTO tbl_service (company_id, model_id, description,servicecenter_id,servicename) 
                      VALUES ('$company_id', '$model_id', '$description','$cid','$servicename')";

        $result1 = $obj->executequery($sqlquery1);

        if ($result1) {
            echo "<script>alert('Service Registered Successfully!'); window.location='index.php';</script>";
        } else {
            echo "<script>alert('Service Registration Failed!'); window.location='company.php';</script>";
        }
    }
}
?>
