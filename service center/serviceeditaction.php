<?php

include_once("../dboperation.php");
$obj = new dboperation();
if (isset($_POST['submit'])) {
    $service_id = $_POST['id'];
    
    $company_id = $_POST['company_id'];
    $model_id = $_POST['model_id'];
    $description = $_POST['description'];
    $servicename = $_POST['servicename'];

    $updateQuery = "UPDATE tbl_service 
                    SET company_id='$company_id',
                        model_id='$model_id',
                        description='$description',
                        servicename='$servicename'
                    WHERE service_id='$service_id'";

    $res = $obj->executequery($updateQuery);

    if ($res) {
        // check if row actually updated
        if (mysqli_affected_rows($obj->con) > 0) {
            echo "<script>alert('Service Updated Successfully!'); window.location='index.php';</script>";
        } else {
            echo "<script>alert('No changes made or invalid service!'); window.location='index.php';</script>";
        }
    } else {
        echo "<script>alert('Update Failed!'); window.location='index.php';</script>";
    }
}
?>