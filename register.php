<?php

    $title = 'Register | Cub Quest';
    $level = './'; // how many directories down from index? ("../" or "./" or "../../" etc.)
    $stylesheets = '
    <link rel="stylesheet" href="css/register.css">'; // stylesheet for specific web page content when needed

	if(!empty($_POST["uname"]) && !empty($_POST["pass"]) && !empty($_POST['pass2']) && passMatch()){
		require_once("../pinclude/.secrets/dbConn.php");

		$stmt = $mysqli->prepare("INSERT INTO Group240User (username, p_hash) VALUES (?, ?)");
		$stmt->bind_param("ss", $_POST["uname"], password_hash($_POST["pass"], PASSWORD_DEFAULT));
		
		$stmt->execute();
		//$stmt->bind_result($res);
		header("Location: login.php");
	}


	function passMatch(){
		if(strcmp($_POST['pass'],$_POST['pass2'])==0){
			return true;
		}else{
			return false;
		}
	}
?>
<!DOCTYPE html>
<html lang="en">
<?php // put this in place of the <head> tag
    include("includes/initialization.php");
?>
<body>
    <?php // put this in place of the header
        include("includes/site-header.php")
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
		<div>
			Password (again):
			<input type="password" name="pass2" size="30" />
		</div>
		<div class="clearfix">
			<input type="reset" value="Reset Form" />
			<input type="submit" value="Submit Form" />
		</div>	
	</form>

    <a href="login.php">Return to Login</a>

    <?php  // put this in place of the footer
        include("includes/site-footer.php");
    ?>
</body>
</html>
