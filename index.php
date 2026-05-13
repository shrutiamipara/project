<?php
        ob_start();
        session_start();

        require_once('config/connect.php');
        ?>
<!DOCTYPE html>
<html lang="en">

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
       
        .product-container {
            display: flex;
            overflow-x: hidden;
            overflow-x: auto;
            /* Enable horizontal scrolling */

            /* Enable horizontal scrolling if needed */
            color: black;

        }

        .product {
            width: 200px;
            margin: 20px;
            text-align: center;
            border: 2px solid none;
            /* Border style and color */
            padding: 5px;
            /* width: 25%; */
            box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2);

        }

        .rating {
            color: orange;
        }

        .product img {
            width: 100%;
            height: 300px;
            object-fit: cover;
            /* Ensure image covers the entire area without distortion */
            transition: transform 0.3s ease-in-out;
            /* Smooth hover transition */
        }

        .product img:hover {
            transform: scale(1.05);
            /* Subtle zoom-in effect on hover */
        }

        .icon {
            max-height: 30px;
            max-width: 30px;
        }
    </style>

</head>

<body style="
            background: linear-gradient(135deg,#ffcc99,#aaffa9);
">




    <!--
    - NOTIFICATION TOAST
  -->

    <div class="notification-toast" data-toast>

        <button class="toast-close-btn" data-toast-close>
            <ion-icon name="close-outline"></ion-icon>
        </button>

        <div class="toast-banner">
            <img src="./img/banner3.jpeg" alt="" width="80" height="70">
        </div>

        <div class="toast-detail">

            <p class="toast-message">
                Someone in TSD just bought
            </p>

            <p class="toast-title">
                200 Notebooks
            </p>

            <p class="toast-meta">
                <time datetime="PT2M">2 Minutes</time> ago
            </p>

        </div>

    </div>





    <!--
    - HEADER
  -->

    <header>

        <div class="header-top">

            <div class="container">

                <ul class="header-social-container">

                    <li>
                        <a href="#" class="social-link">
                            <ion-icon name="logo-facebook"></ion-icon>
                        </a>
                    </li>

                    <li>
                        <a href="#" class="social-link">
                            <ion-icon name="logo-twitter"></ion-icon>
                        </a>
                    </li>

                    <li>
                        <a href="#" class="social-link">
                            <ion-icon name="logo-instagram"></ion-icon>
                        </a>
                    </li>

                    <li>
                        <a href="#" class="social-link">
                            <ion-icon name="logo-linkedin"></ion-icon>
                        </a>
                    </li>

                </ul>

                <div class="header-alert-news">
                    <p>
                        <b>Free Shipping</b>
                        This Week Order Over - Rs.6000
                    </p>
                </div>


            </div>

        </div>
       <?php if (isset($_SESSION['customerid'])) {
            include 'inc/usernavbar.php';

        } else {
            include 'inc/nav.php';
        } ?>



    </header>





    <!--
    - MAIN
  -->

    <main>

        <!--
      - BANNER
    -->

        <div class="banner" style="margin-top : 30px">

            <div class="container">

                <div class="slider-container has-scrollbar">

                    <div class="slider-item">

                        <img src="./img/banner.jpeg" alt="women's latest fashion sale" class="banner-img">

                        <div class="banner-content">

                            <p class="banner-subtitle">Trending item</p>

                            <h2 class="banner-title">Latest Stationaries sale</h2>

                            <p class="banner-text">
                                starting at &#8377; <b>20</b>.00 only
                            </p>



                        </div>

                    </div>

                    <div class="slider-item">

                        <img src="./img/banner2.jpeg" alt="modern sunglasses" class="banner-img">

                        <div class="banner-content">

                            <p class="banner-subtitle">Trending Colors</p>

                            <h2 class="banner-title">Special colors for art</h2>

                            <p class="banner-text">
                                starting at &#8377; <b>50</b>.00
                            </p>


                        </div>

                    </div>

                    <div class="slider-item">

                        <img src="./img/banner3.jpeg" alt="new fashion summer sale" class="banner-img">

                        <div class="banner-content">

                            <p class="banner-subtitle">Sale Offer</p>

                            <h2 class="banner-title">New Book Season sale</h2>

                            <p class="banner-text">
                                starting at &#8377; <b>49</b>.99
                            </p>



                        </div>

                    </div>

                </div>

            </div>

        </div>

        <?php
        $items_per_page = 20; // Number of products per page
        
        // Get the current page number from the URL
        $current_page = isset($_GET['page']) ? $_GET['page'] : 1;

        // Calculate the offset for the SQL query
        $offset = ($current_page - 1) * $items_per_page;

        // Retrieve product data with pagination
        $sql = "SELECT * FROM products LIMIT $offset, $items_per_page";
        $result = $conn->query($sql);

        $total_products_sql = "SELECT COUNT(*) as total FROM products";
        $total_products_result = $conn->query($total_products_sql);
        $total_products_row = $total_products_result->fetch_assoc();
        $total_products = $total_products_row['total'];

        $items_per_page = 10; // Change this value based on how many products you want to display per page
        $total_pages = ceil($total_products / $items_per_page);

        // Fetch product data
        $products = [];
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }



        ?>





        <!--
      - PRODUCT
    -->

        <div class="product-container">

            <div class="container">




                <!--
            - PRODUCT GRID
         -->

                <!-- PRODUCT GRID -->
                <div class="product-main">
                    <h2 class="title">New Products</h2>

                    <?php $count = 0; ?>
                    <?php foreach ($products as $index => $product): ?>
                        <?php if ($count % 4 === 0): ?>
                            <div class="product-container">
                            <?php endif; ?>

                            <div class="product">
                                <div>
                                    <img src="admin/<?php echo $product['thumb']; ?>" alt="<?php echo $product['name']; ?>">
                                    <div class="product-overlay">
                                        <span style="color: #fff;">
                                            <a href="single.php?id=<?php echo $product['id']; ?>"> <img class="icon"
                                                    src="img/cart-black.png">
                                            </a>
                                            <a href="addto_wishlist.php?id=<?php echo $product['id']; ?>"> <img class="icon"
                                                    src="img/wlist-black.png"> </a>
                                        </span>
                                    </div>
                                    <h3>
                                        <?php echo $product['name']; ?>
                                        <br>
                                        &#8377;
                                        <?php echo $product['price']; ?>

                                        <div class="rating">
                                            <span class="fa fa-star act"></span>
                                            <span class="fa fa-star act"></span>
                                            <span class="fa fa-star act"></span>
                                            <span class="fa fa-star act"></span>
                                            <span class="fa fa-star act"></span>
                                        </div>
                                    </h3>

                                </div>
                                <!-- Your existing product HTML code here -->
                            </div>

                            <?php
                            $count++;
                            if ($count % 4 === 0 || $index === count($products) - 1): ?>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>


                <!-- 00000000000000000000000000000000000000000 -->




                <!-- </div> -->


            </div>
        </div>





        <!--
      - TESTIMONIALS, CTA & SERVICE
    -->

        <div>

            <div class="container">

                <div class="testimonials-box">

                    <!--
            - TESTIMONIALS
          -->

                    <div class="testimonial">

                        <h2 class="title">TradeStationayDirect</h2>

                        <div class="testimonial-card">

                            <img src="./img/favicon.png" alt="alan doe" class="testimonial-banner" width="80"
                                height="80">

                            <p class="testimonial-name">TradeStationaryDirect</p>

                            <p class="testimonial-title">The Stationary Shop</p>

                            <img src="./assets/images/icons/quotes.svg" alt="quotation" class="quotation-img"
                                width="26">

                            <p class="testimonial-desc">
                                All your office,study and business regarding stationary at one place....
                            </p>

                        </div>

                    </div>



                    <!--
            - CTA
          -->

                    <div class="cta-container">

                        <img src="./img/slide.jpg" alt="summer collection" class="cta-banner">

                        <a href="#" class="cta-content">

                            <p class="discount">25% Discount</p>

                            <h2 class="cta-title">Student collection</h2>

                            <p class="cta-text">Starting @ 10</p>

                            <button class="cta-btn">Shop now</button>

                        </a>

                    </div>



                    <!--
            - SERVICE
          -->

                    <div class="service">

                        <h2 class="title">Our Services</h2>

                        <div class="service-container">

                            <a href="#" class="service-item">

                                <div class="service-icon">
                                    <ion-icon name="boat-outline"></ion-icon>
                                </div>

                                <div class="service-content">

                                    <h3 class="service-title">Worldwide Stationary</h3>
                                    <p class="service-desc">For Order Over Rs.10000</p>

                                </div>

                            </a>

                            <a href="#" class="service-item">

                                <div class="service-icon">
                                    <ion-icon name="rocket-outline"></ion-icon>
                                </div>

                                <div class="service-content">

                                    <h3 class="service-title">Next Day delivery</h3>
                                    <p class="service-desc"> Gujrat's Orders Only</p>

                                </div>

                            </a>

                            <a href="#" class="service-item">

                                <div class="service-icon">
                                    <ion-icon name="call-outline"></ion-icon>
                                </div>

                                <div class="service-content">

                                    <h3 class="service-title">Best Online Support</h3>
                                    <p class="service-desc">Hours: 8AM - 11PM</p>

                                </div>

                            </a>

                            <a href="#" class="service-item">

                                <div class="service-icon">
                                    <ion-icon name="arrow-undo-outline"></ion-icon>
                                </div>

                                <div class="service-content">

                                    <h3 class="service-title">Return Policy</h3>
                                    <p class="service-desc">Easy & Free Return</p>

                                </div>

                            </a>

                            <a href="#" class="service-item">

                                <div class="service-icon">
                                    <ion-icon name="ticket-outline"></ion-icon>
                                </div>

                                <div class="service-content">

                                    <h3 class="service-title">30% money back</h3>
                                    <p class="service-desc">For Order Over Rs.10000.00</p>

                                </div>

                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </div>





        <!--
      - BLOG
    -->

    </main>

    <!--
    - FOOTER
  -->
    <?php
    include('inc/footer.php'); ?>

    <footer>



        <div class="footer-bottom">

            <div class="container">

                <img src="./assets/images/payment.png" alt="payment method" class="payment-img">

                <p class="copyright">
                    Copyright &copy; <a href="#">TradeStationaryDirect</a> all rights reserved.
                </p>

            </div>

        </div>

    </footer>







    <!--
    - custom js link
  -->
    <script src="./assets/js/script.js"></script>

    <!--
    - ionicon link
  -->
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>

</body>

</html>