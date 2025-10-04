<?php
include_once("../dboperation.php");
$obj = new dboperation();
$rid=$_GET['requestid'];
?>
<br>
<br>
<br>
<br>
<br>
<style>
  label {
    font-weight: 600;
    color: #666;
  }

  body {
    background: #f1f1f1;
  }

  .box8 {
    box-shadow: 0px 0px 5px 1px #999;
  }
  .mx-t3 {
    margin-top: -3rem;
  }
</style>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css"
  integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
<div class="container mt-3">
  <form action="amountaction.php" method="POST">
    <div class="row jumbotron box8">
      <div class="col-sm-12 mx-t3 mb-4">
        <h2 class="text-center text-info">Details </h2>
      </div>
      <div class="col-sm-6 form-group">
        <label for="name-f">Amount:</label>
        <input type="text" class="form-control" name="amount" id="name-f" placeholder="Enter Amount."
          required>
      </div> 
    <div class="col-sm-6 form-group">
        <label for="name-f"> Date:</label>
        <input type="date" class="form-control" name="date" placeholder="Enter Return Date ."
          required>
      </div>
      <div class="col-sm-6 form-group">
        <input type="submit" name="submit" class="btn btn-primary mr-2" value="submit">
      </div>
        <input type="hidden"  name="requestid" value="<?php echo $rid ?>">
      </div>

    </div>
  </form>
</div>
<?php
include_once('footer.php');
?>