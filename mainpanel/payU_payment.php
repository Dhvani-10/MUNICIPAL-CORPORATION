<?php
session_start();

// 🔥 GET DATA FROM pay.php (SAFE)
$amount = isset($_POST['amount']) ? $_POST['amount'] : "";
$firstname = isset($_POST['name']) ? $_POST['name'] : "";
$email = isset($_POST['email']) ? $_POST['email'] : "";
$tax_id = isset($_POST['tax_id']) ? $_POST['tax_id'] : "";

// 🔥 SAVE tax_id FOR SUCCESS PAGE
$_SESSION['tax_id'] = $tax_id;

$MERCHANT_KEY = "GBrZgU";
$SALT = "WAUCSjtq8nU9yJcDHlYALgyRW6ZFHk7U";

$txnid = substr(hash('sha256', mt_rand() . microtime()), 0, 20);

$productinfo = "Tax Payment";

$surl = "http://localhost/MUNICIPAL%20CORPORATION/mainpanel/pay_success.php";
$furl = "http://localhost/MUNICIPAL%20CORPORATION/mainpanel/pay_failure.php";

// HASH GENERATE
$hash_string = $MERCHANT_KEY.'|'.$txnid.'|'.$amount.'|'.$productinfo.'|'.$firstname.'|'.$email.'|'.$tax_id.'||||||||||'.$SALT;
$hash = strtolower(hash('sha512', $hash_string));
?>

<html>
<body onload="document.payuForm.submit()">

<form action="https://test.payu.in/_payment" method="post" name="payuForm">

<input type="hidden" name="key" value="<?php echo $MERCHANT_KEY; ?>" />
<input type="hidden" name="txnid" value="<?php echo $txnid; ?>" />
<input type="hidden" name="hash" value="<?php echo $hash; ?>" />

<input type="hidden" name="amount" value="<?php echo $amount; ?>" />
<input type="hidden" name="productinfo" value="<?php echo $productinfo; ?>" />
<input type="hidden" name="firstname" value="<?php echo $firstname; ?>" />
<input type="hidden" name="email" value="<?php echo $email; ?>" />

<!-- 🔥 VERY IMPORTANT (ADD THIS ONLY) -->
<input type="hidden" name="udf1" value="<?php echo $tax_id; ?>" />

<input type="hidden" name="surl" value="<?php echo $surl; ?>" />
<input type="hidden" name="furl" value="<?php echo $furl; ?>" />

</form>

</body>
</html>