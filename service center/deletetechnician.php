<?php
include("../dboperation.php");
$obj=new dboperation();

  $id=$_GET["tid"];
  if (isset($_GET["tid"])) {
    $id = intval($_GET["tid"]); // Sanitize input

    $sql = "SELECT * FROM tbl_technician WHERE tid=$id";
    $res = $obj->executequery($sql);
    $display = mysqli_fetch_array($res);

    if (!empty($display["img"])) {
        $file = "../upload/" . $display["img"];
        if (file_exists($file)) {
            unlink($file);
        }
    }
  }

  $sql="delete from tbl_technician where tid=$id";
  $res=$obj->executequery($sql);
 
  
  echo "<script>alert('Deleted Successfully!!');window.location='technicianview.php'</script>";

?>