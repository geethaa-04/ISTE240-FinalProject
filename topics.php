<!DOCTYPE html>
<html lang="en">
<?php
    session_name("cub_quest");
	session_start();

    $title = "Navigating Directories | Cub Quest";
    $level = "./";
    $stylesheets = '
    <link rel="stylesheet" href="css/lesson-base.css">';

    $lessonNumber = '301'; // lesson number
    $_SESSION['current_lesson'] = (int) $lessonNumber;

    include($level."includes/initialization.php");
?>
<body>

    <?php 
        include("includes/site-header.php"); 
        include("includes/site-nav.php");
    ?>

  <main id="topics">
    <h1 class="topics-title">UNIX Learning Topics</h1>

    <div class="topic-grid">

      <!--1: Networking -->
      <article class="topic-card">
        <div class="topic-icon" aria-hidden="true"></div>
        <h2>Networking</h2>
        <p class="topic-description">
          Connect securely to remote servers and transfer web files over SSH using <code>ssh</code> and <code>scp</code>.
        </p>
        <a href="lessons/lesson101.php" class="start-topic">Start Topic</a>
      </article>
      <br>

      <!--2: Absolute and Relative Paths -->
      <article class="topic-card">
        <div class="topic-icon" aria-hidden="true"></div>
        <h2>Absolute and Relative Paths</h2>
        <p class="topic-description">
          Locate files and directories across the UNIX directory tree starting from root (<code>/</code>) or your current working directory.
        </p>
        <a href="lessons/lesson201.php" class="start-topic">Start Topic</a>
      </article>
      <br>

      <!--3: Basic Commands -->
      <article class="topic-card">
        <div class="topic-icon" aria-hidden="true"></div>
        <h2>Basic Commands</h2>
        <p class="topic-description">
          Navigate, inspect, create, and remove files and directories using <code>cd</code>, <code>ls</code>, <code>pwd</code>, <code>mkdir</code>, and <code>rm</code>.
        </p>
        <a href="lessons/lesson301.php" class="start-topic">Start Topic</a>
      </article>
        <br>

      <!--4: Text Processing -->
      <article class="topic-card">
        <div class="topic-icon" aria-hidden="true"></div>
        <h2>Text Processing</h2>
        <p class="topic-description">
          View file contents, search for text patterns, and edit files directly in the terminal with <code>cat</code>, <code>grep</code>, <code>nano</code>, and <code>vim</code>.
        </p>
        <a href="lessons/lesson401.php" class="start-topic">Start Topic</a>
      </article>
        <br>

      <!--5: File Permissions -->
      <article class="topic-card">
        <div class="topic-icon" aria-hidden="true"></div>
        <h2>File Permissions</h2>
        <p class="topic-description">
          Manage access rights and file ownership on web servers using <code>chmod</code> and <code>chown</code> to prevent permission errors.
        </p>
        <a href="lessons/lesson501.php  " class="start-topic">Start Topic</a>
      </article>

    </div>
  </main>
    <?php include("includes/site-footer.php") ?>

</body>
</html>
