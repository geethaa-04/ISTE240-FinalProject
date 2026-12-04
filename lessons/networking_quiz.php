<?php
    session_name("cub_quest");
	  session_start();

    $title = "Networking Quiz | Cub Quest";
    $level = "../";
    $stylesheets = '
    <link rel="stylesheet" href="../css/quiz-base.css">';

    $lessonNumber = 199; 
    // quizzes will have 99 after the number (this is cuz of how the code 
    // only accepts numbers and i didn't enough foresight :/)
    $_SESSION['current_lesson'] = $lessonNumber;
?>

<!DOCTYPE html>
<html lang="en">
<?php include($level."includes/initialization.php"); // the quiz script is included to be deferred here ?>
<body>
 
  <?php include($level."includes/site-header.php"); ?>
  <!-- <a class="skip-link" href="#quiz">Skip to main content</a> -->

  <?php include($level."includes/site-nav.php"); ?>

 
  <main id="quiz">

    
    <div class="quiz-container">

      
      <h1 class="quiz-title">Networking Quiz</h1>

      <!--  tells the user where they are in the quiz.
           -->
      <div class="quiz-progress">
        <p id="progress-label">Question 1 of 3</p>
        <progress value="1" max="3" aria-labelledby="progress-label"></progress>
      </div>

    
      <p class="quiz-streak">Streak: <span id="streak-count">0</span> in a row</p>

      <!--  question and answer choices.
           -->
      <form id="quiz-form" data-correct="a">

      
        <fieldset class="quiz-options">

         
          <legend class="quiz-question">Which command allows you to establish a secure, encrypted terminal session with a remote web server like people.rit.edu?</legend>

 
          <label class="quiz-option">
            <input type="radio" name="answer" value="a" required>
            <span><code>ssh</code></span>
          </label> <br>

          <label class="quiz-option">
            <input type="radio" name="answer" value="b">
            <span><code>scp</code></span>
          </label> <br>

          <label class="quiz-option">
            <input type="radio" name="answer" value="c">
            <span><code>grep</code></span>
          </label> <br>

          <label class="quiz-option">
            <input type="radio" name="answer" value="d">
            <span><code>chmod</code></span>
          </label>

        </fieldset>

        <button type="submit" class="submit-answer">Check answer</button>
      </form>

      <!-- .quiz-feedback: shown after the user checks an answer.
            -->
      <div class="quiz-feedback" aria-live="polite" hidden>
        <p class="quiz-result"></p>
        <p class="quiz-explanation"></p>
        <button type="button" class="next-question">Next question</button>
      </div>

      <!-- .quiz-results: shown after the last question.  -->
      <section class="quiz-results" hidden>
        <h2 class="quiz-results-title" tabindex="-1">Quiz complete</h2>
        <p class="quiz-score"></p>
        <p class="quiz-best-streak"></p>
          <button type="button" class="retry-quiz">Try again</button>
        <br> <br>
        <form class="question-form"> <!-- check if score matches amount of questions as placed in database -->
          <input type="hidden" name="lessonNumber" value="<?php echo ((int)$lessonNumber); ?>">
          <?php
            if (isset($_SESSION['name'])) {
              echo ('<button type="submit" class="question" data-quiz-id="networking" id="q1"
            name="1" value="" answered-correctly="false">Mark quiz as complete</button>');
            }
          ?>
          <!-- submission button above, just copy the entire form -->
        </form>
      </section>

      <noscript>
        <p>This quiz needs JavaScript. Turn it on in your browser to check your answers.</p>
      </noscript>

    </div> <!-- end .quiz-container -->

    <!-- QUIZ QUESTIONS. quiz.js reads this list. 
       -->
    <ol class="quiz-bank" hidden>
      <li class="quiz-item">
        <p class="item-question">Which command allows you to establish a secure, encrypted terminal session with a remote web server like people.rit.edu?</p>
        <ul class="item-options">
          <li data-correct><code>ssh</code></li>
          <li><code>scp</code></li>
          <li><code>grep</code></li>
          <li><code>chmod</code></li>
        </ul>
        <p class="item-explanation">ssh (Secure Shell) provides an encrypted connection to remotely manage command-line environments.</p>
      </li>

      <li class="quiz-item">
        <p class="item-question">You need to transfer a folder named css from your personal laptop to your user directory on a remote server. Which command handles this?</p>
        <ul class="item-options">
          <li><code>ssh -p css user@server</code></li>
          <li data-correct><code>scp -r css user@server:~/public_html/</code></li>
          <li><code>cat css user@server</code></li>
          <li><code>ls -la css user@server</code></li>
        </ul>
        <p class="item-explanation">scp (secure copy) transfers files over SSH, and the -r flag is required when copying entire directories.</p>
      </li>

      <li class="quiz-item">
        <p class="item-question">What common mistake causes an scp command to fail when attempting to upload a local file to a remote server?</p>
        <ul class="item-options">
          <li data-correct>Forgetting the trailing colon (:) after the remote hostname.</li>
          <li>Using quotes around file paths.</li>
          <li>Running pwd beforehand.</li>
          <li>Capitalizing the file name.</li>
        </ul>
        <p class="item-explanation">Without the colon (:) after the host address, scp treats the remote target as a local file instead of a network connection.</p>
      </li>
    </ol>
  </main>

  <?php include($level."includes/site-footer.php"); ?>
</body>
</html>
