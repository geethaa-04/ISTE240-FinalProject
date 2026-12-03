
<!DOCTYPE html>
<html lang="en">
<?php 
    $title = 'Introduction | Cub Quest';
    $level = './'; // how many directories down from index? ("../" or "./" or "../../" etc.)
    $stylesheets = '
    <link rel="stylesheet" href="css/terminal.css">'; // stylesheet for specific web page content when needed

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
        <h1>Playground</h1>
        <p>
            A full interactable console.<br>
            It may take a few moments to load...
        </p>
        <?php include("includes/terminal.php"); ?>
    </main>

    <?php include("includes/site-footer.php"); ?>
</body>
</html>
