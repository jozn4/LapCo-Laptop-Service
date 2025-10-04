<?php
 include('header.php');
 include("../dboperation.php");
 $obj = new dboperation();

 $s = "SELECT *
       FROM tbl_service s
       INNER JOIN tb_company c ON c.company_id = s.company_id
       INNER JOIN tbl_model m ON m.model_id = s.model_id";

 $res = $obj->executequery($s);

 if (!$res) {
     die("Query failed: " . mysqli_error($obj->con)); // debug if query fails
 }
?>

<div class="row" style="margin-top:100px">
  <div class="col-md-12">
    <div class="container-fluid">
      <div class="card">
        <div class="card-header">
          <div class="card-title">Services</div>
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
    max-width: 120px;   /* limit width */
    max-height: 80px;   /* limit height */
    width: auto;        /* keep aspect ratio */
    height: auto;
    object-fit: contain; /* show full image without cropping */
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
                <th>#</th>
                 <th>Service Name</th>
                <th>Company</th>
                <th>Model</th>
                <th>Description</th>
                
                <th>Delete</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $i = 1;
              while ($display = mysqli_fetch_assoc($res)) {
              ?>
              <tr>
                <td><?php echo $i++; ?></td>
               <td><?php echo htmlspecialchars($display['servicename']); ?></td>
                <td><?php echo htmlspecialchars($display['company_name']); ?></td>
                <td><?php echo htmlspecialchars($display['model_name']); ?></td>
                <td><?php echo htmlspecialchars($display['description']); ?></td>
                <td>
                  <a href="deleteservice.php?service_id=<?php echo $display["service_id"];?>">Delete</a>

                </td>
              </tr>
              <?php } ?>
            </tbody>
          </table>

        </div>
      </div>
    </div>
  </div>
</div>

<?php include_once('footer.php'); ?>
