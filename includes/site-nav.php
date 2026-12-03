<?php
    // classes:
    // #sidebar — Main sidebar container for navigating topics and lessons.
	// .sidebar-toggle — Button that opens or collapses the sidebar.
	// .sidebar-menu — Contains the list of topics and lessons.
	// .sidebar-topic — Represents a main UNIX topic category.
	// .sidebar-subtopic — Represents an individual lesson within a topic.
	// .sidebar-quiz-link — Directs users to a topic's quiz.
?>

<nav id="sidebar">
    <button type="button" class="sidebar-toggle" id="sidebar-toggle" onclick="expandAndRetract()">></button>
    <ol class="sidebar-menu" id="sidebar-menu">
        <li class="sidebar-topic"><h3>Networking</h3></li>
        <li class="sidebar-subtopic"><a href="<?php echo($level); ?>lesson101.php">Secure Shell Remote Login</a></li>
        <li class="sidebar-subtopic"><a href="<?php echo($level); ?>lesson102.php">Secure Copy File Transfer</a></li>
        <li class="sidebar-quiz-link"><a href="<?php echo($level); ?>networking_quiz.php">Take Quiz!</a></li>

        <li class="sidebar-topic"><h3>Absolute and Relative Paths</h3></li>
        <li class="sidebar-subtopic"><a href="<?php echo($level); ?>lesson201.php">Secure Shell Remote Login</a></li>
        <li class="sidebar-quiz-link"><href="<?php echo($level); ?>paths_quiz.php">Take Quiz!</a></li>

        <li class="sidebar-topic"><h3>Basic Commands</h3></li>
        <li class="sidebar-subtopic"><a href="<?php echo($level); ?>lesson301.php">Navigating Directories</a></li>
        <li class="sidebar-subtopic"><a href="<?php echo($level); ?>lesson302.php">Listing Directory Contents</a></li>
        <li class="sidebar-subtopic"><a href="<?php echo($level); ?>lesson303.php">Printing Working Directory</a></li>
        <li class="sidebar-subtopic"><a href="<?php echo($level); ?>lesson304.php">Creating Directories</a></li>
        <li class="sidebar-subtopic"><a href="<?php echo($level); ?>lesson305.php">Removing Files and Directories</a></li>
        <li class="sidebar-quiz-link"><a href="?php echo($level); ?>basic_commands_quiz.php">Take Quiz!</a></li>

        <li class="sidebar-topic"><h3>Text Processing</h3></li>
        <li class="sidebar-subtopic"><a href="<?php echo($level); ?>lesson401.php">Viewing File Contents</a></li>
        <li class="sidebar-subtopic"><a href="<?php echo($level); ?>lesson402.php">Searching Text Patterns</a></li>
        <li class="sidebar-subtopic"><a href="<?php echo($level); ?>lesson403.php">Editing files with Nano</a></li>
        <li class="sidebar-subtopic"><a href="<?php echo($level); ?>lesson404.php">Advanced Editing with Vim</a></li>
        <li class="sidebar-quiz-link"><a href="?php echo($level); ?>processing_quiz.php">Take Quiz!</a></li>

        <li class="sidebar-topic"><h3>File Permissions</h3></li>
        <li class="sidebar-subtopic"><a href="<?php echo($level); ?>lesson501.php">Changing File Permissions</a></li>
        <li class="sidebar-subtopic"><a href="<?php echo($level); ?>lesson502.php">Changing File Ownership</a></li>
        <li class="sidebar-quiz-link"><a href="?php echo($level); ?>file_permissions_quiz.php">Take Quiz!</a></li>
    </ol>
</nav>