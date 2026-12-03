
<?php
    session_name("cub_quest");
	session_start();

    $title = "Changing File Ownership | Cub Quest";
    $level = "../";
    $stylesheets = '
    <link rel="stylesheet" href="../css/lesson-base.css">';

    $lessonNumber = '502'; // lesson number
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
                    Changing File Ownership
                </h1>

                <section class="lesson-section">
                    <h2>When to use chown.</h2>
                    <p>
                        chown should be used when you want to change the user owner and group owner of files or directories.
                    </p>
                </section>

                <section class="lesson-section">
                    <h2>Using the chown Command</h2>
                    <p>
                         chown (change owner) changes the system user and
                         group ownership of a target file or folder. This
                         command requires administrator privileges (sudo)
                         on shared multi-user server environments.
                    </p>

                    <h3>Example</h3>
                    <div class="command-example">
                        <pre><code>sudo chown www-data:www-data index.html </code></pre>
                    </div>

                    <h3>Expected Output</h3>
                    <div class="command-output">
                        <pre>No output if successful. Changes owner of index.html to user www-data.</pre>
                    </div>
                </section>

                <section class="lesson-section">
                    <h2>Common Flags & Options:</h2>
                    <p>
                        -R — Recursively change ownership for directories and contents.
                    </p>

                    <div class="command-example">
                        <pre><code>chmod -R [owner group] [directory]</code></pre>
                    </div>
                </section>

                    <div class="command-example">
                        <pre><code>cd ~</code></pre>
                    </div>
                </section>

                <section class="common-mistakes">
                    <h2>Common Mistakes</h2>
                    <ul>
                        <li>
                            Attempting to change ownership without administrative (sudo) privileges. This triggers an Operation not permitted error.
                        </li>
                    </ul>
                </section>

                <section class="practice-exercise">
                    <h2>Try It Yourself!</h2>
                    <ol>
                        <li>Open your terminal.</li>
                        <li>Navigate to your Documents directory.</li>
                        <li>Create a text file using touch fileName.txt</li>
                        <li>View file owner with ls -l</li>
                        <li>Change permissions using chown user user fileName.txt</li>
                        <li>View new file owner with ls -l</li>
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
                       href="lesson501.php">
                        Previous
                    </a>

                    <!-- Next lesson routing is not yet -->
                    <a class="next-button"
                       href="file_permissions_quiz.php">
                        Next
                    </a>

                </nav>

            </article>

        </div>
    </main>

    <?php include($level."includes/site-footer.php"); ?>

</body>
</html>