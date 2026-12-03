
<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_name("cub_quest");
	    session_start();
    }

    $title = "Changing File Permissions | Cub Quest";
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
                    Changing File Permissions
                </h1>

                <section class="lesson-section">
                    <h2>chmod Command</h2>
                    <p>
                        Chmod modifies read, write, and execute permissions for users, groups, and others.
                    </p>
                </section>

                <section class="lesson-section">
                    <h2>Using the chmod Command</h2>
                    <p>
                        The chmod (change mode) command controls access
                        rights to files and directories. On public web
                        servers like people.rit.edu, web files must have
                        appropriate read/execute permissions (e.g., 755
                        for directories, 644 for web pages) so web browsers
                        can serve the content without throwing HTTP 403 Forbidden errors.
                    </p>

                    <h3>Example 1</h3>
                    <div class="command-example">
                        <pre><code>chmod 644 index.html</code></pre>
                    </div>

                    <h3>Expected Output</h3>
                    <div class="command-output">
                        <pre>No output if successful. Sets web-readable permissions for an HTML file.</pre>
                    </div>

                    <h3>Example 2</h3>
                    <div class="command-example">
                        <pre><code>chmod -R 755 public_html/</code></pre>
                    </div>

                    <h3>Expected Output</h3>
                    <div class="command-output">
                        <pre>No output if successful. Sets directory execution and read permissions recursively.</pre>
                    </div>
                </section>

                <section class="lesson-section">
                    <h2>Common Flags & Options:</h2>
                    <p>
                        -R — Recursively change ownership for directories and contents.
                    </p>

                    <div class="command-example">
                        <pre><code>chmod -R [permissions] [directory]</code></pre>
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
                        <li>View permissions with ls -lh fileName.txt</li>
                        <li>Change permissions using chmod 777 fileName.txt</li>
                        <li>View new permissions with ls -lh fileName.txt</li>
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
                       href="lesson502.php">
                        Next
                    </a>

                </nav>

            </article>

        </div>
    </main>

    <?php include($level."includes/site-footer.php"); ?>

</body>
</html>