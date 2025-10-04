<?php
include_once("../dboperation.php");
$obj = new dboperation();

if (isset($_POST['company_id'])) {
    $company_id = $_POST['company_id'];

    $sql = "SELECT * FROM tbl_model WHERE company_id = '$company_id'";
    $result = $obj->executequery($sql);

    echo '<option value="">--Select model--</option>';
    while ($row = mysqli_fetch_assoc($result)) {
        echo '<option value="' . $row['model_id'] . '">' . $row['model_name'] . '</option>';
    }
} else {
    echo '<option value="">Invalid Request</option>';
}
?>


