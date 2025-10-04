<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Modern Payment Page</title>
   <link rel="stylesheet" type="text/css" href="payment.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
  <div class="card">
    <div class="header">
      <span>Payment</span>
      <div class="icons">
        <img src="https://img.icons8.com/color/48/000000/visa.png"/>
        <img src="https://img.icons8.com/color/48/000000/mastercard-logo.png"/>
        <img src="https://img.icons8.com/color/48/000000/maestro.png"/>
      </div>
    </div>
<form autocomplete="off">
  <span>Cardholder's name:</span>
  <input placeholder="John Doe">
  <span>Test Number:</span>
  <input placeholder="0000 1111 2222 3333">
  <div class="row flex">
    <div class="col">
      <span>Expiry:</span>
      <input placeholder="MM/YY">
    </div>
    <div class="col">
      <span>C V V:</span>
      <input placeholder="***">
    </div>
    </div>
  <button type="submit" class="btn">Pay Now</button>
</form>
</div>
</body>
</html>
