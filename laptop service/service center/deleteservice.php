<?php
include("../dboperation.php");
$obj = new dboperation();

if (isset($_GET["service_id"])) {
    $id = intval($_GET["service_id"]); // sanitize input

    // Delete query
    $sql = "DELETE FROM tbl_service WHERE service_id = $id";
    $res = $obj->executequery($sql);

    if ($res) {
        echo "<script>alert('Deleted Successfully!!');window.location='servicesview.php'</script>";
    } else {
        echo "<script>alert('Error deleting service!');window.location='servicesview.php'</script>";
    }
} else {
    echo "<script>alert('Invalid request!');window.location='servicesview.php'</script>";
}
?>
