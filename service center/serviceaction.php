<?php
    include_once("../dboperation.php");
    $obj=new dboperation();
    session_start();
    if(isset($_POST['submit']))
    {
$centerid=$_SESSION['centerid'];
    $cid=$_POST['company'];
    $mid=$_POST['model'];
    $desc=$_POST['desc'];
$name=$_POST['name'];
    $sqlquery="SELECT * FROM tbl_service where description='$desc'";
    $result=$obj-> executequery($sqlquery);
    $rows=mysqli_num_rows($result);
    if($rows==1)
    {
          echo "<script>alert('Already Exist!!');window.location='services.php'</script>";
    
    }
    else
    {
       $sqlquery1="INSERT INTO tbl_service(company_id,model_id,description,servicecenter_id,servicename) VALUES('$cid','$mid','$desc','$centerid','$name')";
        $result1=$obj->executequery($sqlquery1);
        if($result1==1)
        {
          echo "<script>alert('Registration Succesfully!!');window.location='services.php'</script>";
    
        }
        else
        {
       echo "<script>alert('Registration Failed!!');window.location='services.php'</script>";
}
}
}
?>