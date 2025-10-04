<?php
include_once("../dboperation.php");
$obj=new dboperation();
if (isset($_POST['submit']))
{
    $id=$_POST['company_id'];
    $Category_name=$_POST['company_name'];
    $Categoryimg=$_FILES["logo"]["name"];
    move_uploaded_file( $_FILES["logo"]["tmp_name"], "../Uploads/".$Categoryimg);
    if($Categoryimg=='')
    {
    $sql1="UPDATE tb_company set company_name='$Category_name' where company_id=$id";
    $result=$obj->executequery($sql1);
    }
    else{
        $sql="UPDATE tb_company set company_name='$Category_name',logo='$Categoryimg' where Category_id=$id";
    $result=$obj->executequery($sql);
    }
    if ($result == 1){
     echo "<script>alert('Saved Succesfully');window.location='companyview.php' </script>";
    }
    else{
     echo "<script>alert('Registration failed');window.location='companyview.php' </script>";
    }
}
?>