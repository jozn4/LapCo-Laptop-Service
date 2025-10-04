<?php
include_once("../dboperation.php");
$obj = new dboperation();

$service_id = $_GET['id'];
$sql = "SELECT * FROM tbl_service WHERE service_id='$service_id'";
$result = $obj->executequery($sql);
$service = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Service</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h2>Edit Service</h2>
    <form method="post" action="serviceeditaction.php">

        <div class="form-group">
            <label>Service Name</label>
            <input type="text" name="servicename" class="form-control" 
                   value="<?php echo $service['servicename']; ?>" required>
        </div>

        <div class="form-group">
            <label>Company ID</label>
            <input type="text" name="company_id" class="form-control" 
                   value="<?php echo $service['company_id']; ?>" required>
        </div>

        <div class="form-group">
            <label>Model ID</label>
            <input type="text" name="model_id" class="form-control" 
                   value="<?php echo $service['model_id']; ?>" required>
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description" class="form-control" required><?php echo $service['description']; ?></textarea>
        </div>

        <input type="hidden" name="id" value="<?php echo $service_id; ?>">
        <button type="submit" name="submit" class="btn btn-primary">Update</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
</body>
</html>