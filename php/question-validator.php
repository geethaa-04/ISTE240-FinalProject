<?php 
    header('Content-Type: application/json'); // set php to use json gahhhhhh hhhhhhhh hhh h h hh h h h h
    
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
        session_name("cub_quest");
        session_start();

        require_once('../../pinclude/.secrets/dbConn.php');

        if ( isset($_POST['lessonNumber']) ) {
            $lessonNumber = (int) $_POST['lessonNumber'];
        }
        $tableName = "Group240Lesson".$lessonNumber;

        $correct = [];

        $stmt = $mysqli->prepare("SELECT (Answer) FROM $tableName WHERE QuestionID=?");

        foreach ($_POST as $k => $v) {
            // when searching up "how to iterate through a POST in php" multiple posts suggested sanitization
            // idk if it is required to sanitize this tho T^T
            // i dun wna

            // also this can't deal with checkboxes yet
            // my sanity has been throughly dealt with by this damn code
            
            // lessonNumber is a static variable declared at the top of each lesson
            // Also this code is technically adaptable to quizzes but the naming would be kinda weird for it

            $questionID = (int) $k;
            $answer = null;

            $stmt->bind_param("i", $questionID);
            $stmt->execute();
            $stmt->bind_result($answer);
            

            // if ($answer === null) {
            //     // throw hands up for error
                
            //     return;
            // }

            if ($stmt->fetch() && strcasecmp(trim((string)$v), trim((string)$answer)) === 0) {
                $correct[] = $questionID;
            }

            $stmt->free_result();
        }

        $stmt->close();
        echo( json_encode($correct) );
    }
?>