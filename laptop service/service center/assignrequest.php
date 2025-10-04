<?php
session_start();
include_once("../dboperation.php");
$obj = new dboperation();

// Ensure service center is logged in
if (!isset($_SESSION['centerid'])) {
    echo "<script>alert('Please login first!'); window.location='login.php';</script>";
    exit();
}

$centerid = $_SESSION['centerid'];

// When form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $request_id   = intval($_POST['request_id']);
    $technician_id = intval($_POST['technician_id']);
    $amount        = floatval($_POST['amount']);

    $sql = "UPDATE tbl_request 
            SET tid='$technician_id', status='assigned'
            WHERE request_id='$request_id' AND servicecenter_id='$centerid'";

    $result = $obj->executequery($sql);

    if ($result) {
        echo "<script>alert('Technician assigned successfully!'); window.location='acceptedrequests.php';</script>";
    } else {
        echo "<script>alert('Failed to assign technician!'); window.location='requestview.php';</script>";
    }
    exit();
}

// If request id is passed, show form
if (isset($_GET['id'])) {
    $request_id = intval($_GET['id']);

    // Fetch technicians of this service center
    $tech_sql = "SELECT tid, tname FROM tbl_technician WHERE servicecenter_id='$centerid'";
    $tech_result = $obj->executequery($tech_sql);
    ?>
    <!DOCTYPE html>
    <html>
    <head>
      <title>Assign Technician</title>
      <style>
        body {
          font-family: Arial, sans-serif;
          background: #f4f7f9;
          display: flex;
          justify-content: center;
          align-items: center;
          height: 100vh;
          margin: 0;
        }
        .form-box {
          width: 350px;
          background: #fff;
          padding: 20px;
          border-radius: 10px;
          box-shadow: 0px 2px 8px rgba(0,0,0,0.1);
        }
        h2 {
          text-align: center;
          color: navy;
          margin-bottom: 20px;
        }
        label {
          font-weight: bold;
          display: block;
          margin-bottom: 6px;
          color: #333;
        }
        select, input[type="text"] {
          width: 100%;
          padding: 10px;
          margin-bottom: 15px;
          border: 1px solid #ccc;
          border-radius: 6px;
          font-size: 14px;
        }
        button {
          width: 100%;
          padding: 10px;
          background: navy;
          color: white;
          border: none;
          border-radius: 6px;
          font-size: 16px;
          cursor: pointer;
        }
        button:hover {
          background: darkblue;
        }
      </style>
    </head>
    <body>
      <div class="form-box">
        <h2>Assign Technician</h2>
        <form method="POST" action="">
          <input type="hidden" name="request_id" value="<?php echo $request_id; ?>">

          <label for="technician_id">Select Technician</label>
          <select name="technician_id" required>
            <option value="">-- Select Technician --</option>
            <?php
            if (mysqli_num_rows($tech_result) > 0) {
                while ($tech = mysqli_fetch_assoc($tech_result)) {
                    echo "<option value='{$tech['tid']}'>{$tech['tname']}</option>";
                }
            } else {
                echo "<option value=''>No technicians available</option>";
            }
            ?>
          </select>

         
          <button type="submit">Assign</button>
        </form>
      </div>
    </body>
    </html>
    <?php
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
 