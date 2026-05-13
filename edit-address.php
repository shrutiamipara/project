<?php
ob_start();
session_start();
require_once('config/connect.php');
if (!isset($_SESSION['customer']) & empty($_SESSION['customer'])) {
	header('location:login.php');
}

include 'inc/usernavbar.php';
$uid = $_SESSION['customerid'];
// $cart = $_SESSION['cart'];

if (isset($_POST) & !empty($_POST)) {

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

	// update user data
	$usql = "UPDATE user_meta SET country='$country', first='$first', last='$last', company='$company', address1='$address1', address2='$address2', city='$city', state='$state', zip='$zip', mobile='$mobile' WHERE uid=$uid";
	$ures = mysqli_query($conn, $usql);
	if ($ures) {



	}
	// }
}
?>
<style>
	.container {
		max-width: 400px;
		margin: 0 auto;
		padding: 10px;
		/* background-color: white; */
		box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
		border-radius: 10px;
    border: 1px solid #ddd; /* Added border */
		border: 1px solid #ddd;
		border-radius: 5px;
		color:black;
		border-collapse: collapse;

	}

	h3 {
		color: white;
	}

	label {
            display: block;
            margin-bottom: 8px;
        }
	/* input,
	select {
		width: 100%;
		background-color: wheat;
		/* background: linear-gradient(135deg,#ffcc99,#aaffa9); */

		/*color: black;

		padding: 10px;
		margin-bottom: 10px;
		box-sizing: border-box;
		border: 1px solid #ddd;
		border-radius: 4px;
	} */
	input,option {
            width: 100%;
            padding: 8px;
            margin-bottom: 16px;
            box-sizing: border-box;
		border: 1px solid #ccc;
		border-radius: 5px;


        }

	/*input[type="submit"] {
		background-color: #1f1f1f;
		color: white;
		cursor: pointer;
	}*/

	input[type="submit"]:hover {
		background-color: darkgrey;
		color: black;
		font: bold;
		background: linear-gradient(135deg, #ffcc99, #aaffa9);
		border-radius: 5px;


	}
	button {
            background-color: #333;
            color: white;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
        }

	h2 {
		color: black;
		text-align: center;
	}

	body {
		font-family: Arial, sans-serif;
		background-color: #f4f4f4;
		margin: 0;
		padding: 0;
		/* background: linear-gradient(135deg, #4d8fc3, #7d388f); */
		background: linear-gradient(135deg, #ffcc99, #aaffa9);


	}

	.main {
		max-width: 800px;
		margin: 20px auto;
		padding: 20px;
		background-color: white;
		box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
	}

	.select-item {
		width: 100%;
		padding: 10px;
		/* font-size: 16px; */
		border: 1px solid #ccc;
		border-radius: 5px;
		appearance: none;
		-webkit-appearance: none;
	}

	.select-item::after {
		content: '\25BC';
		/* Unicode character for a down arrow */
		position: absolute;
		top: 50%;
		right: 10px;
		transform: translateY(-50%);
		pointer-events: none;
	}
</style>


<?php
$sql = "SELECT * FROM user_meta WHERE uid='$uid' ";
$res = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($res);

?>

<body>
	<!-- SHOP CONTENT -->

	<div>
		<h2></h2>
		<h2>Update The Address</h2>
	</div>
	<form action="" method="post">
		<div class="container">
			<div>
				<div>
					<div>

						<h3>Update My Address</h3>


						<label>Country </label>
						<select name="country" class="select-item">
							<option value="">Select Country</option>
							<option value="IN">India</option>
							<option value="AX">London</option>
							<option value="AF">Afghanistan</option>
							<option value="DZ">Canada</option>
							<option value="AQ">Antarctica</option>
							<option value="AG">America</option>
							<option value="AU">Australia</option>
							<option value="AT">Austria</option>
							<option value="AZ">Portugal</option>
							<option value="BS">Denmark</option>
							<option value="BH">Bahrain</option>
							<option value="BD">Bangladesh</option>
							<option value="BB">Barbados</option>
						</select>
						<label>First Name </label>
						<input name="first" placeholder="" value="<?php if (!empty($row['first'])) {
							echo $row['first'];
						} ?>" type="text">
						<label>Last Name </label>
						<input class="form-control" name="last" placeholder="" value="<?php if (!empty($row['last'])) {
							echo $row['last'];
						} ?>" type="text">
						<label>Company Name</label>
						<input name="company" placeholder="" value="<?php if (!empty($row['company'])) {
							echo $row['company'];
						} ?>" type="text">
						<label>Address </label>
						<input class="" name="address1" placeholder="Street address" value="<?php if (!empty($row['address1'])) {
							echo $row['address1'];
						} ?>" type="text">
						<input class="" name="address2" placeholder="Apartment, suite, unit etc. (optional)" value="<?php if (!empty($row['address2'])) {
							echo $row['address2'];
						} ?>" type="text">
						<label>Town / City </label>
						<input class="" name="city" placeholder="Town / City" value="<?php if (!empty($row['city'])) {
							echo $row['city'];
						} ?>" type="text">
						<label>State</label>
						<input class="" value="<?php if (!empty($row['state'])) {
							echo $row['state'];
						} ?>" name="state" placeholder="State " type="text">
						<label>Postcode </label>
						<input class="" name="zip" placeholder="Postcode / Zip" value="<?php if (!empty($row['zip'])) {
							echo $row['zip'];
						} ?>" type="text">
						<label>Phone </label>
						<input class="" id="billing_phone" name="mobile" placeholder="" value="<?php if (!empty($row['mobile'])) {
							echo $row['mobile'];
						} ?>" type="text">

						<input type="submit" class="" value="UPDATE ADDRESS">
					</div>
				</div>


			</div>





		</div>
	</form>



	<?php include 'inc/footer.php'; ?>