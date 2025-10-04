<?php
session_start();
 include('header.php');
 include("../dboperation.php");
$obj=new dboperation();
$centerid = $_SESSION['centerid'];
$s = "SELECT 
        t.tid, 
        t.tname, 
        t.username, 
        t.password, 
        t.phone, 
        t.img
      FROM tbl_technician t
      INNER JOIN tbl_servicecenter s 
        ON s.servicecenter_id = t.servicecenter_id
      WHERE t.servicecenter_id = $centerid";
$res=$obj->executequery($s);
?>

                  <div class="row" style="margin-top:100px">
              <div class="col-md-12">
                <div class="container-fluid">

                <div class="card">
                  <div class="card-header">
                    <div class="card-title">Technicians</div>
                  </div>
                  <div class="card-body">
                   
<style>
  table.table {
    width: 100%;
    border-collapse: collapse;
  }

  table.table thead tr {
    background-color: #2a9df4;
    color: white;
    font-weight: 600;
  }

  table.table tbody tr:hover {
    background-color: #f1f9ff;
  }

  table.table tbody tr td {
    vertical-align: middle;
    padding: 12px 15px;
    border-bottom: 1px solid #ddd;
  }

 table.table tbody tr td img {
    max-width: 200px;   /* increased width */
    max-height: 150px;  /* increased height */
    width: auto;        /* keep aspect ratio */
    height: auto;
    object-fit: contain; 
    display: block;
    margin: 0 auto;
    border-radius: 6px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

  /* Make links styled as buttons for edit/delete */
  table.table tbody tr td a {
    text-decoration: none;
    color: #ffffff;
    background-color: #2a9df4;
    padding: 6px 12px;
    border-radius: 4px;
    font-weight: 600;
    transition: background-color 0.3s ease;
  }

  table.table tbody tr td a:hover {
    background-color: #0c7cd5;
  }
</style>


                    <table class="table mt-3">
                      <thead>
                        <tr>
                          <th scope="col">#</th>
                          <th scope="col">Name</th>
                          <th scope="col">Username</th>
                          <th scope="col">Password</th>
                          <th scope="col">Contact</th>
                          <th scope="col">Image</th>
                          <th scope="col">Edit</th>
                          <th scope="col">Delete</th>

                          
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
                          <td><?php echo $display['tname']?></td>
                         <td><?php echo $display['username']?></td>
                         <td><?php echo $display['password']?></td>
                         <td><?php echo $display['phone']?></td>
                          <td><img src="../upload/<?php echo $display['img']; ?>" style="height:50px;width:100px" alt="image"></td>

                          
                          
                           <td> <a href="technicianedit.php?tid=<?php echo $display["tid"];?>">edit</a></td>
                          <td> <a href="deletetechnician.php?tid=<?php echo $display["tid"];?>">Delete</a></td>
                          
                            
                        
                        
                        </tr>
                        <?php
                        }
                        ?>
                      </tbody>
                    </table>
                  </div>
                </div>
                <br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
                     <?php
 include_once('footer.php');
 ?>