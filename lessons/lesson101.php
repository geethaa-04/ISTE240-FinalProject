
<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_name("cub_quest");
	    session_start();
    }

    $title = "Secure Shell Remote Login | Cub Quest";
    $level = "../";
    $stylesheets = '
    <link rel="stylesheet" href="../css/lesson-base.css">';

    $lessonNumber = '101'; // lesson number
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
                    Secure Shell Remote Login
                </h1>

                <section class="lesson-section">
                    <h2>Servers</h2>
                    <p>
                        Often times in the real world, you will not have direct access to a computer or system
                        you need to make changes to files on it, such as the people.rit.edu server.
                    </p>
                </section>

                <section class="lesson-section">
                    <h2>Using the ssh Command</h2>
                    <p>
                        The cd command stands for "Secure Shell". It establishes an encrypted, 
                        secure command-line connection to a remote server. RIT Web & Mobile students use 
                        ssh to access their university host accounts (people.rit.edu) to publish and 
                        manage website files.
                    </p>

                    <p>
                        Syntax Format: ssh username@hostname
                    </p>

                    <h3>Example</h3>
                    <div class="command-example">
                        <pre><code>ssh abc1234@people.rit.edu</code></pre>
                    </div>

                    <h3>Expected Output</h3>
                    <div class="command-output">
                        <pre>The terminal should output a successful connection line(s)</pre>
                    </div>
                </section>

                <section class="common-mistakes">
                    <h2>Common Mistakes</h2>
                    <ul>
                        <li>
                            Permission denied (publickey,password): Caused by typing the incorrect server password or user ID.
                        </li>
                    </ul>
                </section>

                <section class="practice-exercise">
                    <h2>Try It Yourself!</h2>
                    <ol>
                        <li>Open your terminal.</li>
                        <li>ssh into people.rit.edu with your RIT username</li>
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
                       href="lesson102.php">
                        Next
                    </a>

                </nav>

            </article>

        </div>
    </main>

    <?php include($level."includes/site-footer.php"); ?>

</body>
</html>
