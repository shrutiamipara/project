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
<style>
	body {
		color: black;
		/* background: linear-gradient(135deg, #4d8fc3, #7d388f); */
		background: linear-gradient(135deg, #ffcc99, #aaffa9);

	}

	/* other*/
	<style>
    table {
        width: 100%;
        border-collapse: 2px solid white;
        margin-top: 20px;
    }

    th, td {
        padding: 12px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }

    th {
        background-color: black;
		color: white;
    }

    tr:hover {
        background-color: #f5f5f5;
    }

    td:nth-child(1) {
        max-width: 150px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    td:nth-child(5) {
        font-weight: bold;
    }



</style>


<!-- SHOP CONTENT -->
<section id="content">
	<div class="container">
		<div class="row">
			<div>
				<center>
					<h1>My Account</h1>
				</center>
			</div>

			<h3>Recent Orders</h3>
			<br>
			<table>
				<thead>
					<tr>
						<!-- <th>Product Name</th> -->
						<th>Quantity</th>
						<th>Price</th>
						<th>Oder Info </th>
						<th>Total Price</th>

					</tr>
				</thead>
				<tbody>
					<?php
					if (isset($_GET['id']) & !empty($_GET['id'])) {
						$id = $_GET['id'];
					} else {
						header('location:my-account.php');
					}
					$odrsql = "SELECT * FROM orders where uid=$uid and id=$id";
					$odrres = mysqli_query($conn, $odrsql);
					$odrrow = mysqli_fetch_assoc($odrres);
				$odritmsql = "SELECT * FROM orderitems 
             lEFT JOIN products ON orderitems.pid = products.id where orderid=$id";

			/*$odritmsql="SELECT orderitems.*, products.*, products.name AS product_name
FROM orderitems
LEFT JOIN products ON orderitems.pid = products.id
WHERE orderid = $id;";*/

					//  echo $odritmsql="SELECT * FROM orderitems where orderid=$id";
					$odritmres = mysqli_query($conn, $odritmsql);
					while ($odritmrow = mysqli_fetch_assoc($odritmres)) {
						?>
						<tr>
							 <!-- <td>
								<?php //echo substr($odritmrow['product_name'], 0, 15); ?>
							</td>  -->
							<td>

								<?php echo $odritmrow['pquantity']; ?>
							</td>
							<td>

								<?php echo $odritmrow['productprice']; ?>
							</td>
							<td>
							</td>
							<td>

								<?php echo $odritmrow['productprice'] * $odritmrow['pquantity']; ?>
								<!-- <?php echo $odritmrow['totalprice']; ?>	 -->
							</td>

						</tr>
						<?php
					}
					?>
					<tr>
						<!-- <td></td> -->
						<td></td>
						<td></td>
						<td>Order Total </td>
						<td>
							<?php echo $odrrow['totalprice']; ?>
						</td>
					</tr>
					<tr>
						<!-- <td></td> -->
						<td></td>
						<td></td>
						<td>Order Status </td>
						<td>
							<?php echo $odrrow['orderstatus']; ?>
						</td>
					</tr>
					<tr>
						<!-- <td></td> -->
						<td></td>
						<td></td>
						<td>Order Placed ON </td>
						<td>
							<?php echo $odrrow['timestamp']; ?>
						</td>
					</tr>
				</tbody>
			</table>

			<br>
			<br>
			<br>

			<div>
				<h3>My Addresses</h3>
				<p>The following addresses will be used on the checkout page by default.</p>

				<div class="row">
					<div>
						<h4>My Address <a href="edit-address.php">Edit</a></h4>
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