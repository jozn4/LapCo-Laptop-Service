<?php
include('header.php');
?>
<div class="container">
  <div class="page-inner">
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header">
            <div class="card-title">Form Elements</div>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-md-6 col-lg-4">
                <div class="form-group">
                  <form action="company_action.php" method="POST" enctype="multipart/form-data">
                    <label for="company_name">company name</label>
                    <input type="text" class="form-control" id="company_id" placeholder="Enter company name" name="company_name" />
                    <input type="file" class="form-control" id="company_id" placeholder="insert company logo" name="logo" />
                </div>
              </div>
            </div>
          </div>
          <div class="card-action">
            <button type="submit" name="submit" class="btn btn-success">Submit</button>
            <button class="btn btn-danger">Cancel</button>

            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php
include_once('footer.php');
?>