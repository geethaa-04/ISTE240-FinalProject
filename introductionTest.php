<!DOCTYPE html>
<html lang="en">
<?php 
    $title = 'Introduction | Cub Quest';
    $level = './'; // how many directories down from index? ("../" or "./" or "../../" etc.)
    $stylesheets = '
    <link rel="stylesheet" href="css/introduction.css">'; // stylesheet for specific web page content when needed

    include("includes/initialization.php"); 
?>
<body>
  <!-- <a class="skip-link" href="#introduction">Skip to main content</a> -->

  <?php include("includes/site-header.php"); ?>

  <?php include("includes/site-nav.php"); ?>

<main id="introduction">
    <!--introduction heading-->
    <div class="intro-header">
        <h1 class="intro-title">Introduction</h1>
        <img class="mascot"
             src="images/roro.png"
             alt="Roro, the Cub Quest tiger mascot">
    </div>

    <!--decorative graduation cap-->
    <img class="intro-doodle intro-cap"
         src="images/gradcap.png"
         alt="" aria-hidden="true">

    <!--decorative doodles-->
    <img class="intro-doodle intro-peace"
         src="images/peace.png"
         alt="" aria-hidden="true">

    <img class="intro-doodle intro-eyes"
         src="images/eyes.png"
         alt="" aria-hidden="true">

    <!--three introduction cards-->
    <div class="intro-grid">

        <article class="intro-card">
            <h2>What?</h2>
            <p>
                Cub Quest is an interactive tutorial
                that teaches the UNIX command line
                from scratch.
            </p>
            <p>
                You will learn how to move around
                folders, create and change files,
                manage them, and edit text with
                Vim or Nano.
            </p>
        </article>

        <article class="intro-card">
            <h2>Why?</h2>
            <p>
                Web servers run on UNIX. To upload
                and manage your own website, you
                need to know a few commands!
            </p>
            <p>
                You do not need to have used a
                command line before.
            </p>
        </article>

        <article class="intro-card">
            <h2>How?</h2>
            <p>
                Each topic has short lessons with
                pictures of real commands,
                followed by a quiz.
            </p>
            <p>
                Try each command in a terminal as
                you go. The quizzes explain every
                answer and track your streak of
                correct answers.
            </p>
        </article>
    </div>

    <!--requirements section-->
    <section class="requirements"
             aria-labelledby="requirements-heading">

        <h2 id="requirements-heading">
            What you need...
        </h2>

        <div class="requirements-list">

            <div>
                <h3>Software</h3>
                <ul>
                    <li>A terminal (Terminal on Mac,
                        Windows Terminal, or a Linux shell)</li>
                    <li>A text editor</li>
                    <li>A modern browser (Chrome,
                        Firefox, Safari, or Edge)</li>
                </ul>
            </div>

            <div>
                <h3>Materials</h3>
                <ul>
                    <li>A computer with an internet connection</li>
                    <li>Your RIT login, if you want to
                        practice on the RIT web server</li>
                </ul>
            </div>

            <div>
                <h3>Prerequisites</h3>
                <ul>
                    <li>None. If you can open folders and
                        files on your computer, you are ready.</li>
                </ul>
            </div>
        </div>
    </section>

    <div class="next-wrap">
        <a class="next-button" href="topics.html">
            Start the first topic
        </a>
    </div>
</main>

<?php include("includes/site-footer.php"); ?>
</body>
</html>