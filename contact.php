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

    
        <h1 style="text-align: center;"> Contact Us</h1>
    
        <form action="process_contact_form.php" method="post" class="main">
            <label for="name">Your Name:</label>
            <input type="text" id="name" name="name" required>

            <label for="email">Your Email:</label>
            <input type="email" id="email" name="email" required>

            <label for="message">Your Message:</label>
            <textarea id="message" name="message" rows="4" required></textarea>

            <button type="submit">Send Message</button>
        </form>
    

</body>
</html>
