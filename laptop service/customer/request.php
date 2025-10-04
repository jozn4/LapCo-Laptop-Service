<?php
session_start();


include_once("../dboperation.php");
$obj = new dboperation();

$serviceid = $_GET['serviceid'];
$cid       = $_GET['centerid'];

$sid = isset($_SESSION["company_id"]) ? $_SESSION["company_id"] : null;
?>
<br><br><br><br>

<script src="../jquery-3.6.0.min.js"></script>
<script>
  $(document).ready(function () {
    $("#company_id").change(function () {
      var company_id = $(this).val();
      $.ajax({
        url: "getmodel.php",
        method: "POST",
        data: { company_id: company_id },
        success: function (response) {
          $("#model_id").html(response);
        },
        error: function () {
          $("#model_id").html("Error occurred while getting models!");
        }
      });
    });
  });
</script>
     <link rel="stylesheet" type="text/css" href="css/request.css">

<body>


  <div class="mb-3">
    <button type="button" class="btn-back" onclick="history.back();">← Back</button>
  </div>

  
<div class="container mt-5">
  
  <form action="requestaction.php" method="POST" enctype="multipart/form-data">
    <div class="request-card">
      <h2 class="head">Laptop Service Request</h2>

      <!-- Company dropdown -->
      <div class="form-group">
        
        <label>Select a Company</label>
        <select class="form-control" name="company_id" id="company_id">
          <option>--------Select Company-----------</option>
          <?php
          $sqlquery = "SELECT * FROM tb_company";
          $result = $obj->executequery($sqlquery);
          while ($display = mysqli_fetch_array($result)) { ?>
            <option value="<?php echo $display["company_id"]; ?>">
              <?php echo $display["company_name"]; ?>
            </option>
          <?php } ?>
        </select>
      </div>

      <!-- Model dropdown -->
      <div class="form-group">
        <label for="model_id">Select Model</label>
        <select class="form-control" name="model_id" id="model_id">
          <!-- Options will be loaded by AJAX -->
        </select>
      </div>

      <!-- Reason -->
      <div class="form-group">
        <label for="description">Issue / Description</label>
        <textarea class="form-control" name="description" id="description" placeholder="Describe your laptop issue..." rows="4"></textarea>
      </div>

      <!-- Hidden service and center IDs -->
      <input type="hidden" name="serviceid" value="<?php echo $serviceid; ?>">
      <input type="hidden" name="centerid"  value="<?php echo $cid; ?>">

      <!-- Submit -->
      <div class="form-group text-center">
        <input type="submit" name="submit" class="btn btn-submit" value="Submit Request">
      </div>
    </div>
  </form>
</div>

          </body>
