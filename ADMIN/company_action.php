<?php
    include_once("../dboperation.php");
    $obj=new dboperation();
    if(isset($_POST['submit']))
    {
    $companyname=$_POST['company_name'];
    $image=$_FILES["logo"]['name'];
    move_uploaded_file($_FILES['logo']['tmp_name'],"../upload/".$image);
    $sqlquery="SELECT * FROM tb_company where company_name='$companyname'";
    $result=$obj-> executequery($sqlquery);
    $rows=mysqli_num_rows($result);
    if($rows==1)
    {
          echo "<script>alert('Already Exist!!');window.location='company.php'</script>";
    
    }
    else
    {
       $sqlquery1="INSERT INTO tb_company(company_name,logo) VALUES('$companyname','$image')";
        $result1=$obj->executequery($sqlquery1);
        if($result1==1)
        {
          echo "<script>alert('Registration Succesfully!!');window.location='companyview.php'</script>";
    
        }
        else
        {
        echo "<script>alert('Registration Failed!!');window.location='company.php'</script>";
}
}
}
?>