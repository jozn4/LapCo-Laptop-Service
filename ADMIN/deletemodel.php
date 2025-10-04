<?php
include("../dboperation.php");
$obj=new dboperation();

  $model_id=$_GET["model_id"];
  if (isset($_GET["model_id"])) {
    $model_id = intval($_GET["model_id"]); // Sanitize input

    $sql = "SELECT * FROM tbl_model WHERE model_id=$model_id";
    $res = $obj->executequery($sql);
    $display = mysqli_fetch_array($res);

  }

  $sql="delete from tbl_model where model_id=$model_id";
  $res=$obj->executequery($sql);
 
  
  echo "<script>alert('Deleted Successfully!!');window.location='modelview.php'</script>";

?>