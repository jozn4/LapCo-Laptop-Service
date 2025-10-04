<?php
session_start();
include('header.php');
include_once("../dboperation.php");
$obj = new dboperation();

// Check if reqid is passed
if (!isset($_GET['reqid'])) {
    echo "<script>alert('Invalid Request'); window.location='myrequest.php';</script>";
    exit();
}

$reqid = $_GET['reqid'];
$cusid = $_SESSION['customerid'];

// Fetch request and technician details
$sql = "SELECT t.tname, t.phone, t.img
        FROM tbl_request r
        JOIN tbl_technician t ON r.tid = t.tid
        WHERE r.request_id = '$reqid' AND r.cus_id = '$cusid'";

$result = $obj->executequery($sql);

if (mysqli_num_rows($result) == 0) {
    echo "<script>alert('Technician not assigned yet!'); window.location='myrequest.php';</script>";
    exit();
}

$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Technician Details</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f9fa;
            padding: 20px;
        }
        h2 {
            text-align: center;
            color: navy;
            margin-bottom: 20px;
        }
        .card {
            max-width: 400px;
            margin: auto;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0px 2px 6px rgba(0,0,0,0.1);
            padding: 20px;
            text-align: center;
        }
        .card img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            margin: 0 auto 15px; /* Center the image */
            display: block;      /* Ensure margin auto works */
        }
        .info {
            margin: 10px 0;
            font-size: 16px;
        }
        .label {
            font-weight: bold;
            color: navy;
        }
        .btn {
            margin-top: 15px;
            padding: 8px 15px;
            border: none;
            background: navy;
            color: #fff;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .btn:hover {
            background: darkblue;
        }
    </style>
</head>

<body>
<br><br><br><br>
<h2>Assigned Technician</h2>

<div class="card">
    <img src="../upload/<?php echo $row['img']; ?>" alt="Technician">
    <div class="info"><span class="label">Name:</span> <?php echo $row['tname']; ?></div>
    <div class="info"><span class="label">Phone:</span> <?php echo $row['phone']; ?></div>
    <a href="myrequest.php" class="btn">Back to Requests</a>
</div>

</body>
</html>
<br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>
<?php
include_once('footer.php');
?>
