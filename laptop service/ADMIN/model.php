<?php
include_once('header.php');

?>

<?php
include_once("../dboperation.php");
$obj=new dboperation();
$sql="select * from tbl_company";
$res = $obj->executequery($sql);

?>




<div class="container">
 <div class="page-inner">
<div class="main-panel">        
        <div class="content-wrapper">
          <div class="row">
            <div class="col-md-6 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Model Registration</h4>
                  <p class="card-description">
                    
                  </p>
                  <form  action="model_action.php" class="forms-sample" method="post" enctype="multipart/form-data">
                    <div class="form-group">


                    <label>select Company</label>

                    <select class="form-control" name="company_id"
                    id="selcompanyid" onchange="this.form.submit()">

                    <option>--------Select Company-----------</option>
                  <?php
while($display= mysqli_fetch_array($res))
{ ?>


<option value="<?php echo $display["company_id"]?>"> <?php echo $display["company_name"]?> </option> <?php
}
?>
</select>


                      <label for="exampleInputUsername1">model name</label>
                      <input type="text" class="form-control"  name="modelname" id="modelname" placeholder="model name">
                    </div>
                     <label for="exampleInputUsername1">description</label>
                      <input type="text" class="form-control"  name="description" id="description" placeholder="description">
                    </div>
                    <label for="exampleInputUsername1">Image</label>
                    <input type="file" class="form-control"  name="img" id="image" placeholder="insert company logo" />
                    </div>
                    
                   
                    <button type="submit"  name="submit" class="btn btn-primary mr-2">Submit</button>
                    <button class="btn btn-light">Cancel</button>



                  </form>
                </div>
              </div>
            </div>
            </div>
              
</div></div></div></div></div>


<?php
include_once('footer.php');
?>
               
        <!-- content-wrapper ends -->
       <!--