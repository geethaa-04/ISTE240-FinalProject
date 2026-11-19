<?php 
    // testing marking of lessons done
    session_name("cub_quest");
	session_start();

    if (!empty($_SESSION['name'])) {
		require_once('../../pinclude/.secrets/dbConn.php');

		$stmt = $mysqli->prepare("SELECT id FROM Group240User WHERE username=?");
        $stmt->bind_param("s", $_SESSION["name"]);
        $stmt->execute();
        $stmt->bind_result($user_id);
        $stmt->fetch();
        $stmt->close();

        if (empty($user_id)) {
			// throw an error idk

            return;
		}

        $stmt = $mysqli->prepare("SELECT lesson_id FROM Group240LessonsCompleted WHERE user_id=$user_id");
        $stmt->execute();
        $stmt->bind_result($lesson_id);
        
        if (empty($user_id)) {
            // throw an error again or smth

            return;
        }

        $completed_lessons = [];
        while($stmt->fetch()) {
            // echo("fetching! ".$lesson_id);
            $completed_lessons[] = "l".$lesson_id;
        }
        $stmt->close(); // done with db

        // echo '<pre>';
        // print_r($completed_lessons);
        // echo '</pre>';

	} else {
        echo("no session name!");
    }

    $title = 'Change the variable $title!';
    $level = '../'; // how many directories down from index? ("../" or "./" or "../../" etc.)
    $stylesheets = ''; // stylesheet for specific web page content when needed
?>


<!DOCTYPE html>
<html>
    <?php include("../includes/initialization.php"); ?>
    <body>
        <?php include("../includes/site-header.php") ?>
        <ul>
            <li><a href="./lesson-question-test.php" id="l1" completed="false">Lesson 1</a></li>
            <li><a href="" id="l2" completed="false">Lesson 2</a></li>
        </ul>
        <?php include("../includes/site-footer.php") ?>
    </body>
    <script>
        const completedLessons = <?php echo(json_encode($completed_lessons)); ?>;
    </script>
    <script src="../js/lessonsListInitializer.js"></script>
</html>
