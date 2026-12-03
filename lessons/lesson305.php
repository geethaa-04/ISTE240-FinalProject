
<?php
    session_name("cub_quest");
	session_start();

    $title = "Navigating Directories | Cub Quest";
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
                        The ls command stands for "Print Working Directory".
                        It shows the <strong>absolute</strong> path from the directory you
                        are currently in.
                    </p>
                    <p>
                        By an Absolute Path, it means the path printed out with <em>pwd</em>
                        starts from the <strong>root</strong> (/). The root is the bottom-most layer
                        of the filesystem, and all directories and files within the filesystem have
                        their paths branch upwards from there. An example of this would be the location
                        of your Home Directory, being /home/[username]. 
                    </p>
                    <p>
                        A use of the Absolute path other than getting your bearings on where you are current located
                        and what directories stand between you and the root is to <a href="./lesson301.php">move to any 
                        location</a> regardless of your current position. Say you were in an unknown location and just
                        want to cd to Documents. Instead of moving around with ../ and listing out the files when you
                        change locations in hopes of finding where you want to go, if you already know the absolute path
                        beforehand you can just use <pre><code>cd /home/[your username]/Documents</code></pre> to move
                        to there in one command (assuming you are on a Linux system).
                    </p>
                    <p>
                        Another path type than an Absolute Path is a Relative Path, which you would have encountered
                        back in the lesson on <a href="./lesson301.php">Navigating Directories</a>. For instance, 
                        you were in a directory "Images" located within your home directory, you could issue a
                        <a href="./lesson301.php"><pre><code>cd ../</code></pre></a> as a <strong>Relative</strong> path 
                        from your current location to back out of "Images" into "Home" (~).
                    </p>
                    <p>
                        One way to tell whether or not a path is Absolute or Relative is if it starts with a <strong>/</strong>
                        or not, as it signifies the root.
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
                        <input class="submit-button" type="submit" id="q1" name="1" value="Completed Exercise" answered-correctly="false">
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
