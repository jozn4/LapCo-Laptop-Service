<?php
session_start();
 include('header.php');
include_once("../dboperation.php");
$obj = new dboperation();

$sid = isset($_SESSION["company_id"]) ? $_SESSION["company_id"] : null;

?>
<br>
<br>
<br>
<br>
<br>
<script src="../jquery-3.6.0.min.js"></script>
<script>
  $(document).ready(function () {
    //alert("a")
    $("#company_id").change(function () {
      // alert("a")
      var company_id = $(this).val();

      // alert(district_id)


      $.ajax({
        url: "getmodel.php",
        method: "POST",
        data: { company_id: company_id },
        success: function (response) {
          $("#model_id").html(response);
        },
        error: function () {
          $("#model_id").html("Error occurred while getting location!");
        }
      });
    });
  });
</script>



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
  <form action="serviceaction.php" method="POST" enctype="multipart/form-data">
    <div class="row jumbotron box8">
      <div class="col-sm-12 mx-t3 mb-4">
        <h2 class="text-center text-info">SERVICE REGISTRATION </h2>
      </div>
     <label for="exampleInputUsername1">Service name</label>
    <input type="text" class="form-control"  name="servicename" placeholder="service name">
     

      <div class="col-sm-6 form-group">
        <label>Select a company</label>

        <select class="form-control" name="company_id" id="company_id">

          <option>--------Select company-----------</option>
          <?php
          $sqlquery = "Select * from tb_company";
          $result = $obj->executequery($sqlquery);
          while ($display = mysqli_fetch_array($result)) { ?>


            <option value="<?php echo $display["company_id"] ?>"> <?php echo $display["company_name"] ?> </option>
            <?php
          }
          ?>
        </select>
      </div>

      <div class="col-sm-6 form-group">
        <label for="name-f">model</label>
<select class="form-control" name="model_id" id="model_id">

         </select>          
      </div>
     <label for="exampleInputUsername1">description</label>
                      <input type="text" class="form-control"  name="description" id="description" placeholder="description">
     
      <div class="col-sm-6 form-group">
       <br><input type="submit" name="submit" class="btn btn-primary mr-2" value="submit">

      </div>
      
     

    </div>
  </form>
</div>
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