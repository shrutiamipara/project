<link rel="icon" href="img/favicon.png" type="image/x-icon">
<title>TradeStationaryDirect</title>
<?php
ob_start();
session_start();
require_once('config/connect.php');

// include'inc/usernavbar.php';
// include'inc/header.php';

if (isset($_SESSION['customerid'])) {
	include 'inc/usernavbar.php';

} else {
	include 'inc/nav.php';
} ?>

<style>
	 body {
		background: linear-gradient(135deg,#ffcc99,#aaffa9);
		color: black; 

	}
	.imgp {
		height: 300px;
		width: 300px;
		transition: transform 0.3s ease;

	}
	.imgp:hover{
		transform: scale(1.1); /* Adjust the scale factor for the zoom effect */

	}
	
    /* Styling for product row */
    .product-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 20px; /* Adjust the margin between rows as needed */
    }

    /* Styling for each product item */
    .product-item {
        width: 30%; /* Adjust the width of each product item */
        border: 1px solid #ddd; /* Add border for separation, customize as needed */
        padding: 10px; /* Add padding for spacing within each item */
        box-sizing: border-box;
        border: 2px solid #3498db; /* Border color */
		align-items: center;

    }

    /* Styling for product image */
    .product-thumb img {
        max-width: 100%;
		width: 200px;
        height: 200px;
    }

    
    /* Styling for product overlay icons */
    .product-overlay span a {
        color: #fff; /*Icon color*/
        font-size: 20px;
        margin: 0 5px;
        text-decoration: none;
    }
	.icon{
            max-height: 10px;
            max-width: 10px;
        }
		.custom-button {
        display: inline-block;
        padding: 10px 20px;
        font-size: 16px;
        font-weight: bold;
        text-align: center;
        text-decoration: none;
        cursor: pointer;
        border: 2px solid #3498db; /* Border color */
        color: #3498db; /* Text color */
        background-color: #fff; /* Background color */
        border-radius: 5px; /* Rounded corners */
        transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease;
    }

    /* Button Hover State */
    .custom-button:hover {
        background-color: #3498db; /* Hover background color */
        color: #fff; /* Hover text color */
        border-color: #3498db; /* Hover border color */
    }
	.desc{
		font-size: 16px;
        color: #555; /* Text color */
        line-height: 1.5;
	}

	.price{
		font-size: 18px;
        font-weight: bold;
        color: #e74c3c; /* Price color */
        margin-bottom: 15px;
	}

	/* product name */
	.name{
		font-size: 24px;
        font-weight: bold;
        color: #333; /* Text color */
        margin-bottom: 10px;
	}
	.subhead{
		text-align: center;
		font-weight: bold;
		font-size:xx-large;
	}
   .head{
	text-align: center;
	font-weight: bolder;
	font-size: 80px;
}

@media screen and (max-width: 768px) {
        .product-item {
            width: 100%;
        }
    }

    @media screen and (max-width: 480px) {
        .imgp {
            height: 150px;
            width: 150px;
        }

        .product-thumb img {
            width: 100%;
            height: auto;
        }
    }

</style>
<!-- SHOP CONTENT -->
<div class="overlay">
<section id="content">
    <div class="content-blog">
        <div class="container">
            <div class="row">
                <div class="page_header text-center">
                    <h2 class="head">Shop</h2>
                    <p class="subhead">You can View & order products from here</p>
                </div>
                <div class="col-md-12">
                    
				<?php
if (isset($_GET['cid']) && !empty($_GET['cid'])) {
    $id = $_GET['cid'];
}

$pro_per_row = 3; // Define $pro_per_row here

$sql = "SELECT * FROM products WHERE cid={$id}";
$res = mysqli_query($conn, $sql);

// ... (rest of your code)

$counter = 0;
$pro_per_row=3;
// $total_pro=count($row);
$total_pro = mysqli_num_rows($res); // Define $total_pro here


while ($row = mysqli_fetch_assoc($res)) {
    if ($counter % $pro_per_row == 0) {
        echo '<div class="product-row">';
    }
    ?>
    <div class="product-item">
        <div class="product">
            <div class="product-thumb">
                <img class="imgp" src="admin/<?php echo $row['thumb']; ?>" class="img-responsive" alt="">

				<div class="name"><?php echo $row['name']?></div>

				<div class="desc"><?php //echo $row['des']; ?></div>
                                       
				<div class="price">
				&#8377;<?php echo $row['price'];?></div>
                <div class="product-overlay">
                    <span style="color:black;">
                        <a href="single.php?id=<?php echo $row['id']; ?>">
						<button class="custom-button">View</button>
						<!-- <img src="./img/wlist-black.png" class="icon"> -->
					</a>
                        <a href="addto_cart.php?id=<?php echo $row['id']; ?>">
						<!-- <img class="icon" src="img/cart-black.png">	 -->
						<button class="custom-button">Add to cart</button>
						</a>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <?php
    if ($counter % $pro_per_row == $pro_per_row - 1 || $counter == $total_pro - 1) {
        echo '</div>';
    }
    $counter++;
}
?>
<div class="clearfix"></div>
<!-- Pagination -->
<div class="page_nav">
    <?php
    // ... (rest of your code)
    ?>
</div>

                </div>
            </div>
        </div>
    </div>
</section>
</div>


<?php include 'inc/footer.php'; ?>