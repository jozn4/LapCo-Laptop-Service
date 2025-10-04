<?php
include('header.php');
?>

<br><br><br>
<?php
include("../dboperation.php");

$obj = new dboperation();

$s = "SELECT * 
      FROM tbl_servicecenter s
      INNER JOIN tbl_district d ON d.district_id = s.district_id
      INNER JOIN tbl_location l ON l.location_id = s.location_id where status='pending'";

$res = $obj->executequery($s);
if (!$res) {
    die("SQL Error: " . mysqli_error($obj->con));
}
?>

<div class="row" style="margin-top:100px">
    <div class="col-md-6">
      
          
            <div class="card-body">
               
                <table class="table mt-3">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>SERVICE CENTER</th>
                            <th>EMAIL</th>
                            <th>CONTACT</th>
                            <th>IMAGE</th>
                            <th>PROOF</th>
                            <th>DISTRICT</th>
                            <th>LOCATION</th>
                            <th>REGISTERED DATE</th>
                            <th>STATUS</th> 
                             <th>ACTION</th> 

                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 1;
                        while ($display = mysqli_fetch_array($res)) {
                        ?>
                        <tr>
                            <td><?php echo $i++; ?></td>
                            <td><?php echo $display['name']; ?></td>
                            <td><?php echo $display['email']; ?></td>
                            <td><?php echo $display['phone']; ?></td>
            <td>
              <img src="../upload/<?php echo $display['image']; ?>" style="width:100px;height:100px" alt="img">
            </td>
   <td>
              <img src="../upload/<?php echo $display['id_proof']; ?>" style="width:100px;height:100px" alt="img">
            </td>                            <td><?php echo $display['district_name']; ?></td>
                            <td><?php echo $display['location_name']; ?></td>
                            <td><?php echo $display['reg_date']; ?></td>
                            <td><?php echo $display['status']; ?></td>
                            <td>
                                <a href="acceptcenter.php?sid=<?php echo $display['servicecenter_id']; ?>" class="btn btn-success btn-sm">Accept</a>
                                <a href="rejectcenter.php?sid=<?php echo $display['servicecenter_id']; ?>" class="btn btn-danger btn-sm">Reject</a>
                            </td>
                        </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php include_once('footer.php'); ?>
