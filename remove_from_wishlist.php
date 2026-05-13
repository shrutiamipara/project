<?php
ob_start();

session_start();
require_once('config/connect.php');

if (isset($_GET['remove_from_wishlist'])) {
    $pid = $_GET['remove_from_wishlist'];
    $uid = $_SESSION['customerid'];

    $delete = "DELETE FROM wishlist WHERE uid = '$uid' AND pid = '$pid'";
    $result = mysqli_query($conn, $delete);

    if ($result) {
	header('location:wishlist.php');

    } else {
        echo "error";
	header('location:wishlist.php');
    
    }
}
?>