<html>

<head>
	<link rel="icon" href="img/favicon.png" type="image/x-icon">
	<title>TradeStationaryDirect</title>
	<style>
		body {
			/* background: linear-gradient(135deg, #71b7e6, #9b59b6); */
		background: linear-gradient(135deg,#ffcc99,#aaffa9);

			font-family: Arial, Helvetica, sans-serif;
			color: black;
		}

		/* label {
			font-weight: bolder;
			text-align: center;
		}

		input {
			height: 30px;
			width: auto;
		}
		button{
			background-color: black;
			color: white;
		} */

		form {
        max-width: 800px;
        margin: 0 auto;
        background-color: #f5f5f5;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }

    th, td {
        padding: 12px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }

    th {
        background-color: #f2f2f2;
    }

    label {
        display: block;
        margin-bottom: 8px;
        font-weight: bold;
    }

    input[type="text"],
    select {
        width: 100%;
        padding: 10px;
        margin-bottom: 16px;
        box-sizing: border-box;
    }

    textarea {
        width: 100%;
        padding: 10px;
        margin-bottom: 16px;
        box-sizing: border-box;
        resize: vertical;
    }

    button {
        background-color: #2ecc71;
        color: #fff;
        padding: 12px 20px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 16px;
    }

    button:hover {
        background-color: #27ae60;
    }

    .payment-method {
        margin-top: 20px;
    }

    .payment-method .row {
        display: flex;
        justify-content: space-between;
    }

    .payment-method .col-md-4 {
        width: 30%;
    }

    .space20 {
        margin-bottom: 20px;
    }

    .space30 {
        margin-bottom: 30px;
    }

    .clearfix::after {
        content: "";
        clear: both;
        display: table;
    }

    .amount {
        font-weight: bold;
    }

    .checkbox-label {
        display: inline-block;
        margin-bottom: 10px;
        cursor: pointer;
    }

    .css-checkbox {
        position: absolute;
        z-index: -1;
        opacity: 0;
    }

    .css-checkbox + span {
        position: relative;
        padding-left: 30px;
        cursor: pointer;
        line-height: 20px;
    }

    .css-checkbox + span:before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        width: 20px;
        height: 20px;
        border: 2px solid #333;
        background-color: #fff;
    }

    .css-checkbox:checked + span:before {
        background-color: #2ecc71;
        border-color: #2ecc71;
    }



	</style>
</head>
<?php
ob_start();
session_start();
require_once('config/connect.php');

// Initialize the cart if it doesn't exist
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (!isset($_SESSION['customer']) || empty($_SESSION['customer'])) {
    header('location:login.php');
    include 'inc/nav.php';
} else {
    include 'inc/usernavbar.php';
}

$uid = $_SESSION['customerid'];
$cart = $_SESSION['cart'];

$total = 0;

// Check if the cart is not empty before iterating
if (!empty($cart) && is_array($cart)) {
    foreach ($cart as $key => $value) {
        $ordsql = "SELECT * FROM products WHERE id = $key";
        $ordres = mysqli_query($conn, $ordsql);
        $ordrow = mysqli_fetch_assoc($ordres);
        $total = $total + ($ordrow['price'] * $value['quantity']);
    }
} else {
    $total = 0; 
}
	
if (isset($_POST) & !empty($_POST)) {
	if ($_POST['agree'] == true) {
		$country = filter_var($_POST['country'], FILTER_SANITIZE_STRING);
		$first = filter_var($_POST['first'], FILTER_SANITIZE_STRING);
		$last = filter_var($_POST['last'], FILTER_SANITIZE_STRING);
		$company = filter_var($_POST['company'], FILTER_SANITIZE_STRING);
		$address1 = filter_var($_POST['address1'], FILTER_SANITIZE_STRING);
		$address2 = filter_var($_POST['address2'], FILTER_SANITIZE_STRING);
		$city = filter_var($_POST['city'], FILTER_SANITIZE_STRING);
		$state = filter_var($_POST['state'], FILTER_SANITIZE_STRING);
		$zip = filter_var($_POST['zip'], FILTER_SANITIZE_NUMBER_INT);
		$mobile = filter_var($_POST['mobile'], FILTER_SANITIZE_NUMBER_INT);
		$payment = filter_var($_POST['payment'], FILTER_SANITIZE_STRING);

		$sql = "SELECT * FROM user_meta WHERE uid='$uid' ";
		$res = mysqli_query($conn, $sql);
		$row = mysqli_fetch_assoc($res);
		$count = mysqli_num_rows($res);
		if ($count == 1) {
			// update user data
			$usql = "UPDATE user_meta SET country='$country', first='$first', last='$last', company='$company', address1='$address1', address2='$address2', city='$city', state='$state', zip='$zip', mobile='$mobile' WHERE uid=$uid";
			$ures = mysqli_query($conn, $usql);
			if ($ures) {
				$total = 0;
				foreach ($cart as $key => $value) {
					// echo "<br>".$key." : ".$value['quantity']."<br>";
					$ordsql = "SELECT * FROM products where id =$key";
					$ordres = mysqli_query($conn, $ordsql);
					$ordrow = mysqli_fetch_assoc($ordres);
					$total = $total + ($ordrow['price'] * $value['quantity']);
				}
				$iosql = "INSERT INTO orders (uid,totalprice,orderstatus,paymentmode) VALUES('$uid','$total','Order Placed','$payment')";
				$iores = mysqli_query($conn, $iosql) or die(mysqli_error($conn));
				if ($iores) {
					// echo"order inserted and redirect to my account";
					$orderid = mysqli_insert_id($conn);
					foreach ($cart as $key => $value) {
						// echo "<br>".$key." : ".$value['quantity']."<br>";
						$ordsql = "SELECT * FROM products where id =$key";
						$ordres = mysqli_query($conn, $ordsql);
						$ordrow = mysqli_fetch_assoc($ordres);
						$pid = $ordrow['id'];
						$productprice = $ordrow['price'];
						$pquantity = $value['quantity'];


						$orditmsql = "INSERT INTO orderitems (pid,orderid,productprice,pquantity) VALUES('$pid','$orderid','$productprice','$pquantity')";
						$orditmres = mysqli_query($conn, $orditmsql) or die(mysqli_error($conn));
						// if($orditmres){
						// 	// echo"    order items inserted and redirect to my account";
						// }
					}
				}
				unset($_SESSION['cart']);
				header('location:my-account.php');
			}

		} else {
			// insert user data
			$isql = "INSERT INTO user_meta(country,first,last,company,address1,address2,city,state,zip,mobile,uid)VALUES('$country','$first','$last','$company','$address1','$address2' ,'$city','$state','$zip','$mobile','$uid')";
			$ires = mysqli_query($conn, $isql);
			if ($ires) {
				$total = 0;
				foreach ($cart as $key => $value) {
					// echo "<br>".$key." : ".$value['quantity']."<br>";
					$ordsql = "SELECT * FROM products where id =$key";
					$ordres = mysqli_query($conn, $ordsql);
					$ordrow = mysqli_fetch_assoc($ordres);
					$total = $total + ($ordrow['price'] * $value['quantity']);
				}
				$iosql = "INSERT INTO orders (uid,totalprice,orderstatus,paymentmode) VALUES('$uid','$total','Order Placed','$payment')";
				$iores = mysqli_query($conn, $iosql) or die(mysqli_error($conn));
				if ($iores) {
					// echo"order inserted and redirect to my account";
					$orderid = mysqli_insert_id($conn);
					foreach ($cart as $key => $value) {
						// echo "<br>".$key." : ".$value['quantity']."<br>";
						$ordsql = "SELECT * FROM products where id =$key";
						$ordres = mysqli_query($conn, $ordsql);
						$ordrow = mysqli_fetch_assoc($ordres);
						$pid = $ordrow['id'];
						$productprice = $ordrow['price'];
						$pquantity = $value['quantity'];


						$orditmsql = "INSERT INTO orderitems (pid,orderid,productprice,pquantity) VALUES('$pid','$orderid','$productprice','$pquantity')";
						$orditmres = mysqli_query($conn, $orditmsql) or die(mysqli_error($conn));
						// if($orditmres){
						// 	// echo"    order items inserted and redirect to my account";
						// }
					}
				}
				unset($_SESSION['cart']);
				header('location:my-account.php');
			}
		}
	}
}
?>


<?php
$sql = "SELECT * FROM user_meta WHERE uid='$uid' ";
$res = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($res);

?>

<!-- SHOP CONTENT -->
<section id="content">
	<div class="content-blog">
		<div class="page_header text-center">
			<h2>Checkout</h2>
		</div>
		<form action="" method="post">
			<table>

				<div class="container">
					<div>
						<div>
							<tr>
								<th colspan="3">

									<h2>Billing Details</h2>
								</th>
							</tr>
							<tr>
								<td>

									<label class="">Country </label>
								</td>
							<td>
									<select name="country">
										<option value="">Select Country</option>
										<option value="AM">America</option>
										<option value="AF">Afghanistan</option>
										<option value="AQ">Antarctica</option>
										<option value="AR">Argentina</option>
										<option value="AU">Australia</option>
										<option value="BD">Bangladesh</option>
										<option value="CA">Canada</option>
										<option value="IN">India</option>
										<option value="UK">UK</option>

									</select>
								</td>
							</tr>

							<tr>
								<td>
									<label>First Name </label>
								</td>
								<td>
									<input name="first" placeholder="" value="<?php if (!empty($row['first'])) {
										echo $row['first'];
									} ?>" type="text" required>
								</td>

							</tr>
							<tr>
								<td>

									<label>Last Name </label>
								</td>
								<td>

									<input class="form-control" name="last" placeholder="" value="<?php if (!empty($row['last'])) {
										echo $row['last'];
									} ?>" type="text" required>
								</td>
							</tr>
							<tr>
								<td>


									<label>Company Name</label>
								</td>
								<td>

									<input class="form-control" name="company" placeholder="" value="<?php if (!empty($row['company'])) {
										echo $row['company'];
									} ?>" type="text" required>
								</td>
							</tr>
							<tr>
								<td>
									<label>Address </label>
								</td>
								<td>

							<input class="form-control" name="address1" placeholder="Street address" value="<?php if (!empty($row['address1'])) {
								echo $row['address1'];
							} ?>" type="text" required>
								</td>
							</tr>
							<tr>
								<td>
								</td>
							<td>

							<input class="form-control" name="address2"
								placeholder="Apartment, suite, unit etc. (optional)" value="<?php if (!empty($row['address2'])) {
									echo $row['address2'];
								} ?>" type="text" required>
							</td>
							</tr>
							<tr>
								<td>
							
									<label>Town / City </label>
								</td>
								<td>

									<input class="form-control" name="city" placeholder="Town / City" value="<?php if (!empty($row['city'])) {
										echo $row['city'];
									} ?>" type="text" required>
								</td>
							</tr>
							<tr>
								<td>

									<label>State</label>
								</td>
								<td>
									<input class="form-control" value="<?php if (!empty($row['state'])) {
										echo $row['state'];
									} ?>" name="state" placeholder="State " type="text" required>
								</td>
							</tr>
							<tr>
								<td>
									<label>Postcode </label>
								</td>
								<td>
									<input class="form-control" name="zip" placeholder="Postcode / Zip" value="<?php if (!empty($row['zip'])) {
										echo $row['zip'];
									} ?>" type="text" required>
								</td>
							</tr>
							
							<tr>
								<td>

							<label>Phone </label>
								</td>
								<td>
							<input class="form-control" id="billing_phone" name="mobile" placeholder="" value="<?php if (!empty($row['mobile'])) {
								echo $row['mobile'];
							} ?>" type="text" required>
								</td>
							</tr>

						</div>
					</div>


				</div>

				<div class="space30"></div>
				<h4 class="heading">Your order</h4>
				<?php //$total = $_SESSION['totalamout'];
				unset($_SESSION['totalamout']);
				?>

				<table class="table table-bordered extra-padding">
					<tbody>
						<tr>
							<th>Cart Subtotal</th>
							<td><span class="amount">
									<?php echo $total; ?>
								</span></td>
						</tr>
						<tr>
							<th>Shipping and Handling</th>
							<td>
								Free Shipping
							</td>
						</tr>
						<tr>
							<th>Order Total</th>
							<td><strong><span class="amount">
										<?php echo $total; ?>
									</span></strong> </td>
						</tr>
					</tbody>
				</table>

				<div class="clearfix space30"></div>
				<h4 class="heading">Payment Method</h4>
				<div class="clearfix space20"></div>

				<div class="payment-method">
					<div class="row">

						<div class="col-md-4">
							<input name="payment" id="radio1" class="" name="" type="radio"
								value="cod"><span>Cash on Delivery</span>
							<div class="space20"></div>
							<p>Make your payment directly into our bank account. Please use your Order ID as the payment
								reference. Your order won't be shipped until the funds have cleared in our account.</p>
						</div>
						<div class="col-md-4">
							<input name="payment" value="cheque" id="radio2" class="" name=""
								type="radio"><span>Cheque Payment</span>
							<div class="space20"></div>
							<p>Please send your cheque to TradeStationaryDirect Ahmedabad,Gujrat,India</p>
						</div>
						<div class="col-md-4">
							<input name="payment" value="paypal" id="radio3" class="" name=""
								type="radio"><span>Paypal</span>
							<div class="space20"></div>
							<p>Pay via PayPal; you can pay with your credit card if you don't have a PayPal account</p>
						</div>

					</div>
					<div class="space30"></div>

					<input name="agree" id="checkboxG2" class="" value="true" type="checkbox"
						name=""><span>I've
						read and accept the <a href="#">terms &amp; conditions</a></span>

					<div class="space30"></div>
					<button type="submit" class="button btn-lg" value="Pay Now">Submit</button>
				</div>
	</div>
	</form>
	</div>
</section>


<?php include 'inc/footer.php'; ?>