<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_name("cub_quest");
	    session_start();
    }

    $title = "Searching Text Patterns | Cub Quest";
    $level = "../";
    $stylesheets = '
    <link rel="stylesheet" href="../css/lesson-base.css">';

    $lessonNumber = '402'; // lesson number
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
                    Searching Text Patterns
                </h1>

                <section class="lesson-section">
                    <h2>What are Text Patterns in UNIX?</h2>
                    <p>
                        In UNIX, text patterns are rules or expressions that describe sequences of characters 
                        to search for, match, extract, or replace inside text streams and files.
                    </p>
                </section>

                <section class="lesson-section">
                    <h2>What does is grep?</h2>
                    <p>
                        The grep command stands for Global Regular Expression Print 
                        meaning "globally search for a regular expression and print matching lines"
                    </p>

                    <h2>Using the grep Command</h2>
                    <p>
                        This command searches files for lines containing a match to a specified pattern or keyword. 
                        It is useful for debugging code, searching for specific HTML tags, or locating CSS class rules across project files.
                    </p>

                    <h3>Example</h3>
                    <div class="command-example">
                        <pre><code>grep "container" style.css</code></pre>
                    </div>

                    <h3>Expected Output</h3>
                    <div class="command-output">
                        <pre>All instances of "container" in style.css</pre>
                    </div>
                </section>

                
                <section class="lesson-section">
                    <h2>Common Flags & Options to be paired with grep</h2>
                    <ul>
                        <li>-i:Ignores case distinctions in patterns and input data. </li>
                        <li>-r or -R: Reads all files under each directory recursively.</li>
                    </ul>

                <h3>Example</h3>
                    <div class="command-example">
                        <pre><code>grep -i "header" *.html</code></pre>
                    </div>
                </section>

                <h3>Expected Output</h3>
                    <div class="command-output">
                        <pre>searches all .html files in the current directory for lines containing "header" 
                        (in any letter case) and prints each matching line prefixed with its filename. </pre>
                    </div>

                <section class="common-mistakes">
                    <h2>Common Mistakes</h2>
                    <ul>
                        <li>Forgetting to put multi-word search phrases inside quotes.</li>
                        <li>Forgetting to include the -i flag when searching across files can cause you to miss matches 
                            with different letter case, since grep only ignores case distinctions when -i is used. </li>
                    </ul>
                </section>

                <section class="practice-exercise">
                    <h2>Try It Yourself!</h2>
                    <ol>
                        <li>Open your terminal.</li>
                        <li>Use grep -i  to:
                        <ul>
                        <li>Search across all .html files for "Main navigation" while ignoring case.</li>
                        <li>Search for "background color" in style.css.</li>
                        </ul>
                        </li>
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
                       href="lesson401.php">
                        Previous
                    </a>

                    <!-- Next lesson routing is not yet -->
                    <a class="next-button"
                       href="lesson403.php">
                        Next
                    </a>

                </nav>

            </article>

        </div>
    </main>

    <?php include($level."includes/site-footer.php"); ?>

</body>
</html>
