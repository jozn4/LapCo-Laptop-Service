<?php
 include('header.php');
 include("../dboperation.php");
$obj=new dboperation();
$s="select * from tb_company";
$res=$obj->executequery($s);
?>

                  <div class="row" style="margin-top:100px">
              <div class="col-md-6">
                <div class="card">
                  <div class="card-header">
                    <div class="card-title">COMPANY Table</div>
                  </div>
                  <div class="card-body">
                    <div class="card-sub">
                      This is the basic table view of the ready dashboard :
                    </div>
                    <table class="table mt-3">
                      <thead>
                        <tr>
                          <th scope="col">#</th>
                          <th scope="col">COMPANY</th>
                          <th scope="col">Actions</th>
                          
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        $i =1;
                        while($display = mysqli_fetch_array(result: $res))
                        {
                        ?>
                        <tr>
                          <td><?php echo $i++;?></td>
                          <td><?php echo $display['company_name']?></td>
                          <td><img src="../upload/<?php echo $display['logo'];?>"style="height:50px;width:100px" alt="image"></td>
                           <td> <a href="companyedit.php?company_id=<?php echo $display["company_id"];?>">edit</a></td>
                          <td> <a href="deletecompany.php?company_id=<?php echo $display["company_id"];?>">Delete</a></td>
                          
                            
                        
                        
                        </tr>
                        <?php
                        }
                        ?>
                      </tbody>
                    </table>
                  </div>
                </div>
                     <?php
 include_once('footer.php');
 ?>