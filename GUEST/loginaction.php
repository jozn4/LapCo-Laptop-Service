<?php
session_start();
include_once("../dboperation.php");
$obj = new dboperation();
$username = $_POST["username"];
$password = $_POST["password"];

$login_success = false; // Flag to track if any login is successful

// Admin login
$sqlquery = "select * from tb_admin where username='$username' and password='$password'";
$result= $obj->executequery($sqlquery);
if (mysqli_num_rows($result) == 1) {
   $row = mysqli_fetch_array($result);
   $_SESSION["username"] = $username;
   $_SESSION["login"] = $row["login"];
   header("location:..\Admin\index.php");
   exit();
}

// Service center login
$sqlquery = "select * from tbl_servicecenter where username='$username' and password='$password'";
$result= $obj->executequery($sqlquery);
if (mysqli_num_rows($result) == 1) {
   $row = mysqli_fetch_array($result);

   if ($row['status'] == 'accepted') {
       $_SESSION["username"] = $username;
       $_SESSION["centerid"] = $row["servicecenter_id"];
       header("Location: ../service center/index.php");
       exit();
   } elseif ($row['status'] == 'pending') {
       echo "<script>alert('Your account is pending. Please wait for admin approval.'); window.location='login.php';</script>";
       exit();
   } else {
       echo "<script>alert('Your account cannot login.'); window.location='login.php';</script>";
       exit();
   }
}

// Customer login
$sqlquery = "select * from tbl_customer where username='$username' and password='$password'";
$result= $obj->executequery($sqlquery);
if (mysqli_num_rows($result) == 1) {
   $row = mysqli_fetch_array($result);
   $_SESSION["username"] = $username;
   $_SESSION["customerid"] = $row["cus_id"];
   header("location:..\customer\index.php");
   exit();
}

// Technician login
$sqlquery = "select * from tbl_technician where username='$username' and password='$password'";
$result= $obj->executequery($sqlquery);
if (mysqli_num_rows($result) == 1) {
   $row = mysqli_fetch_array($result);
   $_SESSION["username"] = $username;
   $_SESSION["tid"] = $row["tid"];
   header("location:..\Technician\index.php");
   exit();
}

// If none of the above logins succeed
echo "<script>alert('Invalid Username/Password!!'); window.location='login.php'</script>";
?>
