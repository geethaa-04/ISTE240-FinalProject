
<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_name("cub_quest");
	    session_start();
    }

    $title = "Creating Directories | Cub Quest";
    $level = "../";
    $stylesheets = '
    <link rel="stylesheet" href="../css/lesson-base.css">';

    $lessonNumber = '304'; // lesson number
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
                    Creating Directories
                </h1>

                
                <section class="lesson-section">
                    <h2>Organization</h2>
                    <p>
                        As with a standard filesystem, whether digital or physical (in terms of paper documents and 
                        filing cabinets), folders, or more accurately Directories, are indispensible when it comes to
                        organizing your files. A file system where you can't find a file is a rather useless filesystem
                        afterall.
                    </p>
                </section>

                <section class="lesson-section">
                    <h2>Using the mkdir Command</h2>
                    <p>
                        The mkdir command stands for "Make Directory". (By now you might see some slight inconsistencies in
                        the naming scheme. Unfortunately, welcome to this world)
                        It creates a <strong>directory</strong> from a specified path (or your current location, if no path is specified)
                    </p>

                    <p>
                        Syntax Format: mkdir [options] directory_name
                    </p>

                    <h3>Example</h3>
                    <div class="command-example">
                        <pre><code>mkdir css</code></pre>
                    </div>

                    <h3>Expected Output</h3>
                    <div class="command-output">
                        <pre>Creates a directory "css" in your current location</pre>
                    </div>
                    <p>
                        This works the same as if you did mkdir ./css
                    </p>
                </section>

                <section class="lesson-content">
                    <h2>Creating Nested Directories</h2>
                    <p>
                        The act of nesting within UNIX means to be located within a directory. With the
                        -p tag, one can create multiple not-yet-existing directories that are nested.
                    </p>

                    <h3>Example</h3>
                    <div class="command-example">
                        <pre><code>mkdir -p projectA/assets/images </code></pre>
                    </div>

                    <h3>Expected Output</h3>
                    <div class="command-output">
                        <pre>Creates a directory "projectA" in your current location,
                            then assets within projectA/, and finally with images
                            within projectA/assets/images 
                        </pre>
                    </div>
                </section>

                <section class="common-mistakes">
                    <h2>Common Mistakes</h2>
                    <ul>
                        <li>
                            Attempting to create a directory in a non-existant location
                        </li>
                        <li>
                            Creating a directory in the wrong location (pwd and ls first!)
                        </li>
                    </ul>
                </section>

                <section class="practice-exercise">
                    <h2>Try It Yourself!</h2>
                    <ol>
                        <li>Open your <a href="<?php echo($level); ?>playground.php" target="_blank">terminal</a>.</li>
                        <li>Create a directory "MyDirectory" in Home</li>
                        <li>Navigate to into "MyDirectory"</li>
                        <li>Create a directory "layer1" with "layer2" in it in one command</li>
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
                       href="lesson303.php">
                        Previous
                    </a>

                    <!-- Next lesson routing is not yet -->
                    <a class="next-button"
                       href="lesson305.php">
                        Next
                    </a>

                </nav>

            </article>

        </div>
    </main>

    <?php include($level."includes/site-footer.php"); ?>

</body>
</html>
