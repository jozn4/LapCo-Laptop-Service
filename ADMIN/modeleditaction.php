<?php
include_once("../dboperation.php");
$obj=new dboperation();


if (isset($_POST['submit']))
{
    
    $model_id=$_POST['modelid'];
    $modelname=$_POST['model_name'];
    $md=$_POST['model_des'];


    $sql="UPDATE tbl_model set model_name='$modelname',model_description='$md' where model_id='$model_id'";
    $result=$obj->executequery($sql);
    
    if ($result == 1){
     echo "<script>alert('Saved Succesfully');window.location='modelview.php' </script>";
    }
    else{
     echo "<script>alert('Registration failed');window.location='modelview.php' </script>";
    }
}
?>