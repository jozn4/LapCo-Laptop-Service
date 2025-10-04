<?php
    include_once("../dboperation.php");
    $obj=new dboperation();
    if(isset($_POST['submit']))
    {
    session_start();
    $name=$_POST['tname'];
    

    $phone=$_POST['tphone'];
    $image=$_FILES["timg"]['name'];
    move_uploaded_file($_FILES['timg']['tmp_name'],"../upload/".$image);
    $district=$_POST['tdistrict'];
    $location = $_POST['tlocation'];

   $username=$_POST['tusername'];

    $password=$_POST['tpassword'];
$sid=$_SESSION['centerid'];
    


    
    $sqlquery="SELECT * FROM tbl_technician where username='$username'";
    $result=$obj-> executequery($sqlquery);
    $rows=mysqli_num_rows($result);
    if($rows==1)
    {
          echo "<script>alert('Already Exist!!');window.location='index.php'</script>";
    
    }
    else
    {
      $sqlquery1 = "INSERT INTO tbl_technician(tname, phone, district_id, location_id, username, password,servicecenter_id,img) 
              VALUES('$name', '$phone', '$district', '$location', '$username', '$password','$sid','$image')";

        $result1=$obj->executequery($sqlquery1);
        if($result1==1)
        {
          echo "<script>alert('Registration Succesfully!!');window.location='index.php'</script>";
    
        }
        else
        {
        echo "<script>alert('Registration Failed!!');window.location='company.php'</script>";
}
}
}
?>