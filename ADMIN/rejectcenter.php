<?php
include_once("../dboperation.php");
$obj= new dboperation();
if(isset($_GET['sid']))
    {
        $sid=$_GET['sid'];
        $sqlquery = "UPDATE tbl_servicecenter SET status = 'Rejected' WHERE servicecenter_id = '$sid'";
        $result = $obj->executequery($sqlquery);
        if($result==1)
        {
           echo "<script> alert('Service center rejected Succesfully');window.location='viewnewcenter.php'</script>";
        }
        else
        {
           echo "<script> alert('Service center rejected Failed')</script>";
}
}
?>