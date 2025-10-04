<?php
	if(isset($_POST["company_id"])) 
	{
		$company_id = $_POST["company_id"];

		// You can replace this code with a database query to retrieve the states for the selected country
		include_once("../dboperation.php");
        $sql="select * from tbl_model where company_id=$company_id";
        $obj=new dboperation();
        $result=$obj->executequery($sql);
        $s=1;
?>

<?php
while($row=mysqli_fetch_array($result))
{
?>

<tr>
        <td><?php echo $s++; ?></td>
        <td><?php echo $row["model_name"]; ?></td>
               <td><?php echo $row["model_description"]; ?></td>
         <td> <a href="modeledit.php?model_id=<?php echo $row["model_id"];?>">edit</a></td>
                           <td> <a href="deletemodel.php?model_id=<?php echo $row["model_id"];?>">Delete</a></td>
              
      </tr>
      
      
      
      <?php
}
	}
?>

		
	

