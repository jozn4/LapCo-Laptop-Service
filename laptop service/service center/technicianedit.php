<?php
include('header.php');
include_once("../dboperation.php");
$obj = new dboperation();

if (isset($_GET["tid"])) {
  $tid = $_GET["tid"];
  $sql = "SELECT * FROM tbl_technician WHERE tid='$tid'";
  $res = $obj->executequery($sql);
  $display = mysqli_fetch_array($res);
}
?>

<div class="container-fluid mt-5">
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
          <h4 class="mb-0">Edit Technician</h4>
        </div>
        <div class="card-body">
          <form action="technicianeditaction.php" method="post" enctype="multipart/form-data">

            <div class="form-group row">
              <label class="col-sm-3 col-form-label">Name</label>
              <div class="col-sm-9">
                <input type="text" class="form-control" name="tname" value="<?php echo $display["tname"] ?>" required />
              </div>
            </div>

            <div class="form-group row">
              <label class="col-sm-3 col-form-label">Username</label>
              <div class="col-sm-9">
                <input type="text" class="form-control" name="tusername" value="<?php echo $display["username"] ?>" required />
              </div>
            </div>

            <div class="form-group row">
              <label class="col-sm-3 col-form-label">Password</label>
              <div class="col-sm-9">
                <input type="password" class="form-control" name="tpassword" value="<?php echo $display["password"] ?>" required />
              </div>
            </div>

            <div class="form-group row">
              <label class="col-sm-3 col-form-label">Phone</label>
              <div class="col-sm-9">
                <input type="text" class="form-control" name="tphone" value="<?php echo $display["phone"] ?>" required />
              </div>
            </div>

            <div class="form-group row">
              <label class="col-sm-3 col-form-label">Image</label>
              <div class="col-sm-9">
                <input type="file" class="form-control mb-2" name="timg" />
                <img src="../upload/<?php echo $display['img']; ?>" class="img-thumbnail" style="max-height: 150px;" alt="Technician Image">
              </div>
            </div>

            <input type="hidden" name="tid" value="<?php echo $display["tid"] ?>" />

            <div class="form-group row">
              <div class="col-sm-9 offset-sm-3">
                <button type="submit" name="submit" class="btn btn-success">Save Changes</button>
                <a href="technicianview.php" class="btn btn-secondary">Cancel</a>
              </div>
            </div>

          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include_once('footer.php'); ?>
