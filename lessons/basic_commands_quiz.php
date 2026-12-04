<?php
    session_name("cub_quest");
	  session_start();

    $title = "Networking Quiz | Cub Quest";
    $level = "../";
    $stylesheets = '
    <link rel="stylesheet" href="../css/quiz-base.css">';

    $lessonNumber = 399; 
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

      <h1 class="quiz-title">Basic Commands Quiz</h1>

      <div class="quiz-progress">
        <p id="progress-label">Question 1 of 5</p>
        <progress value="1" max="5" aria-labelledby="progress-label"></progress>
      </div>

      <p class="quiz-streak">Streak: <span id="streak-count">0</span> in a row</p>

      <form id="quiz-form" data-correct="b">

        <fieldset class="quiz-options">

          <legend class="quiz-question">Which command lists all files in the current folder, including hidden files, with detailed information?</legend>

          <label class="quiz-option">
            <input type="radio" name="answer" value="a" required>
            <span><code>ls</code></span>
          </label> <br>

          <label class="quiz-option">
            <input type="radio" name="answer" value="b">
            <span><code>ls -la</code></span>
          </label> <br>

          <label class="quiz-option">
            <input type="radio" name="answer" value="c">
            <span><code>ls -h</code></span>
          </label> <br>

          <label class="quiz-option">
            <input type="radio" name="answer" value="d">
            <span><code>pwd -a</code></span>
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
        <p class="item-question">Which command lists all files in the current folder, including hidden files, with detailed information?</p>
        <ul class="item-options">
          <li><code>ls</code></li>
          <li data-correct><code>ls -la</code></li>
          <li><code>ls -h</code></li>
          <li><code>pwd -a</code></li>
        </ul>
        <p class="item-explanation">The -a flag shows hidden files (dotfiles like .htaccess) and the -l flag gives the long format with permissions, owner, size, and date.</p>
      </li>

      <li class="quiz-item">
        <p class="item-question">You want to see the full path of the folder you are currently working in. Which command prints it?</p>
        <ul class="item-options">
          <li data-correct><code>pwd</code></li>
          <li><code>cd</code></li>
          <li><code>ls</code></li>
          <li><code>mkdir</code></li>
        </ul>
        <p class="item-explanation">pwd (print working directory) shows the full absolute path of your location, starting from the root directory (/).</p>
      </li>

      <li class="quiz-item">
        <p class="item-question">Which command creates the nested folders assets/images/thumbnails all at once?</p>
        <ul class="item-options">
          <li><code>mkdir assets/images/thumbnails</code></li>
          <li data-correct><code>mkdir -p assets/images/thumbnails</code></li>
          <li><code>cd -p assets/images/thumbnails</code></li>
          <li><code>ls -p assets/images/thumbnails</code></li>
        </ul>
        <p class="item-explanation">The -p flag tells mkdir to create any parent directories that are needed along the way.</p>
      </li>

      <li class="quiz-item">
        <p class="item-question">You run rm old_assets and get the message "Is a directory". How do you delete the folder and its contents?</p>
        <ul class="item-options">
          <li data-correct><code>rm -r old_assets</code></li>
          <li><code>rm -p old_assets</code></li>
          <li><code>cd old_assets</code></li>
          <li><code>mkdir old_assets</code></li>
        </ul>
        <p class="item-explanation">Deleting a directory requires the recursive flag (-r). Be careful: files deleted with rm cannot be easily restored.</p>
      </li>

      <li class="quiz-item">
        <p class="item-question">Which command switches you back to the previous directory you were working in?</p>
        <ul class="item-options">
          <li data-correct><code>cd -</code></li>
          <li><code>cd ..</code></li>
          <li><code>cd ~</code></li>
          <li><code>cd /</code></li>
        </ul>
        <p class="item-explanation">cd - jumps back to the previous directory. cd .. only moves up one level, and cd ~ goes to your home directory.</p>
      </li>
    </ol>
  </main>
    <?php include($level."includes/site-footer.php"); ?>
</body>
</html>