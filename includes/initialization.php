<?php 
    
?>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>
        <?php echo($title); ?>
    </title>
    <link rel="stylesheet" href="<?php echo($level); ?>css/styles.css">
    <link rel="stylesheet" href="<?php echo($level); ?>css/site-footer.css">
    <link rel="stylesheet" href="<?php echo($level); ?>css/site-header.css">
    <link rel="stylesheet" href="<?php echo($level); ?>css/site-nav.css">
    <?php 
        echo($stylesheets);
    ?>
    <script src="<?php echo($level); ?>js/questionMonitor.js" defer></script>
    <script src="<?php echo($level); ?>js/quiz.js" defer></script>
    <script src="<?php echo($level); ?>js/sidebarcollapsible.js" defer></script>
    <script defer> 
        const level = "<?php echo($level); ?>php/";
    </script>
</head>