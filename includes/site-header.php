<?php 

?>

<header class="site-header">
        <a class="site-name" href="<?php echo($level);?>index.php">
            Cub Quest
        </a>
        <nav class="site-nav" aria-label="Main">
            <ul>
                
                <li>
                    <a href="<?php echo($level);?>index.php"
                       class="active"
                       aria-current="page"><div class="site-nav-button">Home</div></a>
                </li>
                
                <li><a href="<?php echo($level);?>topics.php"><div class="site-nav-button">Topics</div></a></li>
                <li><a href="<?php echo($level);?>playground.php"><div class="site-nav-button">Playground</div></a></li> <!-- Terminal -->
                <li><a href="<?php echo($level);?>about_us.php"><div class="site-nav-button">About Us</div></a></li>
                <li><a href="<?php echo($level);?>login.php" class="login-link">Login</a></li>
            </ul>
        </nav>
    </header>