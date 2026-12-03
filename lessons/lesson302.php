
<?php
    session_name("cub_quest");
	session_start();

    $title = "Navigating Directories | Cub Quest";
    $level = "../";
    $stylesheets = '
    <link rel="stylesheet" href="../css/lesson-base.css">';

    $lessonNumber = '301'; // lesson number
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
                    Listing Directory Contents
                </h1>

                Detailed Overview: The ls (list) command displays the contents of a directory. By default, running ls prints a simple list of visible file names. Adding command flags allows you to reveal hidden files (files starting with a dot .), view detailed file permissions, file sizes, and modification dates. Code Examples: ls — List visible files in the current folder. ls -la — List all files including hidden files with detailed information. Common Flags & Options: -a — Shows all files, including hidden dotfiles (e.g., .htaccess). -l — Displays detailed long-format output (permissions, owner, size, and date). -h — Prints file sizes in human-readable formats (e.g., KB, MB) when used with -l. Common Errors & Pitfalls: ls: cannot access 'folder_name': No such file or directory: Triggered when attempting to inspect a directory path that does not exist.

                <section class="lesson-section">
                    <h2>Listing Contents?</h2>
                    <p>
                        As the command line terminal does not show
                        much information without being told to,
                        if we want to see the contents within the directory we
                        <a href="./lesson301">cd</a> into, we need to intentionally
                        tell the terminal to <em>list it out</em>.
                    </p>
                </section>

                <section class="lesson-section">
                    <h2>Using the ls Command</h2>
                    <p>
                        The ls command means "list".
                        It allows you to list out files and subdirectories located within 
                        the current or specified directory. With the help of certain
                        [options], you can also see hidden files, along with changing
                        up how the list is displayed within the terminal.
                    </p>

                    <p>
                        Syntax Format: ls [options] [directory] 
                    </p>

                    <h3>Example</h3>
                    <div class="command-example">
                        <pre><code>ls</code></pre>
                    </div>

                    <h3>Expected Output</h3>
                    <div class="command-output">
                        <pre>The names of all non-hidden files in the current directory</pre>
                    </div>
                </section>

                <section class="lesson-section">
                    <h2>Long Listing</h2>
                    <p>
                        To show more detailed information on each file within the 
                        directory or a specified directory, use the [option] <em>-l</em> after the <em>ls</em>
                        command. Do note that all <a href="./lesson301.php">directory locations</a> are based on your current 
                        <a href="./lesson301.php">directory location</a>.
                    </p>

                    <h3>Example</h3>
                    <div class="command-example">
                        <pre><code>ls -l</code></pre>
                    </div>

                    <h3>Expected Output</h3>
                    <div class="command-output">
                        <pre>The names of all non-hidden files in the current directory, 
                            like the previous example, but also other metadata such as the
                            date of last modification, size of file, 
                            <a href="./lesson501.php">permissions, and who owns the file</a></pre>
                    </div>
                </section>

                <section class="lesson-section">
                    <h2>Showing all files</h2>
                    <p>
                        To show all files, including hidden files within the directory,
                        use the [option] <em>-a</em> after the <em>ls</em> command. Hidden
                        files are files that start with a <em>.</em> for their name. Though
                        they have many uses, this lesson will not be going over them for the
                        sake of simplicity, but you may search it up in your own free time if 
                        you so wish.
                    </p>

                    <div class="command-example">
                        <pre><code>ls -a</code></pre>
                    </div>
                </section>

                <section class="lesson-section">
                    <h2>"Human-Readable" Formatting and Mixing Options</h2>
                    <p>
                        "Human-Readable" in the context of ls means to make the certain parameters,
                        being just the size of the file, more easy to read by showing GB (Gigabytes),
                        MB (Megabytes), KB (Kilobytes) or just the Bytes when appropriate to round 
                        instead of only listing out the exact Byte size of the files. This requires the
                        <em>-lh</em> [option], where <em>-l</em> is the standard long list and the <em>h</em>
                        specifies the "Human-Readable" output modification.
                    </p>
                    <p>
                        This kind of option mixing does not depend on order, and is not limited to just two
                        options. As such, <em>-hl</em> works the same as <em>-lh</em>, and <em>-alh</em> 
                        and <em>-lah</em> will not throw any errors.
                    </p>

                    <div class="command-example">
                        <pre><code>ls -lh</code></pre>
                    </div>
                </section>

                <section class="common-mistakes">
                    <h2>Common Mistakes</h2>
                    <ul>
                        <li>
                            Inputting the wrong path to the target directory 
                        </li>
                        <li>
                            Forgetting -a when searching for a hidden file
                        </li>
                        <li>
                            Not using -l when wanting to view more detailed file
                            metadata information
                        </li>
                    </ul>
                </section>

                <section class="practice-exercise">
                    <h2>Try It Yourself!</h2>
                    <ol>
                        <li>Open your <a href="<?php echo($level); ?>playground.php" target="_blank">terminal</a>.</li>
                        <li>Navigate to your Documents directory.</li>
                        <li>List out your files</li>
                        <li>View the size your files</li>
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
                       href="topics.html">
                        Previous
                    </a>

                    <!-- Next lesson routing is not yet -->
                    <a class="next-button"
                       href="lesson303.php">
                        Next
                    </a>

                </nav>

            </article>

        </div>
    </main>

    <?php include($level."includes/site-footer.php"); ?>

</body>
</html>
