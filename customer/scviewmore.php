<?php
include('header.php');
include("../dboperation.php");
$obj = new dboperation();
$sid=$_GET['sid'];
$s = "SELECT * from tbl_servicecenter s inner join tbl_district d on d.district_id=s.district_id inner join tbl_location l on l.location_id=s.location_id  where s.servicecenter_id='$sid'";
$res = $obj->executequery($s);
?>

<div class="row" style="margin-top:100px">
  <div class="col-md-12">
    <div class="container-fluid">
      <div class="card">
        <div class="card-header">
          <div class="card-title">Service Center</div>
        </div>
        <div class="card-body">

          <style>
            .card-container {
              display: flex;
              flex-wrap: wrap;
              gap: 20px;
              justify-content: center;
            }

            .service-card {
              background: #fff;
              border: 1px solid #e0e0e0;
              border-radius: 10px;
              box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
              width: 280px;
              transition: transform 0.3s ease;
            }

            .service-card:hover {
              transform: translateY(-5px);
              box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
            }

            .service-card img {
              width: 100%;
              height: 160px;
              object-fit: cover;
              border-top-left-radius: 10px;
              border-top-right-radius: 10px;
            }

            .service-card-body {
              padding: 15px;
              text-align: center;
            }

            .service-card-title {
              font-size: 18px;
              font-weight: bold;
              margin-bottom: 8px;
            }

            .service-card-text {
              color: #555;
              font-size: 14px;
            }
            .view-more-btn {
  display: inline-block;
  margin-top: 10px;
  padding: 8px 16px;
  background-color: #2a9df4;
  color: #fff;
  border: none;
  border-radius: 5px;
  text-decoration: none;
  font-weight: 600;
  font-size: 14px;
  transition: background-color 0.3s ease, transform 0.2s ease;
}

.view-more-btn:hover {
  background-color: #0c7cd5;
  transform: scale(1.03);
  text-decoration: none;
  color: #fff;
}

          </style>

          <div class="card-container" >
            <?php
            while ($display = mysqli_fetch_array($res)) {
            ?>
              <div class="service-card" style="width:1000px; height:400px;">
                <img src="../upload/<?php echo $display['image']; ?>" alt="Service Image">
                <div class="service-card-body">
                  <div class="service-card-title"><?php echo $display['name']; ?></div>
                  <div class="service-card-text"> <?php echo $display['district_name']; ?></div>
                   <div class="service-card-text"> <?php echo $display['location_name']; ?></div>

                </div>

              </div>
            <?php
            }
            ?>
          </div>
          

        </div>
      </div>
    </div>
  </div>
</div>
<div>



</div>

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
