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

		font-family: Arial, Helvetica, sans-serif;

		/* background: linear-gradient(135deg, #1a3d5e, #4a0c3e); */
		background: linear-gradient(135deg,#ffcc99,#aaffa9);


	}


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
		font-size: 30px;
	}

	section {
		margin-bottom: 300px;
	}
</style>

<!-- SHOP CONTENT -->
<section>
	<div>
		<div>
			<div>
				<div>
					<h2>My Wishlist</h2>
				</div>
				<div>

					<h3>Recent Wishlist</h3>
					<br>
					<table class="table-styles">
						<thead>
							<tr>
								<th>SL</th>
								<th>Item</th>
								<th>Price</th>
								<th>Date</th>
								<th>Action</th>

							</tr>
						</thead>
						<tbody>
							<?php
							$wishsql = "SELECT * FROM products Left join wishlist ON products.id=wishlist.pid where uid=$uid";
							$wishres = mysqli_query($conn, $wishsql);
							$sl = 0;
							while ($wishrow = mysqli_fetch_assoc($wishres)) {
								$sl++;
								?>
								<tr>
									<td>
										<?php echo $sl; ?>
									</td>
									<td>
										<a href="single.php?id=<?php echo $wishrow['pid']; ?>">
											<?php echo substr($wishrow['name'], 0, 20) . "..."; ?>
										</a>
									</td>
									<td>

										<?php echo $wishrow['price']; ?>
									</td>
									<td>

										<?php echo $wishrow['timestamp']; ?>
									</td>
									<td>
									<a href="remove_from_wishlist.php?remove_from_wishlist=<?php echo $wishrow['pid']; ?>"
   style="display: inline-block; padding: 8px 12px; background-color: #e74c3c; color: #fff; text-decoration: none; border-radius: 3px;">Remove from Wishlist</a>


									</td>
								</tr>
								<?php
							}
							?>
						</tbody>
					</table>

					<br>
					<br>
					<br>



				</div>
			</div>
		</div>
	</div>
</section>

<?php include 'inc/footer.php'; ?>