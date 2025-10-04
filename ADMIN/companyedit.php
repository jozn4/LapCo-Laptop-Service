<?php
include('header.php');
include_once("../dboperation.php");
$obj=new dboperation();
if(isset($_GET["company_id"]))
{
  $cid=$_GET["company_id"];
  $sql="select* from tb_company where company_id='$cid'";
   $res=$obj->executequery($sql);
   $display=mysqli_fetch_array($res);
}
?>
?>
<div class="container">
  <div class="page-inner">
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header">
            <div class="card-title">Form Elements</div>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-md-6 col-lg-4">
                <div class="form-group">


                  <form action="companyeditaction.php" method="post">
                    
                    <input type="text" class="form-control"  name="company_name"  value="<?php echo $display["company_name"]?>" />
                    <input type="file" class="form-control" name="logo" />
                    <img src="../upload/<?php echo $display['logo'];?>"style="height:50px;width:100px" alt="image">
                    <input type="hidden" class="form-control" name="company_id" value="<?php echo $display["company_id"]?>" />

                </div>
              </div>
            </div>
          </div>
          <div class="card-action">
            <button type="submit" name="submit" class="btn btn-success">Submit</button>
            <button class="btn btn-danger">Cancel</button>

            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php
include_once('footer.php');
?>