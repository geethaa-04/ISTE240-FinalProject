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

    <?php //include("includes/site-nav.php"); ?>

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
                    <h3>Project Manager, Graphic Designer</h3>
                    <p>
                        Hi Party People! My name's Geetha, a final year CIT major with two concentrations 
                        (Networking & Databases) and an immersion in Japanese. I enjoy drawing, interior designing,
                        cooking, crocheting, and picking up extremly difficult tasks (two 21 credit semesters).
                        toodle-oo!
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
                    <h3>UX/Interaction Designer/Database, Note Taker</h3>
                    <p>
                        Hi! I'm Alan, a second-year Computing and Information Technology major 
                        at RIT. I often draw, noodle on the guitar or piano, or debug poorly 
                        written code by yours truly in my spare time.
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
                    <h3>Information Architect, Content Strategist</h3>
                    <p>
                        Hi Hi! My name is Gabi Sainthil a second-year Humanities, 
                        Computing, and Design major at RIT. I am from Long Island, NY and  
                        I love cooking, baking, reading, and watching movies.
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
                    <h3>Information Architect, Content Strategist</h3>
                    <p>
                        My name is Dylan and I'm a second year Humanities, computing, 
                        and design student at RIT! I have two cats and I love to weightlift, 
                        draw, and being in the great outdoors.
                    </p>
                </div>

            </article>

            <!--Amber-->
            <article class="team-member">
                <div class="member-5-frame">
                    <img src="images/amber.jpeg" alt="Team member 5">
                </div>
                <div class="member-description">
                    <h2>Amber Khan</h2>
                    <h3>UX/Interaction Designer</h3>
                    <p>
                        Hi! My name is Amber, and I’m a third-year mobile app development student. 
                        In my free time, I love hanging out with my birds and spending quality time with them.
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
                    <h3>UX/Interaction Designer</h3>
                    <p>
                        Hello! My name is Syd. I’m a third-year Human Centered Computing student at RIT. 
                        I like painting, hiking, old movies, and doing improv.
                    </p>
                </div>
            </article>
        </section>
    </main>

    <?php include("includes/site-footer.php"); ?>

</body>
</html>