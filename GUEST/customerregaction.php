<?php
    include_once("../dboperation.php");
    $obj=new dboperation();
    if(isset($_POST['submit']))
    {
    
    $name=$_POST['c_name'];
        $email=$_POST['c_email'];

    $phone=$_POST['c_num'];
    
   $username=$_POST['c_username'];
   $address=$_POST['c_adderss'];

    $password=$_POST['c_password'];

    
    $date=date('y-m-d');


    
    $sqlquery="SELECT * FROM tbl_customer where username='$username'";
    $result=$obj-> executequery($sqlquery);
    $rows=mysqli_num_rows($result);
    if($rows==1)
    {
          echo "<script>alert('Already Exist!!');window.location='index.php'</script>";
    
    }
    else
    {
       $sqlquery1="INSERT INTO tbl_customer(cus_name,email,cus_phone,cus_address,username,password,reg_date) VALUES('$name','$email','$phone','$address','$username','$password','$date')";
        $result1=$obj->executequery($sqlquery1);
        if($result1==1)
        {
          echo "<script>alert('Registration Succesfully!!');window.location='index.php'</script>";
    
        }
        else
        {
        echo "<script>alert('Registration Failed!!');window.location='customerreg.php'</script>";
}
}
}
?>