<?php
    session_name("cub_quest");
	  session_start();

    $title = "Networking Quiz | Cub Quest";
    $level = "../";
    $stylesheets = '
    <link rel="stylesheet" href="../css/quiz-base.css">';

    $lessonNumber = 599; 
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

      <h1 class="quiz-title">File Permissions Quiz</h1>

      <div class="quiz-progress">
        <p id="progress-label">Question 1 of 5</p>
        <progress value="1" max="5" aria-labelledby="progress-label"></progress>
      </div>

      <p class="quiz-streak">Streak: <span id="streak-count">0</span> in a row</p>

      <form id="quiz-form" data-correct="a">

        <fieldset class="quiz-options">

          <legend class="quiz-question">Which command sets typical web-readable permissions for the web page index.html?</legend>

          <label class="quiz-option">
            <input type="radio" name="answer" value="a" required>
            <span><code>chmod 644 index.html</code></span>
          </label> <br>

          <label class="quiz-option">
            <input type="radio" name="answer" value="b">
            <span><code>chmod 777 index.html</code></span>
          </label> <br>

          <label class="quiz-option">
            <input type="radio" name="answer" value="c">
            <span><code>chown 644 index.html</code></span>
          </label> <br>

          <label class="quiz-option">
            <input type="radio" name="answer" value="d">
            <span><code>chmod -R index.html</code></span>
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
        <p class="item-question">Which command sets typical web-readable permissions for the web page index.html?</p>
        <ul class="item-options">
          <li data-correct><code>chmod 644 index.html</code></li>
          <li><code>chmod 777 index.html</code></li>
          <li><code>chown 644 index.html</code></li>
          <li><code>chmod -R index.html</code></li>
        </ul>
        <p class="item-explanation">644 gives the owner read and write access, and gives the group and others read access. That lets browsers serve the page.</p>
      </li>

      <li class="quiz-item">
        <p class="item-question">With permissions set to 755, what can "others" (everyone who is not the owner or in the group) do?</p>
        <ul class="item-options">
          <li data-correct>Read and execute</li>
          <li>Read and write</li>
          <li>Read only</li>
          <li>Nothing at all</li>
        </ul>
        <p class="item-explanation">755 means the owner can read, write, and execute, while the group and others can read and execute.</p>
      </li>

      <li class="quiz-item">
        <p class="item-question">Why should you avoid chmod 777 on a web server?</p>
        <ul class="item-options">
          <li data-correct>It gives everyone write permission, which is a security risk.</li>
          <li>It makes the file unreadable to browsers.</li>
          <li>It deletes the file.</li>
          <li>It changes the file's owner.</li>
        </ul>
        <p class="item-explanation">777 lets every user read, write, and execute the file, so anyone could change it.</p>
      </li>

      <li class="quiz-item">
        <p class="item-question">Which flag applies a chmod change to a folder and everything inside it?</p>
        <ul class="item-options">
          <li data-correct><code>-R</code></li>
          <li><code>-p</code></li>
          <li><code>-i</code></li>
          <li><code>-n</code></li>
        </ul>
        <p class="item-explanation">-R applies the change recursively to subdirectories and files, as in chmod -R 755 public_html/.</p>
      </li>

      <li class="quiz-item">
        <p class="item-question">You run chown and get "Operation not permitted". What is the most likely cause?</p>
        <ul class="item-options">
          <li data-correct>You tried to change ownership without administrator (sudo) privileges.</li>
          <li>You typed 644 instead of 755.</li>
          <li>The file name has a capital letter.</li>
          <li>The folder is empty.</li>
        </ul>
        <p class="item-explanation">Changing ownership requires administrator privileges (sudo) on shared servers, so the command is refused without them.</p>
      </li>
    </ol>
  </main>

    <?php include($level."includes/site-footer.php"); ?>

</body>
</html>