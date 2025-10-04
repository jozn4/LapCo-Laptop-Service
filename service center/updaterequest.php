<?php
session_start();
 include('header.php');
include_once("../dboperation.php");
$obj = new dboperation();

// Ensure service center is logged in
if (!isset($_SESSION['centerid'])) {
    echo "<script>alert('Please login first!'); window.location='login.php';</script>";
    exit();
}

$centerid = $_SESSION['centerid'];

// Get parameters from URL
if (isset($_GET['id']) && isset($_GET['action'])) {
    $request_id = intval($_GET['id']);
    $action = $_GET['action'];

    if ($action == "approve") {
        $status = "approved";
    } elseif ($action == "reject") {
        $status = "rejected";
    } else {
        echo "<script>alert('Invalid action!'); window.location='requestview.php';</script>";
        exit();
    }

    // Update query
    $sql = "UPDATE tbl_request 
            SET status = '$status' 
            WHERE request_id = '$request_id' 
              AND servicecenter_id = '$centerid'";

    $result = $obj->executequery($sql);

    if ($result) {
        echo "<script>alert('Request $status successfully!'); window.location='requestview.php';</script>";
    } else {
        echo "<script>alert('Failed to update request!'); window.location='requestview.php';</script>";
    }

} else {
    echo "<script>alert('Invalid request!'); window.location='requestview.php';</script>";
}
?>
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