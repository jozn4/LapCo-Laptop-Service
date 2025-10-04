<?php
session_start();
include('header.php');
include_once("../dboperation.php");
$obj = new dboperation();

$sid = isset($_SESSION["centerid"]) ? $_SESSION["centerid"] : null;
?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css"
  integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">

<style>
  body {
    background-color: #e6ecf0;
    font-family: Arial, sans-serif;
  }

  .box8 {
    max-width: 500px;
    margin: auto;
    padding: 30px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.25);
    border-radius: 10px;
    background-color: #fdfdfd;
  }

  h2 {
    color: #001f4d; /* Navy blue */
    font-weight: bold;
    text-align: center;
    margin-bottom: 30px;
  }

  label {
    font-weight: 600;
    color: #001f4d; /* Navy blue */
    display: block;
    margin-bottom: 5px;
  }

  .form-control, .btn-primary {
    width: 100%;
    box-sizing: border-box;
  }

  .form-control {
    border-radius: 5px;
    border: 1px solid #001f4d;
    height: 45px;
    padding: 10px;
  }

  .btn-primary {
    background-color: #001f4d;
    border-color: #001f4d;
    font-weight: bold;
    height: 45px;
    font-size: 16px;
  }

  .btn-primary:hover {
    background-color: #003366;
    border-color: #003366;
  }

  .form-group {
    margin-bottom: 20px;
  }
</style>
<br><br><br>
<div class="container mt-5">
  <div class="box8">
    <h2>Technician Registration</h2>
    <form action="technicianaction.php" method="POST" enctype="multipart/form-data">

      <div class="form-group">
        <label for="tname">Name</label>
        <input type="text" class="form-control" name="tname" id="tname" placeholder="Enter your name" required>
      </div>

      <div class="form-group">
        <label for="tphone">Contact</label>
        <input type="text" class="form-control" name="tphone" id="tphone" placeholder="Enter your contact" required>
      </div>

      <div class="form-group">
        <label for="tusername">Username</label>
        <input type="text" class="form-control" name="tusername" id="tusername" placeholder="Enter username" required>
      </div>

      <div class="form-group">
        <label for="tpassword">Password</label>
        <input type="password" class="form-control" name="tpassword" id="tpassword" placeholder="Enter password" required>
      </div>

      <div class="form-group">
        <label for="timg">Profile Image</label>
        <input type="file" class="form-control" id="timg" name="timg">
      </div>

      <div class="form-group">
        <input type="submit" name="submit" class="btn btn-primary" value="Register">
      </div>

    </form>
  </div>
</div>
<br><br><br>
<?php include_once('footer.php'); ?>
