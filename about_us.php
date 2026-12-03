<!DOCTYPE html>
<html lang="en">
<?php 
    $title = 'About Us | Cub Quest';
    $level = './'; // how many directories down from index? ("../" or "./" or "../../" etc.)
    $stylesheets = '
    <link rel="stylesheet" href="css/about_us.css">'; // stylesheet for specific web page content when needed

    include("includes/initialization.php"); 
?>

<body class="about-page">
    <!-- <a class="skip-link" href="#about">
        Skip to main content
    </a> -->
    <?php include("includes/site-header.php"); ?>

    <?php include("includes/site-nav.php"); ?>

    <main id="about">
        <!--page heading-->
        <h1 class="about-title">
            About Us - Team 2COOL
        </h1>
        <!--team introduction-->
        <p class="team-introduction">
            Meet the team behind Cub Quest!
        </p>
        <section class="team-list" aria-label="Team members">
            <!--Geetha-->
            <article class="team-member">
                <img class="member-photo"
                     src="images/geetha.jpeg"
                     alt="Team member 1">
                <div class="member-description">
                    <h2>Geetha Yanamala</h2>
                    <h3>Team Role</h3>
                    <p>
                        Blah Blah Blah
                    </p>
                </div>
            </article>

            <!--Alan-->
            <article class="team-member">
                <img class="member-photo"
                     src="images/alan.jpg"
                     alt="Team member 2">

                <div class="member-description">
                    <h2>Alan Liu</h2>
                    <h3>Team Role</h3>
                    <p>
                        Blah Blah Blah
                    </p>
                </div>
            </article>

            <!--Gabi-->
            <article class="team-member">
                <img class="member-photo"
                     src="images/gabi.jpg"
                     alt="Team member 3">
                <div class="member-description">
                    <h2>Gabi Sainthil</h2>
                    <h3>Team Role</h3>
                    <p>
                        Blah Blah Blah
                    </p>
                </div>
            </article>

            <!--Dylan-->
            <article class="team-member">
                <img class="member-photo"
                     src="images/dylan.jpg"
                     alt="Team member 4">
                <div class="member-description">
                    <h2>Dylan Wang</h2>
                    <h3>Team Role</h3>
                    <p>
                        Blah Blah Blah
                    </p>
                </div>

            </article>

            <!--Amber-->
            <article class="team-member">
                <img class="member-photo"
                     src="images/amber.png"
                     alt="Team member 5">
                <div class="member-description">
                    <h2>Amber Khan</h2>
                    <h3>Team Role</h3>
                    <p>
                        Blah Blah Blah
                    </p>
                </div>
            </article>

            <!--Syd-->
            <article class="team-member">
                <img class="member-photo"
                     src="images/syd.jpg"
                     alt="Team member 6">
                <div class="member-description">
                    <h2>Syd Eckert</h2>
                    <h3>Team Role</h3>
                    <p>
                        Blah Blah Blah
                    </p>
                </div>
            </article>
        </section>
    </main>

    <?php include("includes/site-footer.php"); ?>

</body>
</html>