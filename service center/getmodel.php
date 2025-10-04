<?php
include_once("../dboperation.php");
$obj = new dboperation();
$cid = $_POST['companyid'];
$sql = "SELECT * FROM tbl_model  l inner join tb_company d on l.company_id=d.company_id  where l.company_id='$cid'";
$result = $obj->executequery($sql);
?>
<div class="form-group">
  <select class="form-control" id="model_id" name='model'>
    <option value='' selected disabled>-----CHOOSE YOUR MODEL-----</option>
    <?php
    while ($display = mysqli_fetch_array($result)) {
      ?>
      <option value="<?php echo $display['model_id']; ?>"><?php echo $display['model_name']; ?></option>
      <?php
    }
    ?>
  </select>
</div>