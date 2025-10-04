<?php
    include_once("header.php");

    include_once("../dboperation.php");
    $obj=new dboperation();
    ?>

<script src="../jquery-3.6.0.min.js"></script>
<script>
  $(document).ready(function () {
    $("#companyid").change(function () {
      var company_id = $(this).val();

      $.ajax({
        url: "getmodel.php",
        method: "POST",
        data: { companyid: company_id },
        success: function (response) {
          $("#model_id").html(response);
        },
        error: function () {
          $("#model_id").html("<option>Error loading models!</option>");
        }
      });
    });
  });
</script><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">


<form action="serviceaction.php" method="post" enctype="multipart/form-data">
  <section class="vh-100">
    <div class="container py-5 h-100">
      <div class="row d-flex align-items-center justify-content-center h-100">
        <div class="col-md-7 col-lg-5 col-xl-5 offset-xl-1">

          <h2 class="text-center">ADD SERVICES</h2>
          <br><br>
 <div class="form-group mb-4">
           
           <input type="text" name="name"  class="form-control" placeholder="Service name">
          </div>
          <!-- Company Dropdown -->
          <div class="form-group mb-4">
            <select class="form-control" name="company" id="companyid">
              <option value="">--- Select Company ---</option>
              <?php
              $sqlquery = "SELECT * FROM tb_company";
              $result = $obj->executequery($sqlquery);
              while ($display = mysqli_fetch_array($result)) { ?>
                <option value="<?php echo $display['company_id']; ?>">
                  <?php echo $display['company_name']; ?>
                </option>
              <?php } ?>
            </select>
          </div>

          <!-- Model Dropdown -->
          <div class="form-group mb-4">
            <select class="form-control" name="model" id="model_id">
              <option value="">--- Select Model ---</option>
            </select>
          </div>
          <br>
         <div class="form-group mb-4">
           
           <textarea name="desc"  class="form-control" placeholder="Description"></textarea>
          </div>


          <!-- Submit Button -->
          <button type="submit" class="btn btn-primary btn-lg btn-block" style="width:400px;" name="submit">SUBMIT</button>

        </div>
      </div>
    </div>
  </section>
</form>
