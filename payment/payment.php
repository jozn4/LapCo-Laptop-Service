<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Modern Payment Page</title>
  <link rel="stylesheet" type="text/css" href="payment.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<?php
include_once("../dboperation.php");
$obj = new dboperation();

// Sanitize rid from URL
$rid = isset($_GET['rid']) ? intval($_GET['rid']) : 0;

if ($rid <= 0) {
    echo "<script>alert('Invalid Request ID'); window.location='../customer/myrequest.php';</script>";
    exit;
}

// Fetch request details
$sqlquery = "SELECT * FROM tbl_request WHERE request_id = '$rid'";
$result = $obj->executequery($sqlquery);

if (mysqli_num_rows($result) == 0) {
    echo "<script>alert('Request not found'); window.location='../customer/myrequest.php';</script>";
    exit;
}

$display = mysqli_fetch_array($result);
?>

<body>
  <div class="card">
    <div class="header">
      <span>Payment</span>
    </div>

    <h2>Amount: $<?php echo $display['amount']; ?></h2>

    <form autocomplete="off" action="paymentaction.php" method="post">
      <span>Cardholder's name:</span>
      <input name="cardname" placeholder="John Doe" required>

      <span>Card Number:</span>
      <input name="cardnumber" placeholder="0000 1111 2222 3333" required>

      <div class="row flex">
        <div class="col">
          <span>Expiry:</span>
          <input name="expiry" placeholder="MM/YY" required>
        </div>
        <div class="col">
          <span>CVV:</span>
          <input name="cvv" placeholder="***" required>
        </div>
      </div>

      <input type="hidden" name="amount" value="<?php echo $display['amount']; ?>">
      <input type="hidden" name="rid" value="<?php echo $rid; ?>">

      <button type="submit" class="btn" name="submit">Pay Now</button>
    </form>
  </div>
</body>
</html>
