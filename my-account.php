<link rel="icon" href="img/favicon.png" type="image/x-icon">
<title>TradeStationayDirect</title>


<?php
ob_start();
session_start();
require_once('config/connect.php');
if (!isset($_SESSION['customer']) & empty($_SESSION['customer'])) {
	header('location:login.php');
}
// include'inc/header.php';
include 'inc/usernavbar.php';
$uid = $_SESSION['customerid'];
// $cart = $_SESSION['cart'];
?>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TradeStationayDirect</title>

    <!--
    - favicon
  -->
    <link rel="icon" href="img/favicon.png" type="image/x-icon">


    <!--
    - custom css link
  -->
    <link rel="stylesheet" href="./assets/css/style-prefix.css">

    <!--
    - google font link
  -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
<style>
	body {
		background: linear-gradient(135deg,#ffcc99,#aaffa9);
		font-family: Arial, Helvetica, sans-serif;
	}



	/* Basic table styling */
	/* Add this CSS to your stylesheet or in a <style> tag in your HTML document */
.table-styles {
    width: 60%;
    border-collapse: collapse;
    margin: 20px 0;
    font-size: 16px;
    overflow: hidden;
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
    border-radius: 10px;
    border: 1px solid #ddd; /* Added border */
}

.table-styles th, .table-styles td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

.table-styles th {
    background-color: black;
    color: #fff;
}

.table-styles tbody tr:hover {
    background-color: #f5f5f5;
	border-bottom: 1px solid black;
}

.table-styles a {
    text-decoration: none;
    color: #3498db;
}

.table-styles a:hover {
    color: #2980b9;
}

.table-styles td:nth-child(5) {
    text-align: right;
    font-weight: bold;
    color: #27ae60;
}

/* Optional: Add some spacing between table cells */
.table-styles th, .table-styles td {
    padding: 15px;
}


	h2 {
		text-align: center;
	}
	.head{
		text-align: center;
		font-size: 30px;
	}
	.subhead{
		text-align: center;
		font-size: 20px;
	}
</style>



<!-- SHOP CONTENT -->
<h1 style="text-align: center; font-size:8ch;;">My Account</h1>

<h3 style="text-align: center;">Recent Orders</h3>
<br>
<center>
	<table class="table-styles">
		<thead>
			<tr>
				<th>Order</th>
				<th>Date</th>
				<th>Status</th>
				<th>Payment Mode</th>
				<th>Total</th>
				<th></th>
			</tr>
		</thead>
		<tbody>
			<?php
			$sql = "SELECT * FROM orders where uid=$uid";
			$res = mysqli_query($conn, $sql);
			$count=1;
			while ($row = mysqli_fetch_assoc($res)) {
				?>
				<tr>
					<td>
						<?php echo $count++ ?>
					</td>
					<td>

						<?php echo $row['timestamp']; ?>
					</td>
					<td>

						<?php echo $row['orderstatus']; ?>
					</td>
					<td>

						<?php echo $row['paymentmode']; ?>
					</td>
					<td>
					&#8377;
						<?php echo $row['totalprice']; ?>
					</td>
					<td>
						<a href="view-order.php?id=<?php echo $row['id']; ?> ">View</a>
						<?php if ($row['orderstatus'] != 'Cancelled') { ?>
							| <a href="cancel-order.php?id=<?php echo $row['id']; ?> ">Cancel</a>
						<?php } ?>
					</td>
				</tr>
				<?php
			}
			?>
		</tbody>
	</table>
</center>

<br>
<br>
<br>

<div>
	<h3 class="head">My Address</h3>
	<p class="subhead">The following address will be used on the checkout page by default.</p>

	<div style="width: 60%;
			margin: 20px auto;
			padding: 20px; 
			border: 2px solid #333;
			border-radius: 8px; ">
		<div class="col-md-6">
			<h4>My Address <button><a href="edit-address.php">Edit</a></button></h4>
			<?php

			$csql = "SELECT * FROM user LEFT JOIN user_meta ON user.id=user_meta.uid WHERE user.id=$uid";
			$cres = mysqli_query($conn, $csql);
			if (mysqli_num_rows($cres) == 1) {
				$crow = mysqli_fetch_assoc($cres);
				?>
				<p>
					Name:
					<?php echo $crow['first'] . " ";
					echo $crow['first']; ?>
				</p>
				<p>
					Address-1:
					<?php echo $crow['address1'] . " "; ?>
				</p>
				<p>
					Address-2:
					<?php echo $crow['address2'] . " "; ?>
				</p>

				<p>
					City:
					<?php echo $crow['city'] . " "; ?>
				</p>
				<p>
					State:
					<?php echo $crow['state'] . " "; ?>
				</p>
				<p>
					Country:
					<?php echo $crow['country'] . " "; ?>
				</p>
				<p>
					Company:
					<?php echo $crow['company'] . " "; ?>
				</p>
				<p>
					ZIP Code:
					<?php echo $crow['zip'] . " "; ?>
				</p>
				<p>
					Phone:
					<?php echo $crow['mobile'] . " "; ?>
				</p>
				<p>
					Email:
					<?php echo $crow['email'] . " "; ?>
				</p>
			<?php } ?>
		</div>
	</div>



</div>

</div>
</div>
</div>
</div>
</section>

<?php include 'inc/footer.php'; ?>