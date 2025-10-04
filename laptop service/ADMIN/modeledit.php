<?php
include('header.php');
include_once("../dboperation.php");
$obj=new dboperation();
if(isset($_GET["model_id"]))
{
  $model_id=$_GET["model_id"];
  $sql="select* from tbl_model where model_id='$model_id'";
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


                  <form action="modeleditaction.php" method="post">
                    
                    <input type="text" class="form-control"  name="model_name"  value="<?php echo $display["model_name"]?>" />
                    <input type="text" class="form-control"  name="model_des"  value="<?php echo $display["model_description"]?>" />

                    <input type="hidden" class="form-control" name="modelid" value="<?php echo $display["model_id"]?>" />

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