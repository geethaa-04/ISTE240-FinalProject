<?php
    session_name("cub_quest");
	  session_start();

    $title = "Networking Quiz | Cub Quest";
    $level = "../";
    $stylesheets = '
    <link rel="stylesheet" href="../css/quiz-base.css">';

    $lessonNumber = 299; 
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

      <h1 class="quiz-title">Absolute and Relative Paths Quiz</h1>

      <div class="quiz-progress">
        <p id="progress-label">Question 1 of 4</p>
        <progress value="1" max="4" aria-labelledby="progress-label"></progress>
      </div>

      <p class="quiz-streak">Streak: <span id="streak-count">0</span> in a row</p>

      <form id="quiz-form" data-correct="c">

        <fieldset class="quiz-options">

          <legend class="quiz-question">Which character always appears at the very beginning of an absolute path in a UNIX file system?</legend>

          <label class="quiz-option">
            <input type="radio" name="answer" value="a" required>
            <span><code>.</code></span>
          </label> <br>

          <label class="quiz-option">
            <input type="radio" name="answer" value="b">
            <span><code>~</code></span>
          </label> <br>

          <label class="quiz-option">
            <input type="radio" name="answer" value="c">
            <span><code>/</code></span>
          </label> <br>

          <label class="quiz-option">
            <input type="radio" name="answer" value="d">
            <span><code>..</code></span>
          </label>

        </fieldset>

        <button type="submit" class="submit-answer">Check answer</button>
      </form>

      <div class="quiz-feedback" aria-live="polite" hidden>
        <p class="quiz-result"></p>
        <p class="quiz-explanation"></p>
        <button type="button" class="next-question">Next question</button>
      </div>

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

    </div>

    <ol class="quiz-bank" hidden>
      <li class="quiz-item">
        <p class="item-question">Which character always appears at the very beginning of an absolute path in a UNIX file system?</p>
        <ul class="item-options">
          <li><code>.</code></li>
          <li><code>~</code></li>
          <li data-correct><code>/</code></li>
          <li><code>..</code></li>
        </ul>
        <p class="item-explanation">An absolute path always begins with a forward slash (/), which represents the top-level root directory and traces the complete location of a file regardless of your current directory.</p>
      </li>

      <li class="quiz-item">
        <p class="item-question">You are currently inside /home/abc1234/public_html/css and want to navigate up one level to public_html using a relative path. Which command should you use?</p>
        <ul class="item-options">
          <li><code>cd /public_html</code></li>
          <li data-correct><code>cd ..</code></li>
          <li><code>cd .</code></li>
          <li><code>cd ~</code></li>
        </ul>
        <p class="item-explanation">In relative path notation, .. represents the parent directory one level above your current working directory, whereas adding a leading / tells the terminal to look at the root of the entire server.</p>
      </li>

      <li class="quiz-item">
        <p class="item-question">Which symbol is a shortcut for the current user's home directory?</p>
        <ul class="item-options">
          <li data-correct><code>~</code></li>
          <li><code>/</code></li>
          <li><code>.</code></li>
          <li><code>..</code></li>
        </ul>
        <p class="item-explanation">~ represents your home directory (for example, /home/abc1234). The / on its own is the top-level root directory, which is a different place.</p>
      </li>

      <li class="quiz-item">
        <p class="item-question">Your page works on your laptop, but its stylesheet breaks after you upload it to the web server. The link in your HTML is /Users/name/Desktop/style.css. What is the best fix?</p>
        <ul class="item-options">
          <li data-correct>Use a relative path such as css/style.css.</li>
          <li>Set the file to chmod 777.</li>
          <li>Use an absolute path that starts with a forward slash.</li>
          <li>Rename the file to style.html.</li>
        </ul>
        <p class="item-explanation">A path like /Users/name/Desktop/style.css only exists on your own computer. A relative path such as css/style.css points to the file's location inside your website folder, so it still works once the site is uploaded.</p>
      </li>
    </ol>
  </main>

    <?php include($level."includes/site-footer.php"); ?>

</body>
</html>