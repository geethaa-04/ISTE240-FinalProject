
<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_name("cub_quest");
	    session_start();
    }
    

    $title = "Relative and Absolute Paths | Cub Quest";
    $level = "../";
    $stylesheets = '
    <link rel="stylesheet" href="../css/lesson-base.css">';

    $lessonNumber = '201'; // lesson number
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
                    Relative and Absolute Paths
                </h1>

                
                <section class="lesson-section">
                    <h2>Filesystem Structure and Location</h2>
                    <p>
                        Paths are an essential part of any filesystem, as they dictate where files and 
                        directories are located within it. Directory is the technical term for folders one
                        would typically find in a graphical based filesystem like File Explorer in Windows.
                        There are two types of paths used, being the Absolute and Relative paths.
                    </p>
                </section>

                <section class="lesson-section">
                    <p>
                        The Relative Path starts from your or a file's current location, or directory. 
                        This means it isn't fixed to a single point, and paths to different files can vary from 
                        directory to directory.
                    </p>
                    <p>
                        A use of the Relative Path is for setting up references to another file from one. If, for example,
                        a file "index.html" within "home/projecta/index.html" wants to reference the "style.css" file within
                        "home/projectb/css/style.css", the path from index.html to style.css would be "../projectb/css/style.css",
                        where "../" means to move to the previous directory.
                    </p>
                    <p>
                        To map out the path, one would first start from being in "home/projecta/" as that is where index.html
                        is located. Then by moving up with "../", one would now enter the "home/" directory. From there,
                        one would enter the "home/projectb/" directory, then finally to "home/projectb/css/" where style.css can
                        finally be found and referenced.
                    </p>
                </section>

                <section class="lesson-section">
                    <p>
                        In contrast, The Absolute path
                        starts from the <strong>root</strong> (/). The root is the upper-most layer
                        of the filesystem, and all directories and files within the filesystem have
                        their paths branch upwards from there. An example of this would be the location
                        of your Home Directory, being /home/[username]. 
                    </p>
                    <p>
                        A use of the Absolute path other than getting your bearings on where you are current located
                        and what directories stand between you and the root is to <a href="./lesson301.php">move to any 
                        location</a> regardless of your current position. Say you were in an unknown location and just
                        want to cd to Documents. Instead of moving around with ../ in hopes of finding where you want to go, 
                        if you already know the absolute path
                        beforehand you can just use <pre><code>cd /home/[your username]/Documents</code></pre> to move
                        to there in one command (assuming you are on a Linux system).
                    </p>
                </section>

                <section class="lesson-section">
                    <p>
                        One way to tell whether or not a path is Absolute or Relative is if it starts with a <strong>/</strong>
                        or not, as it signifies the root.
                    </p>
                </section>

                <!-- <section class="common-mistakes">
                    <h2>Common Mistakes</h2>
                    <ul>
                        <li>
                            Losing Track of location
                        </li>
                    </ul>
                </section> -->

                <section class="practice-exercise">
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
                       href="paths_quiz.php">
                        Next
                    </a>

                </nav>

            </article>

        </div>
    </main>

    <?php include($level."includes/site-footer.php"); ?>

</body>
</html>
