<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_name("cub_quest");
	    session_start();
    }

    $title = "Viewing File Contents | Cub Quest";
    $level = "../";
    $stylesheets = '
    <link rel="stylesheet" href="../css/lesson-base.css">';

    $lessonNumber = '401'; // lesson number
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
                    Viewing File Contents
                </h1>

                <section class="lesson-section">
                    <h2>What is cat and how does it help to view a file?</h2>
                    <p>
                        No not the animal! The syntax format for <bold>concatenate</bold> command is cat. 
                        The cat command is used to quickly read short text files without opening an editor. 
                        It reads the target file and outputs its contents directly to standard output. 
                    </p>
              
             <h3>Example</h3>
                    <div class="command-example">
                        <pre><code>cat index.html</code></pre>
                    </div>

                    <h3>Expected Output</h3>
                    <div class="command-output">
                        <pre>The contents of index.html is printed</pre>
                    </div>
                </section>

                <section class="lesson-section">
                    <h2>Both -n and -b add line numbers to the output of the cat command when viewing file contents, 
                        differing only in how they treat blank lines</h2>
                    <p>
                        cat -n(Number all lines). Numbers every single line in the file, including empty/blank lines. <br>
                        cat -b (Number non-blank lines). Numbers only lines that contain text or characters, 
                        skipping completely empty lines (though lines containing only spaces or tabs are still counted).
                    </p>
                <h3> Examples</h3>
                    <div class="command-example">
                        <pre><code>cat -n roro.html</code></pre>
                    </div>

                      <h3>Expected Output</h3>
                    <div class="command-output">
                        <pre>roro.html's contents will display with line numbers</pre>
                    </div>

                    <div class="command-example">
                        <pre><code>cat -b roro.html</code></pre>
                    </div>

                      <h3>Expected Output</h3>
                    <div class="command-output">
                        <pre>roro.html's contents will not display with line numbers if they do not contain:text or characters</pre>
                    </div>
                </section>

                

                <section class="common-mistakes">
                    <h2>Common Mistakes</h2>
                    <ul>
                        <li>
                            Using cat on very large files, 
                            which floods the terminal screen with text.
                        </li>
                    </ul>
                </section>

                <section class="practice-exercise">
                    <h2>Try It Yourself!</h2>
                    <ol>
                        <li>Open your terminal.</li>
                        <li>Open a File.</li>
                        <li>View a File using cat</li>
                        <li>Display file contents with line numbers using cat -n(filename)</li>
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

                    <a class="next-button"
                       href="lesson402.php">
                        Next
                    </a>

                </nav>

            </article>

        </div>
    </main>

    <?php include($level."includes/site-footer.php"); ?>

</body>
</html>
