<link rel="icon" href="img/favicon.png" type="image/x-icon">
<title>TradeStationaryDirect</title>
<?php
session_start();
// include 'inc/header.php';
require_once('config/connect.php');
include 'inc/nav.php';
?>

<style>
	body {
		
		/* background: linear-gradient(135deg, #4d8fc3, #7d388f); */
		background: linear-gradient(135deg,#ffcc99,#aaffa9);
}
	.main {
            max-width: 500px;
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

<h1 style="text-align: center; font-size:11ch;">Login</h1>
<div class="main">
<h3 style="text-align: center;">I'm a Returning Customer</h3>
<div style="margin-bottom: 40px;"></div>

<?php
if (isset($_GET['message']) && $_GET['message'] == 1) {
	?>
	<div style="color: #721c24; background-color: #f8d7da; border-color: #f5c6cb; padding: 10px;">
		<?php echo "Invalid Login Credential"; ?>
	</div>
<?php } ?>

<form style="margin-top: 20px;" method="post" action="loginprocess.php">
	<table border="0" align="center">
		<tr>
			<td style="margin-top: 20px;">
				<label>Username or E-mail Address</label>
			</td>
			<td style="margin-top: 20px;">
				<input type="text" name="email" value="" style="width:120%; padding: 10px;">
			</td></tr>
		<tr>
			<td style="margin-top: 20px;">
				<label>Password</label>
			</td>
			<td style="margin-top: 20px;">
				<input type="password" name="password" value="" style="width:120%; padding: 10px;">
			</td></tr>
		<tr>
			<td style="margin-top: 20px;">
				<span style="font-size: 14px;">Don't have an account? </span>
			</td>
			<td style="margin-top: 20px;">
				<a href="register.php" style="color:blue;">Register</a>
			</td>
		</tr>
		<tr>
			<td>
			</td>
			<td style="margin-top: 20px;">
				<button type="submit">Login</button>
			</td>/tr>
		</div></table>
</form>
</div>

<?php include 'inc/footer.php'; ?>