<?php 
    // based off of previous parameters being passed
    // this should be called by questionMonitor.js when all questions are completed
    
    // this code will be modified if it is determined that server side answer verification
    // is required T^T (i am so hoping not)

    // Note: ALL LESSONS SHOULD HAVE A DEFINED $lesson_id variable of type INT for this to work

    session_name("cub_quest");
	session_start();

    if (!empty($_SESSION["name"]) && !empty($_SESSION["current_lesson"])) { // logged in!
        require_once('../../pinclude/.secrets/dbConn.php');

        $stmt = $mysqli->prepare("SELECT id FROM Group240User WHERE username=?");
        $stmt->bind_param("s", $_SESSION["name"]);
        $stmt->execute();
        $stmt->bind_result($user_id);
        $stmt->fetch();
        $stmt->close();

        if(empty($user_id)) {
			// throw an error idk

            return;
		}

        $lessonNumber = (int) $_SESSION["current_lesson"];

        $stmt = $mysqli->prepare("INSERT INTO Group240LessonsCompleted (user_id, lesson_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $user_id, $lessonNumber);
        $stmt->execute();
        $stmt->close();
        echo json_encode(["success" => true, "user_id" => $user_id, "lesson_id" => $lesson_id]);
    } else {
        http_response_code(400);
        echo json_encode(["error" => "Missing session data", "session" => $_SESSION]);
    }
?>