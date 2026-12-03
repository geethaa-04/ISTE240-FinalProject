<?php 
    // login page
	session_name("cub_quest");
	session_start();

    if (!empty($_POST['uname']) && !empty($_POST['pass'])) {
		require_once('../pinclude/.secrets/dbConn.php');

		$stmt=$mysqli->prepare("SELECT p_hash FROM Group240User WHERE username=?");
		$stmt->bind_param("s", $_POST["uname"]);
		$stmt->execute();
		$stmt->bind_result($res);
		$stmt->fetch();

		if(!empty($res) && password_verify($_POST["pass"], $res)) {
			$_SESSION["login"] = true;
			$_SESSION["name"] = $_POST["uname"];
			header("Location: php/lesson-list-test.php");
		}
	}

	$title = 'Login | Cub Quest';
    $level = './'; // how many directories down from index? ("../" or "./" or "../../" etc.)
    $stylesheets = '
    <link rel="stylesheet" href="css/login.css">'; // stylesheet for specific web page content when needed
?>



<!DOCTYPE html>
<html lang="en">
<?php 
    include("includes/initialization.php");
?>
<body>
    <?php 
        include("includes/site-header.php");
    ?>

	<?php include("includes/site-nav.php"); ?>

	<main>
		<h1>
			Login to Cub Quest
		</h1>
		<form class="login-form" action = "<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
			<div>
				<p>
					Allows saving of lesson progress and changes to your personal Playground Terminal
				</p>
				<hr> <br>
			</div>
			<div>
				User Name <br>
				<input type="text" name="uname" size="30" />
			</div>
			<div>
				Password <br>
				<input type="password" name="pass" size="30" />
			</div>
			<div class="clearfix">
				<input class="submit-button" type="reset" value="Reset" />
				<input class="submit-button" type="submit" value="Enter Site" />
				<br>
				<br>

				<input class="submit-button" type="button" value="Register" onclick="window.location='register.php'" />
				
			</div>	
		</form>
	</main>
    <?php 
        include("includes/site-footer.php");
    ?>
</body>
</html>