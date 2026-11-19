<?php 
    header("Cross-Origin-Opener-Policy: same-origin");
    header("Cross-Origin-Embedder-Policy: require-corp");
?>

<?php 
  $level = "./"; //TEMPORARY FOR TESTING PURPOSES
?>

<!--Add the terminal.css stylesheet!-->

<section class="terminal-container">
  <pre id="console"></pre>
  <script src="<?php echo($level); ?>js/cheerpxterminal.js" type="module"></script>
</section>
