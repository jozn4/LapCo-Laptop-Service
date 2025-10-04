<?php
include("../dboperation.php");
$obj=new dboperation();

  $company_id=$_GET["company_id"];
  if (isset($_GET["company_id"])) {
    $company_id = intval($_GET["company_id"]); // Sanitize input

    $sql = "SELECT * FROM tb_company WHERE company_id=$company_id";
    $res = $obj->executequery($sql);
    $display = mysqli_fetch_array($res);

    if (!empty($display["logo"])) {
        $file = "../upload/" . $display["logo"];
        if (file_exists($file)) {
            unlink($file);
        }
    }
  }

  $sql="delete from tb_company where company_id=$company_id";
  $res=$obj->executequery($sql);
 
  
  echo "<script>alert('Deleted Successfully!!');window.location='companyview.php'</script>";

?>