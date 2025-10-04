<?php
  include("header.php");
  ?>
	<script src="../jquery-3.6.0.min.js"></script>
	<script>
		$(document).ready(function() {
            //alert("a")
			$("#company_id").change(function() {
               // alert("a")
				var company_id = $(this).val();

                // alert(company_id)

                
				$.ajax({
					url: "getmodel.php",
					method: "POST",
					data: { company_id: company_id },
					success: function(response) 
                    {
						$("#model").html(response);
					},
					error: function() 
                    {
						$("#model").html("Error occurred while getting location!");
					}
				});
			});
		});
	</script>






</head>
<body>
   
        <?php
        include_once("../dboperation.php");
        $sql="select * from tb_company";
        $obj=new dboperation();
        $result=$obj->executequery($sql);
        ?>

<div class="container">
 <div class="page-inner">
<div class="col-md-6 grid-margin stretch-card">
  <div class="card">
    <div class="card-body">
      <h4 class="card-title">View Model</h4>
      <p class="card-description">Select a company to view locations</p>
     
        <div class="form-group">
          <label>Select a company</label>
          <select class="form-control" name="company_id" id="company_id" onchange="this.form.submit()">
            <option value="">--------Select company-----------</option>
            <?php
            while ($r = mysqli_fetch_array($result)) 
            { ?>
              <option value="<?php echo $r["company_id"]; ?>">
                <?php echo $r["company_name"]; ?>
                
              </option>
              
                          
            <?php } ?>


          </select>

          
        </div>
      
   

  <table class="table table-striped">
    <thead>
      <tr>
        <th>Sl.No</th>
        <th>Model Name</th>
                <th>Description</th>
                                <th>Action</th>
                                

      </tr>
    </thead>
    <tbody id="model">
     <?php
     $sql1="select * from tbl_model";
      $result1=$obj->executequery($sql1);
     
                        $i =1;
                        while($display = mysqli_fetch_array(result: $result1))
                        {
                        ?>
                       
                        <?php
                        }
                        ?>
                      </tbody>
  </table>
</div>
</div>
</div>
</div>
  </div>
  </div></div>
</body>
</html>
<?php
      include_once('footer.php');
      ?>
