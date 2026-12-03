<?php 
    // login page
	session_name("cub_quest");
	session_start();

	$alert = "";

	// echo($_SESSION['name']." ".$_POST['logout']);

	if(!empty($_POST['logout'])) {
		// echo("hit");
		if (isset($_SESSION['name'])) {
			
			$_SESSION = [];
			session_destroy();
			session_start();
			$alert = "<script>alert('You have been successfully logged out!')</script>";
		} else {
			$alert = "<script>alert('You are currently not logged in!')</script>";
		}
	}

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
			header("Location: introductionTest.php");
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
					Login to save your Lesson Progress and gain access to the Playground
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
				
				<br>
				<br>

				<input class="submit-button" type="submit" name="logout" value="Log Out" />
			</div>	
		</form>
	</main>
    <?php 
        include("includes/site-footer.php");
		if (!empty($alert)) {
			echo($alert);
		}
    ?>
</body>
</html>