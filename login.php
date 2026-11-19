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
?>



<!DOCTYPE html>
<html lang="en">
<?php 
    // copy the code (don't include this)
    
    // For initializing all CSS files
    // include this in place of the head section of each page
    // More specific CSS files can just be linked directly in the page itself

    $title = 'Login | Cub Quest';
    $level = './'; // how many directories down from index? ("../" or "./" or "../../" etc.)
    $stylesheets = '
    <link rel="stylesheet" href="css/login.css">'; // stylesheet for specific web page content when needed

    include("includes/initialization.php");
?>
<body>
    <?php 
        include("includes/site-header.php");
    ?>
	<form action = "<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
		<div>
			User Name:
			<input type="text" name="uname" size="30" />
		</div>
		<div>
			Password:
			<input type="password" name="pass" size="30" />
		</div>
		<div class="clearfix">
			<input type="reset" value="Reset Form" />
			<input type="submit" value="Enter Site" />
			<div>
			<input type="button" value="Register" onclick="window.location='register.php'" />
			</div>
		</div>	
	</form>
    <?php 
        include("includes/site-footer.php");
    ?>
</body>
</html>