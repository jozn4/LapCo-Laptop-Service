<?php

include_once("../dboperation.php");
$obj = new dboperation();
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
        url: "getcustomerlocation.php",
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
  <form action="customerregaction.php" method="POST">
    <div class="row jumbotron box8">
      <div class="col-sm-12 mx-t3 mb-4">
        <h2 class="text-center text-info">CUSTOMER REGISTRATION </h2>
      </div>
      <div class="col-sm-6 form-group">
        <label for="name-f">CUSTOMER NAME</label>
        <input type="text" class="form-control" name="c_name" id="name-f" placeholder="Enter your  name."
          required>
      </div>
      <div class="col-sm-6 form-group">
        <label for="name-l">CONTACT NUMBER</label>
        <input type="text" class="form-control" name="c_num" 
          placeholder="Enter your contact number." required>
      </div>
     <div class="col-sm-6 form-group">
        <label for="name-f">ADDRESS</label>
        <textarea class="form-control" name="c_adderss"  placeholder="Enter your address."
          required></textarea>
      </div>
      <div class="col-sm-6 form-group">
        <label for="name-l">USERNAME</label>
        <input type="text" class="form-control" name="c_username" id="c_name"
          placeholder="Enter your username." required>
      </div>
      <div class="col-sm-6 form-group">
        <label for="name-f">EMAIL</label>
        <input type="text" class="form-control" name="c_email" id="name-f" placeholder="Enter your email."
          required>
      </div>
      <div class="col-sm-6 form-group">
        <label for="name-l">PASSWORD</label>
        <input type="passwoird" class="form-control" name="c_password" id="c_password"
          placeholder="Enter your  password." required>
      </div>
     

      
      <!-- <label for="pass2">CONFIRM PASSWORD</label>
        <input type="Password" name="hpassword" class="form-control" id="pass2" placeholder="Re-enter your password." required>
      </div> -->
      <!-- <div class="col-sm-12">
        <input type="checkbox" class="form-check d-inline" id="chb" required><label for="chb" class="form-check-label">&nbsp;I accept all terms and conditions.
        </label>
      </div> -->

      <div class="col-sm-6 form-group">
        <input type="submit" name="submit" class="btn btn-primary mr-2" value="submit">

      </div>

    </div>
  </form>
</div>
<?php
include_once('footer.php');
?>