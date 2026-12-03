<?php 
    // for matching answers with db
    session_name("cub_quest");
	session_start();
    
    $title = 'lesson list test';
    $level = '../'; // how many directories down from index? ("../" or "./" or "../../" etc.)
    $stylesheets = '
    <link rel="stylesheet" href="css/">'; // stylesheet for specific web page content when needed

    $lessonNumber = '1'; 
    // lesson number, can be 101 (100 for the course #, 1 for the lesson #), 302, etc. 
    // depending on the content category and the lesson it appears in
    $_SESSION['current_lesson'] = (int) $lessonNumber;
?>



<?php  // put this in place of the side nav
    //include("includes/site-nav.php");
    
    // Please use this file as a demonstration for questions
    // note that this file currently doesn't work due to the path set in place by questionMonitor.js to hit php/, where this file is already located
?>

<!DOCTYPE html>
<html>
    <?php // put this in place of the <head> tag
        include($level."includes/initialization.php"); // session is initialized here 
    ?>

    <body>
        <?php // put this in place of the header
            include($level."includes/site-header.php")
        ?>

        <form class="question-form">

            <input type="hidden" name="lessonNumber" value="<?php echo ((int)$lessonNumber); ?>">

            <div id="q1" class="question" answered-correctly="false">
                <p>Is Right Right or Right Left:</p>
                <input type="radio" id="q1_right" name="1" value="right">
                <label for="q1_right">Right</label> <br>
                <input type="radio" id="q1_left" name="1" value="left">
                <label for="q1_left">Left</label> <br>
            </div>
            

            <br>
            <div id="q2" class="question" answered-correctly="false">
                <p>Rice or Bread:</p>
                <input type="radio" id="q2_rice" name="2" value="rice">
                <label for="q2_rice">Rice</label> <br>
                <input type="radio" id="q2_bread" name="2" value="bread">
                <label for="q2_bread">Bread</label> <br>
            </div>

            <button type="submit">Submit</button>
        </form>

        <hr>

        <form class="question-form">

            <input type="hidden" name="lessonNumber" value="<?php echo ((int)$lessonNumber); ?>">
            
            <div id="q3" class="question" answered-correctly="false">
                <label for="q3_facts">Is everything above factual:</label>
                <input type="text" id="q3_facts" name="3"> <br>
            </div>

            <input type="submit">Submit</input>
        </form>

        <?php  // put this in place of the footer
            include($level."includes/site-footer.php");
        ?>
    </body>
</html>