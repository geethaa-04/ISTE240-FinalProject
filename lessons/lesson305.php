
<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_name("cub_quest");
	    session_start();
    }

    $title = "Removing Files and Directories | Cub Quest";
    $level = "../";
    $stylesheets = '
    <link rel="stylesheet" href="../css/lesson-base.css">';

    $lessonNumber = '305'; // lesson number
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
                    Removing Files and Directories
                </h1>

                
                <section class="lesson-section">
                    <h2>Deletion and Cleanup</h2>
                    <p>
                        As much as being able to add your <a href="./lesson102.php">created files into the server</a> is important,
                        it is equally as important to be able to remove such files and directories that are no longer needed
                        as well.
                    </p>
                </section>

                <section class="lesson-section">
                    <h2>Using the rm Command</h2>
                    <p>
                        The ls command stands for "Remove".
                        Deletes specified files or directories <strong>PERMANENTLY</strong> from the file system.
                        Unlike Windows or Mac, files in UNIX, when deleted, are deleted <strong>FOREVER</strong>,
                        not moved to a recycling bin.
                    </p>

                    <p>
                        Syntax Format: rm [options] path/to/filename
                    </p>

                    <h3>Example</h3>
                    <div class="command-example">
                        <pre><code>rm old_index.html</code></pre>
                    </div>

                    <h3>Expected Result</h3>
                    <div class="command-output">
                        <pre>The single file old_index.html is removed</pre>
                    </div>
                </section>

                <section class="lesson-section">
                    <h2>Directory Removal</h2>
                    <p>
                        With the [option] <em>-r</em>, entire directories can be deleted
                        Recursively (all files and subdirectories within along with the directory itself).
                        Attempting to delete a directory without this option will result in an error, as
                        the files within will prevent the directory to be deleted.
                    </p>

                    <h3>Example</h3>
                    <div class="command-example">
                        <pre><code>rm -r old_assets</code></pre>
                    </div>

                    <h3>Expected Result</h3>
                    <div class="command-output">
                        <pre>The directory "old_assets" and all asset files within will be deleted</pre>
                    </div>
                </section>

                <section class="common-mistakes">
                    <h2>Common Mistakes</h2>
                    <ul>
                        <li>
                            Removing a file or directory that you didn't mean to (Think twice before pressing enter!)
                        </li>
                        <li>
                            Forgetting -R when attempting to delete a directory
                        </li>
                    </ul>
                </section>

                <section class="practice-exercise">
                    <h2>Try It Yourself!</h2>
                    <ol>
                        <li>Open your <a href="<?php echo($level); ?>playground.php" target="_blank">terminal</a>.</li>
                        <li>Navigate to an unused file or create one with "touch tempfile.txt"</li>
                        <li>Attempt to remove the file</li>
                        <li>Navigate to an unused directory or create one with "mkdir temp"</li>
                        <li>Create a file if there aren't files already within</li>
                        <li>Attempt to remove the directory without the -r option</li>
                        <li>Attempt to remove the directory with the -r option</li>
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
                       href="lesson304.php">
                        Previous
                    </a>

                    <!-- Next lesson routing is not yet -->
                    <a class="next-button"
                       href="basic_commands_quiz.php">
                        Next
                    </a>

                </nav>

            </article>

        </div>
    </main>

    <?php include($level."includes/site-footer.php"); ?>

</body>
</html>
