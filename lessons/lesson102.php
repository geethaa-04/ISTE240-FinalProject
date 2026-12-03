
<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_name("cub_quest");
	    session_start();
    }

    $title = "Secure Copy File Transfer | Cub Quest";
    $level = "../";
    $stylesheets = '
    <link rel="stylesheet" href="../css/lesson-base.css">';

    $lessonNumber = '102'; // lesson number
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
                    Secure Copy File Transfer
                </h1>

                <section class="lesson-section">
                    <h2>Transfering Files</h2>
                    <p>
                        Apart from just logging in, being able to transfer files made in your local computer (local
                        being physically accessible) to the server is also incredibly important.
                    </p>
                </section>

                <section class="lesson-section">
                    <h2>Using the scp Command</h2>
                    <p>
                        The scp command stands for "secure copy".
                        It transfers files across network hosts using SSH encryption. It is used to 
                        upload local website files (like .html, .css, images) directly from a personal 
                        computer to a remote web hosting directory.
                    </p>

                    <p>
                        Syntax Format: scp [options] source user@host:destination
                    </p>

                    <h3>Example</h3>
                    <div class="command-example">
                        <pre><code>scp index.html abc1234@people.rit.edu:~/public_html/ </code></pre>
                    </div>

                    <h3>Expected Output</h3>
                    <div class="command-output">
                        <pre>Upload index.html from a local machine to the remote web server people.rit.edu in a folder
                            called public_html
                        </pre>
                    </div>
                </section>

                <section class="lesson-section">
                    <h2>Downloading with scp</h2>
                    <p>
                        Apart from uploading, scp can also download by reversing source and destination to
                        having the source from the server and destination to a path within the local computer
                    </p>

                    <p>
                        Syntax Format: scp [options] user@host:source destination
                    </p>

                    <div class="command-example">
                        <pre><code>scp abc1234@people.rit.edu:~/public_html/assets/img.png ./</code></pre>
                    </div>

                    <h3>Expected Output</h3>
                    <div class="command-output">
                        <pre>The file img.png within the remote server is downloaded to your local computer</pre>
                    </div>
                </section>

                <section>
                    <h2>Dealing with Folders</h2>
                    <p>
                        So far, the commands we have sent can only allow the transfer of single files. In
                        order to allow for folders to be transfered, we need to use the -r option
                    </p>

                    <div class="command-example">
                        <pre><code>scp -r abc1234@people.rit.edu:~/public_html/assets ./</code></pre>
                    </div>

                    <h3>Expected Output</h3>
                    <div class="command-output">
                        <pre>The folder assets within the remote server is downloaded to your local computer</pre>
                    </div>
                </section>

                <section class="common-mistakes">
                    <h2>Common Mistakes</h2>
                    <ul>
                        <li>
                            Forgetting the trailing colon (:) after the remote host name when specifying destination paths.
                        </li>
                    </ul>
                </section>

                <section class="practice-exercise">
                    <h2>Try It Yourself!</h2>
                    <ol>
                        <li>Open your terminal.</li>
                        <li>Send a file from your computer to people.rit.edu</li>
                        <li>Retrieve the file you just sent but download it to a new location</li>
                        <li>Send a folder with files from your computer to people.rit.edu</li>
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
                       href="./lesson101.php">
                        Previous
                    </a>

                    <!-- Next lesson routing is not yet -->
                    <a class="next-button"
                       href="networking_quiz.php">
                        Next
                    </a>

                </nav>

            </article>

        </div>
    </main>

    <?php include($level."includes/site-footer.php"); ?>

</body>
</html>
