<?php
    session_name("cub_quest");
	session_start();

    $title = "Editing Files with Nano | Cub Quest";
    $level = "../";
    $stylesheets = '
    <link rel="stylesheet" href="../css/lesson-base.css">';

    $lessonNumber = '403'; // lesson number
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
                    Editing Files with Nano
                </h1>

                <section class="lesson-section">
                    <h2>Using the nano Command</h2>
                    <p>
                       nano is a straightforward command-line text editor. It displays
                        on-screen shortcuts at the bottom of the window, 
                        making it ideal for novice studentswho need to edit server files 
                        (like index.html or .htaccess) directly over SSH.
                    </p>

                    <h3>Example</h3>
                    <div class="command-example">
                        <pre><code>nano index.html </code></pre>
                    </div>

                    <h3>Expected Output</h3>
                    <div class="command-output">
                        <pre>an HTML file is created and or opened ready to edit </pre>
                    </div>
                </section>

                <section class="lesson-section">
                    <h2>How to exit a nano editer</h2>
                    <pre><code>Ctrl + X</code></pre>
                </section>

                <section class="lesson-section">
                    <h2>How to save changes in nano</h2>
                    <pre><code>Ctrl + O</code></pre> 
                </section>
                
                 <section class="lesson-section">
                    <h2>How to find text inside of a nano editer</h2>
                    <pre><code>Ctrl + W</code></pre> 
                </section>

                <section class="common-mistakes">
                    <h2>Common Mistakes</h2>
                    <ul>
                        <li>
                            Confusing Ctrl + O  with Ctrl + S: Ctrl + O is the standard.
                            shortcut to save changes in nano, and pressing Enter afterward confirms
                            the filename.
                        </li>
                        <li>
                           Forgetting to confirm the filename on WriteOut: Pressing Ctrl + O opens.
                           the file-name prompt at the bottom, so you still have to press Enter to
                           actually write the file.
                        </li>
                        
                    </ul>
                </section>

                <section class="practice-exercise">
                    <h2>Try It Yourself!</h2>
                    <ol>
                        <li>Open or create a file by running nano index.html</li>
                        <li>Type a short line of HTML text into the editor.</li>
                        <li>Save your changes using Ctrl + O (WriteOut) and confirm the filename.</li>
                        <li>Exit nano using Ctrl + X</li>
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
                       href="./lesson402.php">
                        Previous
                    </a>

                    <!-- Next lesson routing is not yet -->
                    <a class="next-button"
                       href="./lesson404.php">
                        Next
                    </a>

                </nav>

            </article>

        </div>
    </main>

    <?php include($level."includes/site-footer.php"); ?>

</body>
</html>
