<?php
include_once("../dboperation.php");
$obj = new dboperation();

if (isset($_GET['planid'])) {
    $planid = $_GET['planid'];
    
    $centerid=$_GET['centerid'];

    $sql = "SELECT * FROM tbl_plan WHERE pid='$planid'";
    $result = $obj->executequery($sql);
    $plan = mysqli_fetch_assoc($result);
    
    $duration = $plan['duration'];

    $renewvaldate = date('Y-m-d', strtotime("+$duration days"));

}
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f9f9f9;
        }
        .payment-form {
            max-width: 500px;
            margin: 60px auto;
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.2);
        }
        .btn-pay {
            background-color: orange;
            color: #000;
            font-weight: bold;
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
            transition: background 0.3s;
        }
        .btn-pay:hover {
            background-color: #ff7f00;
            color: #fff;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="payment-form">
        
        <h3 class="text-center mb-4">Payment Details</h3>

        <?php if ($plan) { ?>
            <p><strong>Plan:</strong> <?php echo $plan['plan_name']; ?></p>
            <p><strong>Amount:</strong> ₹ <?php echo $plan['amount']; ?></p>
            <hr>
        <?php } ?>

        <form action="paynowaction.php" method="post">
            <input type="hidden" name="pid" value="<?php echo $plan['pid']; ?>">

            <div class="mb-3">
                <label class="form-label">Cardholder Name</label>
                <input type="text" name="card_name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Card Number</label>
                <input type="text" name="card_number" class="form-control" maxlength="16" required>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Expiry Date</label>
                    <input type="month" name="expiry" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">CVV</label>
                    <input type="password" name="cvv" class="form-control" maxlength="3" required>
                </div>

                   
                   <div class="col-md-6 mb-3">
                        <p class="form-label">Renewal Date</p>
                        <input  type="hidden" name="renewvaldate"  value="<?php echo $renewvaldate; ?>" readonly>
                    </div>
             
    <input type="hidden" name="centerid" value="<?php echo $centerid;?>">

                <input type="hidden" name="planid" value="<?php echo $planid;?>">
                <input type="hidden" name="amount" value="<?php echo $plan['amount'];?>">


            </div>
        <button type="submit" class="btn btn-pay w-100" name="submit">Pay Now</button>
        </form>
    </div>
</div>
</body>
</html>
