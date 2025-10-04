<?php
include("../dboperation.php");
$obj = new dboperation();

// Check if a district is selected
$district_id = isset($_POST['district']) ? $_POST['district'] : '';

// Query service centers based on selected district
if ($district_id != '') {
    $s = "SELECT * FROM tbl_servicecenter s
          INNER JOIN tbl_district d ON d.district_id = s.district_id
          INNER JOIN tbl_location l ON l.location_id = s.location_id
          WHERE s.district_id = '$district_id'";
} else {
    $s = "SELECT * FROM tbl_servicecenter s
          INNER JOIN tbl_district d ON d.district_id = s.district_id
          INNER JOIN tbl_location l ON l.location_id = s.location_id";
}

$res = $obj->executequery($s);
?>
<link rel="stylesheet" type="text/css" href="css/center.css">
<link rel="stylesheet" type="text/css" href="css/dropdown.css">

<?php include('header.php'); ?>

<div class="container mt-4">
  <div class="row justify-content-center">
    <div class="col-md-4 mb-3">
      <form method="POST" action="">
        <label for="district_id" class="d-block text-center mb-2"></label>
        <select class="form-control small-dropdown" name="district" id="district_id" onchange="this.form.submit()">
          <option value="">-- Select District --</option>
          <?php
          $sqlquery = "SELECT * FROM tbl_district ORDER BY district_name ASC";
          $result = $obj->executequery($sqlquery);
          while ($display = mysqli_fetch_array($result)) { 
              $selected = ($district_id == $display["district_id"]) ? "selected" : "";
          ?>
              <option value="<?php echo $display["district_id"]; ?>" <?php echo $selected; ?>>
                  <?php echo $display["district_name"]; ?>
              </option>
          <?php } ?>
        </select>
      </form>
    </div>
  </div>
</div>

<!-- Service Centers -->
<div class="row" style="margin-top:30px;"> <!-- reduced margin-top -->
  <div class="col-md-12">
    <div class="card" style="border:none; box-shadow:none;">
      <div class="card-header" style="background:none; text-align:center; border:none; padding:15px 0;">
        <h3 class="card-title" style="margin:0; font-weight:700; letter-spacing:0.5px; color:#1f3c88;">
          Service Centers
        </h3>
      </div>
      <div class="card-body" style="background:#f4f6f9; border-radius:12px;">
        <div class="card-container">
          <?php while ($display = mysqli_fetch_array($res)) { ?>
              <div class="service-card">
                <img src="../upload/<?php echo $display['image']; ?>" alt="Service Image">
                <div class="service-card-body">
                  <div class="service-card-title"><?php echo $display['name']; ?></div>
                  <div class="service-card-text"><i class="fas fa-map-marker-alt"></i> <?php echo $display['district_name']; ?></div>
                  <div class="service-card-text"><?php echo $display['location_name']; ?></div>
                  <a href="serviceview1.php?sid=<?php echo $display['servicecenter_id'];?>" class="view-more-btn">View Services</a>
                </div>
              </div>
          <?php } ?>
        </div>
      </div>
    </div>
  </div>
</div>

<br><br><br><br>
<?php include_once('footer.php'); ?>
