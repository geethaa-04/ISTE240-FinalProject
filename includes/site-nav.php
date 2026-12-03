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
        <li class="sidebar-topic"><a href="lesson.html">Networking</a></li>
        <li class="sidebar-subtopic"><a href="">Secure Shell Remote Login</a></li>
        <li class="sidebar-subtopic"><a href="">Secure Copy File Transfer</a></li>
        <li class="sidebar-quiz-link"><a href="">Take Quiz!</a></li>

        <li class="sidebar-topic"><a href="">Absolute and Relative Paths</a></li>
        <li class="sidebar-quiz-link"><a href="">Take Quiz!</a></li>

        <li class="sidebar-topic"><a href="">Basic Commands</a></li>
        <li class="sidebar-subtopic"><a href="">Navigating Directories</a></li>
        <li class="sidebar-subtopic"><a href="">Listing Directory Contents</a></li>
        <li class="sidebar-subtopic"><a href="">Printing Working Directory</a></li>
        <li class="sidebar-subtopic"><a href="">Creating Directories</a></li>
        <li class="sidebar-subtopic"><a href="">Removing Files and Directories</a></li>
        <li class="sidebar-quiz-link"><a href="">Take Quiz!</a></li>

        <li class="sidebar-topic"><a href="">Text Processing</a></li>
        <li class="sidebar-subtopic"><a href="">Viewing File Contents</a></li>
        <li class="sidebar-subtopic"><a href="">Searching Text Patterns</a></li>
        <li class="sidebar-subtopic"><a href="">Editing files with Nano</a></li>
        <li class="sidebar-subtopic"><a href="">Advanced Editing with Vim</a></li>
        <li class="sidebar-quiz-link"><a href="">Take Quiz!</a></li>

        <li class="sidebar-topic"><a href="">File Permissions</a></li>
        <li class="sidebar-subtopic"><a href="">Changing File Permissions</a></li>
        <li class="sidebar-subtopic"><a href="">Changing File Ownership</a></li>
        <li class="sidebar-quiz-link"><a href="">Take Quiz!</a></li>
    </ol>
</nav>