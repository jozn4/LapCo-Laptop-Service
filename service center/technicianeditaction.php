<?php
include_once("../dboperation.php");
$obj=new dboperation();
if (isset($_POST['submit']))
{
    $tid=$_POST['tid'];
    $name=$_POST['tname'];
    $phone=$_POST['tphone'];
   
    $username=$_POST['tusername'];

    $password=$_POST['tpassword'];
    $image = $_FILES["timg"]["name"];
move_uploaded_file($_FILES["timg"]["tmp_name"], "../upload/" . $image);
if (!empty($_FILES["timg"]["name"])) {
    $image = $_FILES["timg"]["name"];
    move_uploaded_file($_FILES["timg"]["tmp_name"], "../upload/" . $image);
    $sql1 = "UPDATE tbl_technician SET tname='$name', username='$username', password='$password', phone='$phone', img='$image' WHERE tid=$tid";
} else {
    $sql1 = "UPDATE tbl_technician SET tname='$name', username='$username', password='$password', phone='$phone' WHERE tid=$tid";
}
$result = $obj->executequery($sql1);

    if ($result == 1){
     echo "<script>alert('Saved Succesfully');window.location='technicianview.php' </script>";
    }
    else{
     echo "<script>alert('Registration failed');window.location='technicianview.php' </script>";
    }
}
?>