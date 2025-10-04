<?php
    include_once("../dboperation.php");
    $obj=new dboperation();
    if(isset($_POST['submit']))
    {
    
    $name=$_POST['centername'];
        $email=$_POST['email'];

    $phone=$_POST['phone'];
    $district=$_POST['district'];
    $location=$_POST['location'];
   $username=$_POST['username'];

    $password=$_POST['password'];

    $image=$_FILES["image"]['name'];
    $image2=$_FILES["proof"]['name'];
    $status="pending";
    $date=date('y-m-d');


    move_uploaded_file($_FILES['image']['tmp_name'],"../upload/".$image);
    move_uploaded_file($_FILES['proof']['tmp_name'],"../upload/".$image);
    $sqlquery="SELECT * FROM tbl_servicecenter where username='$username'";
    $result=$obj-> executequery($sqlquery);
    $rows=mysqli_num_rows($result);
    if($rows==1)
    {
          echo "<script>alert('Already Exist!!');window.location='index.php'</script>";
    
    }
    else
    {
       $sqlquery1="INSERT INTO tbl_servicecenter(name,image,email,phone,id_proof,district_id,location_id,username,password,status,reg_date) VALUES('$name','$image','$email','$phone','$image2','$district','$location','$username','$password','$status','$date')";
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