<?php
include_once("../dboperation.php");
$obj = new dboperation();

if (isset($_GET['sid'])) {
    $sid = $_GET['sid'];

    // Fetch service center details
    $s = "SELECT * FROM tbl_servicecenter WHERE servicecenter_id = $sid";
    $res = $obj->executequery($s);

    if ($res && mysqli_num_rows($res) > 0) {
        $dis = mysqli_fetch_array($res);

        $n = $dis['name']; // Correct column name
        $e = $dis['email'];              // Fetch email for sending

        // Update status
        $sqlquery = "UPDATE tbl_servicecenter SET status = 'accepted' WHERE servicecenter_id = '$sid'";
        $result = $obj->executequery($sqlquery);

        if ($result == 1) {
            $bodyContent = "Dear $n, Your request has been accepted. You can now choose a plan and log in to the Laptop Service Web Application.";
            $mailtoaddress = $e;

            require('phpmailer.php');

            echo "<script>
                    alert('Service center accepted successfully');
                    window.location='viewnewcenter.php';
                  </script>";
        } else {
            echo "<script>alert('Service center acceptance failed');</script>";
        }
    } else {
        echo "<script>alert('Invalid service center ID');</script>";
    }
}

?>
