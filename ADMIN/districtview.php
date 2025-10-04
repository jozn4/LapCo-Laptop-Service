<?php
 include('header.php');
 include("../dboperation.php");
$obj=new dboperation();
$s="select * from tbl_district";
$res=$obj->executequery($s);
?>

                  <div class="row" style="margin-top:100px">
              <div class="col-md-6">
                <div class="card">
                  <div class="card-header">
                    <div class="card-title">Basic Table</div>
                  </div>
                  <div class="card-body">
                    <div class="card-sub">
                      This is the basic table view of the ready dashboard :
                    </div>
                    <table class="table mt-3">
                      <thead>
                        <tr>
                          <th scope="col">#</th>
                          <th scope="col">District</th>
                          
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        $i =1;
                        while($display = mysqli_fetch_array($res))
                        {
                        ?>
                        <tr>
                          <td><?php echo $i++;?></td>
                          <td><?php echo $display['district_name']?></td>
                          <td> <a href="deletedistrict.php?district_id=<?php echo $display["district_id"];?>">Delete</a></td>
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
   
                 