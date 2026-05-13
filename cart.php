<link rel="icon" href="img/favicon.png" type="image/x-icon">
<title>TradeStationaryDirect</title>
<?php
session_start();
require_once('config/connect.php');
// include'inc/header.php';
include 'inc/usernavbar.php';
// $cart = $_SESSION['cart'];

if (isset($_SESSION['cart']) && (is_array($_SESSION['cart']) || is_object($_SESSION['cart']))) {
	$cart = $_SESSION['cart'];
}
?>
<style>
	body {

		font-family: Arial, Helvetica, sans-serif;
		color: black;
		background: linear-gradient(135deg,#ffcc99,#aaffa9);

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



	}

	section {
		margin-bottom: 300px;
	}
	h2{
		text-align: center;
		font-size: 30px;
	}
</style>


<body>
	<!-- SHOP CONTENT -->
	<section>
		<div class="content-blog">
			<div class="container">

				<h2>Shopping  Cart</h2>
				<p>Get the best Products</p>

				<table border="1" class="table-styles">
					<thead>
						<tr>
							<th>cancel</th>
							<th>image</th>
							<th>Product</th>
							<th>Price</th>
							<th>Quantity</th>
							<th>Total</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$total = 0;
						if (!empty($cart)) {
                            foreach ($cart as $key => $value) {
                                $sql = "SELECT * FROM products where id = $key";
                                $res = mysqli_query($conn, $sql);
                                $row = mysqli_fetch_assoc($res);

                                // rest of your table row content
                            
                        
                        ?>
								
								<tr>
									<td>
										<a class="remove" href="cart_delete.php?id=<?php echo $key; ?>">
										<i
												class="fa fa-times"></i>
											</a>
									</td>
									<td>
										<a href="#"><img src="admin/<?php echo $row['thumb']; ?>" alt="" height="90"
												width="90"></a>
									</td>
									<td style="text-align: left;max-width: 200px;">
										<a href="single.php?id=<?php echo $row['id']; ?>" target="_blank">
											<?php echo substr($row['name'], 0, 30) . "..."; ?>
										</a>
									</td>
									<td>
										<span class="amount">Rs.
											<?php echo $row['price']; ?>
										</span>
									</td>
									<td>
										<div class="quantity">
											<?php echo $value['quantity']; ?>
										</div>
									</td>
									<td>
										<span class="amount">
											<?php echo $row['price'] * $value['quantity'];

											?>
										</span>
									</td>
								</tr>
								<?php
								$total = $total + ($row['price'] * $value['quantity']);
							}
						}
						?>
						<tr>
							<td colspan="6" class="actions">
								<div class="col-md-6">
									<!-- <div class="coupon">
									<label>Coupon:</label><br>
									<input placeholder="Coupon code" type="text"> <button type="submit">Apply</button>
								</div> -->
								</div>
								<div class="col-md-6">
									<div class="cart-btn">
										<a href="checkout.php" class="button btn-md">Checkout</a>

									</div>
								</div>
							</td>
						</tr>
					</tbody>
				</table>

				<div class="cart_totals">
					<div class="col-md-6 push-md-6 no-padding">
						<h4 class="heading">Cart Totals</h4>
						<table class="table table-bordered col-md-6">
							<tbody>
								<tr>
									<th>Cart Subtotal</th>
									<td><span class="amount">Rs.
											<?php echo $total; ?>.00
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
									<td><strong><span class="amount">Rs.
												<?php echo $total; ?>.00
											</span></strong> </td>
									<?php $_SESSION['totalamout'] = $total; ?>
								</tr>
							</tbody>
						</table>
					</div>
				</div>

			</div>
		</div>
		</div>
		</div>
	</section>
</body>

<?php include 'inc/footer.php'; ?>