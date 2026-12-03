<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_name("cub_quest");
	    session_start();
    }

    $title = "Advanced Editing with Vim | Cub Quest";
    $level = "../";
    $stylesheets = '
    <link rel="stylesheet" href="../css/lesson-base.css">';

    $lessonNumber = '404'; // lesson number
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
                    Advancing Editing with Vim 
                </h1>

                <section class="lesson-section">
                    <h2>What is Vim?</h2>
                    <p>
                        vim is a powerful, modal text editor. Unlike standard
                        graphical editors, vim operates in different modes (Command Mode, 
                        Insert Mode, Visual Mode), 
                        requiring keystroke commands to insert, modify, or save text.
                    </p>
                </section>

                <section class="lesson-section">
                    <h2>Common Things to pair with vim:</h2>
                    <ul>
                        <li>
                           <pre><code> i </code></pre> Switches to Insert Mode(to start typing text)
                        </li>
                        <li>
                           <pre><code> :w </code></pre> Save changes
                         </li>
                        <li>
                            <pre><code> :q! </code></pre> Quit vim without saving
                        </li>
                        <li>
                            <pre><code> Esc </code></pre> Return to Command Mode
                        </li>
                    </ul>

                    <h3>Examples</h3>
                    <div class="command-example">
                        <pre><code>:w index.html </code></pre>
                    </div>

                    <h3>Expected Output</h3>
                    <div class="command-output">
                        <pre> writes the current  saving it to that filename, 
                            whether you opened index.html or another file</pre>
                    </div>
                </section>

               

                <section class="common-mistakes">
                    <h2>Common Mistakes</h2>
                    <ul>
                        <li>
                            Trying to type text while in Command Mode:
                            Pressing letter keys in Command Mode executes vim commands 
                            instead of inserting text—press <bold>i</bold> first to switch to Insert Mode    
                        </li>
                        <li>
                            Trying to type <bold>:w </bold> or <bold>:q!</bold> while still in Insert Mode: If you haven't pressed
                            <bold>Esc</bold> to return to Command Mode, typing :w or :q! inserts those characters
                            into your file instead of saving or quitting.
                        </li>
                        <li>
                            Forgetting <bold> ! </bold> when quitting with unsaved changes: <bold>:q!</bold> quits vim without
                            saving when you want to discard edits.
                        </li>
                    </ul>
                </section>

                <section class="practice-exercise">
                    <h2>Try It Yourself!</h2>
                    <ol>
                        <li>Open a file by running vim style.css</li>
                        <li>Press i to switch to Insert Mode and type a short CSS rule.</li>
                        <li>Press Esc to return to Command Mode.</li>
                        <li>Save your changes by typing :w and pressing Enter</li>
                        <li>Now try a discard run: enter Insert Mode (i), type extra text, 
                            return to Command Mode (Esc), and exit without saving using :q!.</li>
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
