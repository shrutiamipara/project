<link rel="icon" href="img/favicon.png" type="image/x-icon">
<title>TradeStationaryDirect</title>
<?php
ob_start();
session_start();

require_once('config/connect.php');
if (isset($_SESSION['customerid'])) {
    include 'inc/usernavbar.php';

} else {
    include 'inc/nav.php';
} ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
		    /* background: linear-gradient(135deg, #4d8fc3, #7d388f); */
            background: linear-gradient(135deg,#ffcc99,#aaffa9);


        }

       
        .main {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background-color: white;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        label {
            display: block;
            margin-bottom: 8px;
        }

        input,
        textarea {
            width: 100%;
            padding: 8px;
            margin-bottom: 16px;
            box-sizing: border-box;
        }

        button {
            background-color: #333;
            color: white;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
        }
    </style>
</head>
<body>

    <center>
       <h2> <br><br><br>We are a dedicated trade stationery management shop<br> specializing in efficiently supplying and controlling office supplies for businesses. <br>Our expert team manages the entire process,<br> from quality checks to timely delivery, ensuring you receive only the best products and have a streamlined, efficient supply chain.<br> We are committed to providing value by offering a wide range of high-quality stationery and<br> office essentials tailored to meet the needs of your organization, saving you time and money. 
       	</h2>
       	<h1><u>our services and commitment</u></h1><br>
<h3>1.Expert management<br> 
2.Quality assurance<br>
3.Efficient delivery<br>
4.Value for money<br>
5.Tailored solutions<br></h3>
</h4><center>
        </form>
    

</body>
</html>
