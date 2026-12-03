
<!DOCTYPE html>
<html lang="en">
<?php 
    $title = 'Introduction | Cub Quest';
    $level = './'; // how many directories down from index? ("../" or "./" or "../../" etc.)
    $stylesheets = '
    <link rel="stylesheet" href="css/home.css">'; // stylesheet for specific web page content when needed

    include("includes/initialization.php"); 
?>

<body>
    <!-- <a class="skip-link" href="#main-content">
        Skip to main content
    </a> -->
    <!--shared header structure-->
    <?php include("includes/site-header.php"); ?>

    <?php include("includes/site-nav.php"); ?>

    <main id="main-content">
        <section id="home" class="hero">
            <!--left: slogan-->
            <div class="hero-heading">
                <h1 class="hero-title">
                    Navigate.<br>
                    Create.<br>
                    Command.<br>
                    Repeat!
                </h1>
                <a class="get-started"
                   href="introductionTest.php">
                    Get Started
                </a>
            </div>
            <!--senter: roro-->
            <div class="hero-mascot">
                <img class="mascot"
                     src="images/roro.png"
                     alt="Roro, the Cub Quest tiger mascot">
            </div>
            <!--right: description -->
            <div class="hero-description">
                <h2>Welcome to Cub Quest!</h2>
                <p>
                    Learning UNIX doesn't have to be
                    complicated! Join Roro on an
                    interactive adventure to discover
                    the command line.
                </p>
                <p>
                    Explore beginner-friendly lessons,
                    practice useful commands, and
                    test your knowledge with quizzes.
                </p>
            </div>
            <!--decorative doodles-->
            <img class="doodle doodle-eyes"
                 src="images/eyes.png"
                 alt="" aria-hidden="true">
            <img class="doodle doodle-peace"
                 src="images/peace.png"
                 alt="" aria-hidden="true">
            <img class="doodle doodle-boom"
                 src="images/boom.png"
                 alt="" aria-hidden="true">
            <img class="doodle doodle-cap"
                 src="images/gradcap.png"
                 alt="" aria-hidden="true">
        </section>
    </main>

    <?php include("includes/site-footer.php"); ?>
</body>
</html>
