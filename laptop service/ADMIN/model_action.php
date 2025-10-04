<?php
    include_once("../dboperation.php");
    $obj=new dboperation();
    if(isset($_POST['submit']))
    {
    $modelname=$_POST['modelname'];
    $company_id=$_POST['company_id'];
    $description=$_POST['description'];
    $img=$_FILES["img"]['name'];
    move_uploaded_file($_FILES['img']['tmp_name'],"../upload/".$img);
    $sqlquery="SELECT * FROM tbl_model where model_name='$modelname'";
    $result=$obj->executequery($sqlquery);
    $rows=mysqli_num_rows($result);
    if($rows==1)
    {
          echo "<script>alert('Already Exist!!');window.model='model.php'</script>";
    
    }
    else
    {
       $sqlquery1="INSERT INTO tbl_model (model_name,company_id,model_description,img) VALUES('$modelname','$company_id','$description','$img')";
        $result1=$obj->executequery($sqlquery1);
        if($result1==1)
        {
          echo "<script>alert('Registration Succesfully!!');window.location='modelview.php'</script>";
    
        }
        else
        {
        echo "<script>alert('Registration Failed!!');window.location='modelview.php'</script>";
}
}
    }
