<?php
    // classes:
    // #sidebar — Main sidebar container for navigating topics and lessons.
	// .sidebar-toggle — Button that opens or collapses the sidebar.
	// .sidebar-menu — Contains the list of topics and lessons.
	// .sidebar-topic — Represents a main UNIX topic category.
	// .sidebar-subtopic — Represents an individual lesson within a topic.
	// .sidebar-quiz-link — Directs users to a topic's quiz.

    if (session_status() === PHP_SESSION_NONE) {
        session_name("cub_quest");
	    session_start();
    }

    if (!empty($_SESSION['name'])) {
		require_once($level.'../pinclude/.secrets/dbConn.php');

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
?>

<nav id="sidebar">
    <button type="button" class="sidebar-toggle" id="sidebar-toggle" onclick="expandAndRetract()">></button>
    <ol class="sidebar-menu" id="sidebar-menu">
        <li class="sidebar-topic"><h3>Networking</h3></li>
        <li class="sidebar-subtopic"><a href="<?php echo($level); ?>lesson101.php">Secure Shell Remote Login</a></li>
        <li class="sidebar-subtopic"><a href="<?php echo($level); ?>lesson102.php">Secure Copy File Transfer</a></li>
        <li class="sidebar-quiz-link"><a href="<?php echo($level); ?>networking_quiz.php">Take Quiz!</a></li>
        <li class="sidebar-topic"><a href="<?php echo($level); ?>topics.php" id="l100" completed="false">Networking</a></li>
        <li class="sidebar-subtopic"><a href="<?php echo($level); ?>lessons/lesson101.php" id="l101" completed="false">Secure Shell Remote Login</a></li>
        <li class="sidebar-subtopic"><a href="<?php echo($level); ?>lessons/lesson102.php"  id="l102" completed="false">Secure Copy File Transfer</a></li>
        <li class="sidebar-quiz-link"><a href="<?php echo($level); ?>lessons/networking_quiz.php" id="l199" completed="false">Take Quiz!</a></li>
        <hr>

        <li class="sidebar-topic"><a href="<?php echo($level); ?>topics.php" id="l200" completed="false">Paths</a></li>
        <li class="sidebar-subtopic"><a href="<?php echo($level); ?>lessons/lesson201.php" id="l201" completed="false">Absolute and Relative Paths</a></li>
        <li class="sidebar-quiz-link"><a href="<?php echo($level); ?>lessons/paths_quiz.php" id="l299" completed="false">Take Quiz!</a></li>
        <hr>

        <li class="sidebar-topic"><a href="<?php echo($level); ?>topics.php" id="l300" completed="false">Basic Commands</a></li>
        <li class="sidebar-subtopic"><a href="<?php echo($level); ?>lessons/lesson301.php" id="l301" completed="false">Navigating Directories</a></li>
        <li class="sidebar-subtopic"><a href="<?php echo($level); ?>lessons/lesson302.php" id="l302" completed="false">Listing Directory Contents</a></li>
        <li class="sidebar-subtopic"><a href="<?php echo($level); ?>lessons/lesson303.php" id="l303" completed="false">Printing Working Directory</a></li>
        <li class="sidebar-subtopic"><a href="<?php echo($level); ?>lessons/lesson304.php" id="l304" completed="false">Creating Directories</a></li>
        <li class="sidebar-subtopic"><a href="<?php echo($level); ?>lessons/lesson305.php" id="l305" completed="false">Removing Files and Directories</a></li>
        <li class="sidebar-quiz-link"><a href="<?php echo($level); ?>lessons/basic_commands_quiz.php" id="l399" completed="false">Take Quiz!</a></li>
        <hr>

        <li class="sidebar-topic"><a href="<?php echo($level); ?>topics.php"  id="l400" completed="false">Text Processing</a></li>
        <li class="sidebar-subtopic"><a href="<?php echo($level); ?>lessons/lesson401.php" id="l401" completed="false">Viewing File Contents</a></li>
        <li class="sidebar-subtopic"><a href="<?php echo($level); ?>lessons/lesson402.php" id="l402" completed="false">Searching Text Patterns</a></li>
        <li class="sidebar-subtopic"><a href="<?php echo($level); ?>lessons/lesson403.php" id="l403" completed="false">Editing files with Nano</a></li>
        <li class="sidebar-subtopic"><a href="<?php echo($level); ?>lessons/lesson404.php" id="l404" completed="false">Advanced Editing with Vim</a></li>
        <li class="sidebar-quiz-link"><a href="<?php echo($level); ?>lessons/processing_quiz.php" id="l499" completed="false">Take Quiz!</a></li>
        <hr>

        <li class="sidebar-topic"><a href="<?php echo($level); ?>topics.php" id="l500" completed="false">File Permissions</a></li>
        <li class="sidebar-subtopic"><a href="<?php echo($level); ?>lessons/lesson501.php" id="l501" completed="false">Changing File Permissions</a></li>
        <li class="sidebar-subtopic"><a href="<?php echo($level); ?>lessons/lesson502.php" id="l502" completed="false">Changing File Ownership</a></li>
        <li class="sidebar-quiz-link"><a href="<?php echo($level); ?>lessons/file_permissions_quiz.php" id="l599" completed="false">Take Quiz!</a></li>
    </ol>
    <script>
        const completedLessons = <?php echo(json_encode($completed_lessons)); ?>;
    </script>
    <script src="<?php echo($level); ?>js/lessonsListInitializer.js"></script>
</nav>