
<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_name("cub_quest");
	    session_start();
    }

    $title = "Navigating Directories | Cub Quest";
    $level = "../";
    $stylesheets = '
    <link rel="stylesheet" href="../css/lesson-base.css">';

    $lessonNumber = '301'; // lesson number
    $_SESSION['current_lesson'] = (int) $lessonNumber;
?>

<!DOCTYPE html>
<html lang="en">

<?php include($level."includes/initialization.php"); ?>

<body>
    
    <?php include($level."includes/site-header.php"); ?>
    <!-- <a class="skip-link" href="#lesson">
        Skip to main content
    </a> -->
    

    <!-- Syd's sidebar will go here -->
    <?php include($level."includes/site-nav.php"); ?>

    <main id="lesson">
        <div class="lesson-layout">
            <article class="lesson-content">

                <h1 class="lesson-title">
                    Navigating Directories
                </h1>

                <section class="lesson-section">
                    <h2>What is Directory Navigation?</h2>
                    <p>
                        UNIX directories organize files
                        and folders. You can move between
                        them using commands in the terminal.
                    </p>
                </section>

                <section class="lesson-section">
                    <h2>Using the cd Command</h2>
                    <p>
                        The cd command means "change directory".
                        It allows you to move into another folder.
                    </p>

                    <h3>Example</h3>
                    <div class="command-example">
                        <pre><code>cd Documents</code></pre>
                    </div>

                    <h3>Expected Output</h3>
                    <div class="command-output">
                        <pre>No output if successful.</pre>
                    </div>
                </section>

                <section class="lesson-section">
                    <h2>Moving Back One Directory</h2>
                    <p>
                        To move to the parent directory,
                        use the following command:
                    </p>

                    <div class="command-example">
                        <pre><code>cd ..</code></pre>
                    </div>
                </section>

                <section class="lesson-section">
                    <h2>Returning Home</h2>
                    <p>
                        To return to your home directory,
                        use this command:
                    </p>

                    <div class="command-example">
                        <pre><code>cd ~</code></pre>
                    </div>
                </section>

                <section class="common-mistakes">
                    <h2>Common Mistakes</h2>
                    <ul>
                        <li>
                            Typing an incorrect directory name.
                        </li>
                        <li>
                            Forgetting that UNIX is case-sensitive.
                        </li>
                        <li>
                            Trying to access a directory
                            that does not exist.
                        </li>
                    </ul>
                </section>

                <section class="practice-exercise">
                    <h2>Try It Yourself!</h2>
                    <ol>
                        <li>Open your terminal.</li>
                        <li>Navigate to your Documents directory.</li>
                        <li>Move back using cd ..</li>
                        <li>Return home using cd ~</li>
                    </ol>
                    <form class="question-form">
                        <input type="hidden" name="lessonNumber" value="<?php echo ((int)$lessonNumber); ?>">
                        <?php 
                            if (isset($_SESSION['name'])) { echo ('<button class="question" type="submit" id="q1" name="1" value="Completed Exercise" answered-correctly="false"> Mark Lesson Completed</button>'); }
                        ?>
                    </form>
                    <hr>
                </section>

                <nav class="lesson-navigation"
                     aria-label="Lesson navigation">

                    <a class="previous-button"
                       href="<?php echo($level); ?>topics.php">
                        Previous
                    </a>

                    <!-- Next lesson routing is not yet -->
                    <a class="next-button"
                       href="lesson302.php">
                        Next
                    </a>

                </nav>

            </article>

        </div>
    </main>

    <?php include($level."includes/site-footer.php"); ?>

</body>
</html>
