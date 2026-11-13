<!-- For initializing all CSS files -->
<!-- include this in place of the head section of each page -->
<!-- More specific CSS files can just be linked directly in the page itself -->

<?php 
    $title = 'Change the variable $title!';
    $level = ''; // how many directories down from index? ("../" or "./" or "../../" etc.)
?>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>
        <?php echo($title); ?>
    </title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/site-header.css">
</head>