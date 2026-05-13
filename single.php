<link rel="icon" href="img/favicon.png" type="image/x-icon">
<title>TradeStationaryDirect</title>
<?php
ob_start();
session_start();
require_once('config/connect.php');
if (!isset($_SESSION['customer']) & empty($_SESSION['customer'])) {
	include 'inc/nav.php';

} else {
	include 'inc/usernavbar.php';
}


$uid = $_SESSION['customerid'];
?>
<style>
	body {
		/* background: linear-gradient(135deg, #4d8fc3, #7d388f); */
		background: linear-gradient(135deg,#ffcc99,#aaffa9);

	}

	input {
		height: 30px;
		width: auto;

	}

	label {
		font-weight: bolder;
	}

	button {
		display: inline-block;
		padding: 10px 20px;
		font-size: 16px;
		font-weight: bold;
		text-align: center;
		text-decoration: none;
		cursor: pointer;

		border: 2px solid #3498db;
		/* Border color */
		color: #3498db;
		/* Text color */
		background-color: #fff;
		/* Background color */
		border-radius: 5px;
		/* Rounded corners */
		transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease;
	}

	button:hover {
		background-color: #3498db;
		/* Hover background color */
		color: #fff;
		/* Hover text color */
		border-color: #3498db;
		/* Hover border color */
	}

	.name {
		font-size: 24px;
		font-weight: bold;
		color: #333;
		/* Text color */
		margin-bottom: 10px;
	}

	.head {
		text-align: center;
		font-weight: bolder;
		font-size: 60px;
	}

	.price {
		font-size: 18px;
		font-weight: bold;
		color: #e74c3c;
		/* Price color */
		margin-bottom: 15px;
	}

	.desc {
		font-size: 18px;
		color: #555;
		/* Text color */
		line-height: 1.5;
	}

	.input1 {
		padding: 10px;
		margin: 5px 0;
		border: 2px solid #333;
		border-radius: 5px;
		box-sizing: border-box;
		width: 100px;
		font-size: 16px;
	}

	input:hover,
	input:focus {
		border-color: #3498db;
		border-radius: 5px;
		/* Border color on hover or focus */
	}
	.pimage{
		display: block;
        width: 500px;
        height: auto;
        transition: transform 0.3s ease;
	}
	.pimage:hover{
		transform: scale(1.1); /* Adjust the scale factor for the zoom effect */

	}
	.image{
		display: block;
        width: 300px;
        height: 300px;
        transition: transform 0.3s ease;

	}
</style>
<?php
if (isset($_GET['id']) & !empty($_GET['id'])) {
	$id = $_GET['id'];
	$sql = "SELECT * FROM products where id=$id";
	$res = mysqli_query($conn, $sql);
	$row = mysqli_fetch_assoc($res);

}


if (isset($_POST) & !empty($_POST)) {
	$review = $_POST['review'];
	$sss = "INSERT INTO reviews(pid,uid,review) VALUES('$id','$uid','$review')";
	$rrr = mysqli_query($conn, $sss) or die(mysqli_error($conn));
	if ($rrr) {
		$smsg = "Review Submitted Successfully";
	} else {

		$fmsg = "Failed to Submit Review ";
	}

}
?>
<!-- SHOP CONTENT -->
<section id="content">
	<div class="content-blog">
		<div class="container">
			<div class="row">

				<h1 class="head">Shop</h1>






				<table>
					<tr>
						<td rowspan="5">

							<li><img src="admin/<?php echo $row['thumb']; ?>" class="image" alt="" /></li>
						</td>
						<td>





							<h2 class="name">

								<?php echo $row['name']; ?>
							</h2>
						</td>
					</tr>
					<tr>
						<td>
							<b class="price">
								&#8377;
								<?php echo $row['price']; ?> .00 Only
							</b>
						</td>
					<tr>
						<td>
							<p class="desc">
								<?php echo $row['des']; ?>
							</p>

						</td>
					</tr>
					<tr>
						<td>
							<form method="get" action="addto_cart.php">
								<div class="product-quantity">
									<span style="color:">Quantity:</span>
									<input type="hidden" name="id" value="<?php echo $row['id']; ?>">
									<input type="number" name="quant" placeholder="1" class="input1">

								</div>
								<div class="shop-btn-wrap " style="margin-bottom: 18px; margin-left: 65px; ">
									<button type="submit" class="button btn-small" value="Add to Cart">Add to
										Cart</button>
								</div>
							</form>
							<a href="addto_wishlist.php?id=<?php echo $row['id']; ?>" class="space20">
								<button style="margin-bottom: 18px; margin-left: 65px;">Add to Wishlist</button></a>

						</td>
					</tr>

				</table>
				<div class="space10"></div>
				<div class="p-price"></div>

				<div class="product-meta">
					<span>Categories:
						<?php
						$idd = $row['cid'];
						$sqlcat = "SELECT * FROM category where id= $idd ";
						$resu = mysqli_query($conn, $sqlcat);
						$r = mysqli_fetch_assoc($resu);
						?>
						<a href="index.php?id=<?php echo $r['id']; ?>">
							<?php echo $r['cname']; ?>
						</a>
					</span><br>

				</div>
			</div>
		</div>

		<!-- Tab panes -->
		<div style="height: auto;" class="">
			

			<div style="" class="tab-pane fade" id="mini-three">
				<div class="col-md-12">
					<?php
					$ssqqll = "SELECT * FROM reviews WHERE pid=$id ";
					$rreess = mysqli_query($conn, $ssqqll);
					$countt = mysqli_num_rows($rreess);
					?>
					<h4 class="uppercase space35">
						<?php echo $countt; ?> Reviews for
						<?php echo substr($row['name'], 0, 20) . "..."; ?>
					</h4>
					<ul class="comment-list">
						<?php

						$sqqq = " SELECT * FROM reviews LEFT JOIN user_meta ON reviews.uid=user_meta.uid where reviews.pid=$id ORDER BY reviews.id DESC";
						$srrr = mysqli_query($conn, $sqqq);
						while ($rrrow = mysqli_fetch_assoc($srrr)) {
							?>
							<li>
								<a class="pull-left" href="#"><img src="admin/<?php echo $row['thumb']; ?>"
										class="img-responsive" alt="" height="50" width="50" /></a>
								<div class="comment-meta">
									<a href="#">
										<?php echo $rrrow['first'] . " ";
										echo $rrrow['last']; ?>
									</a>
									<span>
										<em>
											<?php echo $rrrow['timestamp']; ?>
										</em>
									</span>
								</div>
								<div class="rating2">
									<span>&#9733;</span><span>&#9733;</span><span>&#9733;</span><span>&#9733;</span><span>&#9733;</span>
								</div>
								<p>
									<?php echo $rrrow['review']; ?>
								</p>
							</li>
							<?php
						}
						?>
					</ul>
					<?php
					$uid = $_SESSION['customerid'];
					$revsql = "SELECT * FROM reviews where pid=$id and uid=$uid";
					$revres = mysqli_query($conn, $revsql);
					$revcount = mysqli_num_rows($revres);
					if ($revcount >= 1) {
						echo "<h4 class='space20'>You have already reviewed this product , cann't review more than once !!</h4>";
					} else {
						?>
						<h4 class="uppercase space20">Add a review</h4>
						<form id="form" class="review-form" method="post">
							<?php
							$ssqq = " SELECT * FROM user LEFT JOIN user_meta ON user.id=user_meta.uid where user.id=$uid";
							$ssres = mysqli_query($conn, $ssqq);
							$ssrow = mysqli_fetch_assoc($ssres);
							?>
							<div class="row">
								<div class="col-md-6 space20">
									<input name="name" class="input-md form-control" placeholder="Name *" maxlength="100"
										required="" type="text" value="<?php echo $ssrow['first'] . " ";
										echo $ssrow['last']; ?> " disabled>
								</div>
								<div class="col-md-6 space20">
									<input name="email" class="input-md form-control" placeholder="Email *" maxlength="100"
										required="" type="email" value="<?php echo $ssrow['email']; ?>" disabled>
								</div>
							</div>
							<!-- 	<div class="space20">
											<span>Your Ratings</span>
											<div class="clearfix"></div>
											<div class="rating3">
												<span>&#9734;</span><span>&#9734;</span><span>&#9734;</span><span>&#9734;</span><span>&#9734;</span>
											</div>
											<div class="clearfix space20"></div>
										</div> -->
							<div class="space20">
								<textarea name="review" id="text" class="input-md form-control" rows="6"
									placeholder="Add review.." maxlength="400"></textarea>
							</div>
							<button type="submit" class="button btn-small">
								Submit Review
							</button>
						</form>
						<?php
					}

					?>
				</div>
				<div class="clearfix space30"></div>
			</div>
		</div>
	</div>
	<div class="space30"></div>
	<div class="related-products">
		<h4 class="heading">Related Products</h4>
		<hr>
		<div class="row">
			<div id="shop-mason" class="shop-mason-3col">

				<?php
				$s = "SELECT * FROM products where cid={$row['cid']} AND id !={$row['id']} ORDER BY rand() LIMIT 3";
				$rrr = mysqli_query($conn, $s);
				while ($f = mysqli_fetch_assoc($rrr)) {
					?>
					<div class="sm-item isotope-item">
						<div class="product">
							<div class="product-thumb">
								<img src="admin/<?php echo $f['thumb']; ?>" class="pimage" alt="">
								<div class="product-overlay">
									<span>
										<a href="single.php?id=<?php echo $f['id']; ?>" class="fa fa-link"></a>
										<a href="addto_cart.php?id=<?php echo $f['id']; ?>" class="fa fa-shopping-cart"></a>
									</span>
								</div>
							</div>
							<div class="rating">
								<span class="fa fa-star act"></span>
								<span class="fa fa-star act"></span>
								<span class="fa fa-star act"></span>
								<span class="fa fa-star act"></span>
								<span class="fa fa-star act"></span>
							</div>
							<h2 class="product-title"><a href="#">
									<?php echo $f['name']; ?>
								</a></h2>
							<div class="product-price">
								<?php echo $f['price']; ?>
							</div>
						</div>
					</div>
					<?php
				}
				?>
			</div>

		</div>
	</div>

	</div>
	</div>
	</div>
	</div>
</section>

<?php include 'inc/footer.php'; ?>