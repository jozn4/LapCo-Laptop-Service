<?php
include_once("../dboperation.php");
$obj = new dboperation();

if (isset($_POST['district_id'])) {
    $district_id = $_POST['district_id'];

    $sql = "SELECT * FROM tbl_location WHERE district_id = '$district_id'";
    $result = $obj->executequery($sql);

    echo '<option value="">--Select Location--</option>';
    while ($row = mysqli_fetch_assoc($result)) {
        echo '<option value="' . $row['location_id'] . '">' . $row['location_name'] . '</option>';
    }
} else {
    echo '<option value="">Invalid Request</option>';
}
?>
