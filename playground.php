
<!DOCTYPE html>
<html lang="en">
<?php 
    header("Cross-Origin-Opener-Policy: same-origin");
    header("Cross-Origin-Embedder-Policy: require-corp");
    
    session_name("cub_quest");
	session_start();

    $title = 'Introduction | Cub Quest';
    $level = './'; // how many directories down from index? ("../" or "./" or "../../" etc.)
    $stylesheets = '
    <link rel="stylesheet" href="css/terminal.css">'; // stylesheet for specific web page content when needed

    include("includes/initialization.php"); 

    if (!isset($_SESSION['name'])) {
        header("Location: ./login.php");
    }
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
            A full interactable console. It will not save on tab close<br>
            It may take a few moments to load...
        </p>
        <?php include("includes/terminal.php"); ?>
    </main>

    <?php include("includes/site-footer.php"); ?>
</body>
</html>
