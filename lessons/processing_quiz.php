<?php
    session_name("cub_quest");
	  session_start();

    $title = "Networking Quiz | Cub Quest";
    $level = "../";
    $stylesheets = '
    <link rel="stylesheet" href="../css/quiz-base.css">';

    $lessonNumber = 499; 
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

      <h1 class="quiz-title">Text Processing Quiz</h1>

      <div class="quiz-progress">
        <p id="progress-label">Question 1 of 5</p>
        <progress value="1" max="5" aria-labelledby="progress-label"></progress>
      </div>

      <p class="quiz-streak">Streak: <span id="streak-count">0</span> in a row</p>

      <form id="quiz-form" data-correct="a">

        <fieldset class="quiz-options">

          <legend class="quiz-question">Which command prints the contents of index.html with line numbers?</legend>

          <label class="quiz-option">
            <input type="radio" name="answer" value="a" required>
            <span><code>cat -n index.html</code></span>
          </label> <br>

          <label class="quiz-option">
            <input type="radio" name="answer" value="b">
            <span><code>ls -n index.html</code></span>
          </label> <br>

          <label class="quiz-option">
            <input type="radio" name="answer" value="c">
            <span><code>nano -n index.html</code></span>
          </label> <br>

          <label class="quiz-option">
            <input type="radio" name="answer" value="d">
            <span><code>ls -l index.html</code></span>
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
        <p class="item-question">Which command prints the contents of index.html with line numbers?</p>
        <ul class="item-options">
          <li data-correct><code>cat -n index.html</code></li>
          <li><code>ls -n index.html</code></li>
          <li><code>nano -n index.html</code></li>
          <li><code>ls -l index.html</code></li>
        </ul>
        <p class="item-explanation">cat prints a file to the terminal, and the -n flag numbers all of the output lines.</p>
      </li>

      <li class="quiz-item">
        <p class="item-question">Which command finds every line containing the word container in style.css?</p>
        <ul class="item-options">
          <li data-correct><code>grep "container" style.css</code></li>
          <li><code>cat "container" style.css</code></li>
          <li><code>nano "container" style.css</code></li>
          <li><code>vim "container" style.css</code></li>
        </ul>
        <p class="item-explanation">grep searches a file for lines that match a pattern. The other commands would open or print the files named, not search them.</p>
      </li>

      <li class="quiz-item">
        <p class="item-question">Which grep flag ignores uppercase and lowercase differences?</p>
        <ul class="item-options">
          <li data-correct><code>-i</code></li>
          <li><code>-n</code></li>
          <li><code>-r</code></li>
          <li><code>-b</code></li>
        </ul>
        <p class="item-explanation">-i ignores case. For comparison, -n adds line numbers and -r searches directories recursively.</p>
      </li>

      <li class="quiz-item">
        <p class="item-question">You edited a file in nano. Which shortcut saves your changes (WriteOut)?</p>
        <ul class="item-options">
          <li data-correct><code>Ctrl + O</code></li>
          <li><code>Ctrl + X</code></li>
          <li><code>Ctrl + W</code></li>
          <li><code>Ctrl + K</code></li>
        </ul>
        <p class="item-explanation">Ctrl + O writes out (saves) the file. Ctrl + X exits nano, and Ctrl + W searches for text inside the file.</p>
      </li>

      <li class="quiz-item">
        <p class="item-question">You open a file in vim and cannot type anything. What should you do?</p>
        <ul class="item-options">
          <li data-correct>Press i to enter Insert Mode.</li>
          <li>Press Esc to enter Insert Mode.</li>
          <li>Type :q! to start typing.</li>
          <li>Press Ctrl + O to start typing.</li>
        </ul>
        <p class="item-explanation">vim starts in Command Mode, where keys are commands instead of text. Press i to switch to Insert Mode, and press Esc to go back to Command Mode.</p>
      </li>
    </ol>
  </main>

    <?php include($level."includes/site-footer.php"); ?>

</body>
</html>