<?php
include('header.php');

include("../dboperation.php");
$obj = new dboperation();
$sid=$_GET['sid'];


$s = "SELECT * 
      FROM tbl_service s
      INNER JOIN tb_company c ON c.company_id = s.company_id
      INNER JOIN tbl_model m ON m.model_id = s.model_id
      INNER JOIN tbl_servicecenter sc ON sc.servicecenter_id = s.servicecenter_id
      WHERE s.servicecenter_id = '$sid'";

$res = $obj->executequery($s);

if (!$res) {
    die("Query failed: " . mysqli_error($obj->con));
}
?>
&nbsp;&nbsp;&nbsp;
<br><br><br>
     <link rel="stylesheet" type="text/css" href="css/service.css">



<h2> Our Services </h2>
<div class="card">
  <div class="card-body">
    <div class="row">
      <?php
      while ($display = mysqli_fetch_assoc($res)) {
      ?>
        <div class="col-md-4 mb-4">
          <div class="service-card h-100">
            <div class="card-body">
              <h5 class="card-title"><?php echo $display["servicename"];?></h5>
            <div class="info-block">
  <p><strong>🏢 Company:</strong> <span class="highlight"><?php echo $display["company_name"];?></span></p>
  <p><strong>📱 Model:</strong> <span class="highlight"><?php echo $display["model_name"];?></span></p>
  <p> <?php echo $display["description"];?></p>
</div>

            </div>
            <div class="card-footer text-end">
              <a href="request.php?serviceid=<?php echo $display["service_id"];?>&centerid=<?php echo $display["servicecenter_id"];?>" class="btn-book">Book Now</a>
            </div>
          </div>
        </div>
      <?php } ?>
    </div>
  </div>
</div>

<?php include_once('footer.php')?>
