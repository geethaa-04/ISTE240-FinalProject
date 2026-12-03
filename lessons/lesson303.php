
<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_name("cub_quest");
	    session_start();
    }

    $title = "Print Working Directory | Cub Quest";
    $level = "../";
    $stylesheets = '
    <link rel="stylesheet" href="../css/lesson-base.css">';

    $lessonNumber = '303'; // lesson number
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
                    Print Working Directory
                </h1>

                
                <section class="lesson-section">
                    <h2>Knowing Your Location</h2>
                    <p>
                        As it is hard to keep track of your current location within a
                        command line, it is important to know how to get your current
                        location within the entire filesystem. Within UNIX, the 
                        <strong>pwd</strong> command is used for this.
                    </p>
                </section>

                <section class="lesson-section">
                    <h2>Using the pwd Command</h2>
                    <p>
                        The pwd command stands for "Print Working Directory".
                        It shows the <strong>absolute</strong> path from the directory you
                        are currently in.
                    </p>

                    <p>
                        Syntax Format: pwd
                    </p>

                    <h3>Example</h3>
                    <div class="command-example">
                        <pre><code>pwd</code></pre>
                    </div>

                    <h3>Expected Output</h3>
                    <div class="command-output">
                        <pre>The absolute path of your current directory</pre>
                    </div>
                </section>

                <section class="common-mistakes">
                    <h2>Common Mistakes</h2>
                    <ul>
                        <li>
                            Forgetting the output path is an absolute path
                        </li>
                    </ul>
                </section>

                <section class="practice-exercise">
                    <h2>Try It Yourself!</h2>
                    <ol>
                        <li>Open your <a href="<?php echo($level); ?>playground.php" target="_blank">terminal</a>.</li>
                        <li>View your current location in the filesystem</li>
                        <li>Navigate to another directory</li>
                        <li>View your current location in the filesystem again</li>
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
                       href="lesson302.php">
                        Previous
                    </a>

                    <!-- Next lesson routing is not yet -->
                    <a class="next-button"
                       href="lesson304.php">
                        Next
                    </a>

                </nav>

            </article>

        </div>
    </main>

    <?php include($level."includes/site-footer.php"); ?>

</body>
</html>
