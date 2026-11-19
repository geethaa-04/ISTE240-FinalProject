<?php 
    // copy the code (don't include this file)
    
    // For initializing all CSS files
    // include this in place of the head section of each page
    // More specific CSS files can just be linked directly in the page itself

    $title = 'Change the variable $title!';
    $level = ''; // how many directories down from index? ("../" or "./" or "../../" etc.)
    $stylesheets = '
    <link rel="stylesheet" href="css/">'; // stylesheet for specific web page content when needed
?>

<?php // put this in place of the <head> tag
    include("includes/initialization.php");
?>

<?php // put this in place of the header
    include("includes/site-header.php")
?>

<?php  // put this in place of the footer
    include("includes/site-footer.php");
?>

<?php  // put this in place of the side nav
    include("includes/site-nav.php");
?>