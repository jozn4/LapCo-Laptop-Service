<?php
session_start();
 include('header.php');
include_once("../dboperation.php");
$obj = new dboperation();

$sid = isset($_SESSION["centerid"]) ? $_SESSION["centerid"] : null;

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
    $("#district_id").change(function () {
      // alert("a")
      var district_id = $(this).val();

      // alert(district_id)


      $.ajax({
        url: "getlocation.php",
        method: "POST",
        data: { district_id: district_id },
        success: function (response) {
          $("#location_id").html(response);
        },
        error: function () {
          $("#location_id").html("Error occurred while getting location!");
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
  <form action="technicianaction.php" method="POST" enctype="multipart/form-data">
    <div class="row jumbotron box8">
      <div class="col-sm-12 mx-t3 mb-4">
        <h2 class="text-center text-info">TECHNICIAN REGISTRATION </h2>
      </div>
      <div class="col-sm-6 form-group">
        <label for="name-f"> Name</label>
        <input type="text" class="form-control" name="tname" id="name-f" placeholder="Enter your  name."
          required>
      </div>
      

 <div class="col-sm-6 form-group">
        <label for="name-f">Contact</label>
        <input type="text" class="form-control" name="tphone" id="name-f" placeholder="Enter your  Contact."
          required>
      </div>
      <div class="col-sm-6 form-group">
        <label for="name-f">UserName</label>
        <input type="text" class="form-control" name="tusername" id="name-f" placeholder="Enter your  username."
          required>
      </div>
     <!--- <div class="col-sm-6 form-group">
        <label for="name-l">District</label>
        <input type="number" class="form-control" name="contact_num" id="contact_num"
          placeholder="Enter your contact number." required>
      </div>--->

      <div class="col-sm-6 form-group">
        <label for="email">Password</label>
        <input type="password" class="form-control" name="tpassword"  placeholder="Enter your password." required>
      </div>
      <div class="col-sm-6 form-group">
        <label for="name-f">image</label>
      <input type="file" class="form-control" id="imgo" placeholder="insert company logo" name="timg" />
       </div>
      <div class="col-sm-6 form-group">
        <label>Select a District</label>

        <select class="form-control" name="tdistrict" id="district_id">

          <option>--------Select District-----------</option>
          <?php
          $sqlquery = "Select * from tbl_district";
          $result = $obj->executequery($sqlquery);
          while ($display = mysqli_fetch_array($result)) { ?>


            <option value="<?php echo $display["district_id"] ?>"> <?php echo $display["district_name"] ?> </option>
            <?php
          }
          ?>
        </select>
      </div>

      <div class="col-sm-6 form-group">
        <label for="name-f">Location</label>
<select class="form-control" name="tlocation" id="location_id">

         </select>          
      </div>
     
     
      <div class="col-sm-6 form-group">
       <br><input type="submit" name="submit" class="btn btn-primary mr-2" value="submit">

      </div>
      
     

    </div>
  </form>
</div>
  <?php
 include_once('footer.php');
 ?>