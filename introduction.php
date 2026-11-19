<!DOCTYPE html>
<html lang="en">

<?php 
    $title = 'Introduction | Cub Quest';
    $level = './'; // how many directories down from index? ("../" or "./" or "../../" etc.)
    $stylesheets = '
    <link rel="stylesheet" href="css/styles.css">'; // stylesheet for specific web page content when needed

    include("includes/initialization.php"); // head include
?>

<body>
  <a class="skip-link" href="#introduction">Skip to main content</a>

  <header class="site-header">
    <a class="site-name" href="index.html">Cub Quest</a>
    <nav class="site-nav" aria-label="Main">
      <ul>
        <li><a href="index.html">Home</a></li>
        <li><a href="topics.html">Topics</a></li>
        <li><a href="about.html">About Us</a></li>
        <li><a href="help.html">Help</a></li>
      </ul>
    </nav>
  </header>

<nav id="sidebar">
    <button type="button" class="sidebar-toggle">></button>
    <ol class="sidebar-menu">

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

  <main id="introduction">
    <div class="intro-header">
      <h1 class="intro-title">Introduction</h1>
      <img class="mascot" src="images/roro.png" alt="Roro, the orange tiger cub mascot, waving and looking super cute!!">
    </div>

    <div class="intro-grid">
      <article class="intro-card">
        <h2>What?</h2>
        <p>Cub Quest is an interactive tutorial that teaches the UNIX command line from scratch.</p>
        <p>You will learn how to move around folders, create and change files, manage them, and edit text with Vim or Nano.</p>
      </article>

      <article class="intro-card">
        <h2>Why?</h2>
        <p>Web servers run on UNIX. To upload and manage your own  website, you need to know a few commands!</p>
        <p>You do not need to have used a command line before.</p>
      </article>

      <article class="intro-card">
        <h2>How?</h2>
        <p>Each topic has short lessons with pictures of real commands, followed by a quiz.</p>
        <p>Try each command in a terminal as you go. The quizzes explain every answer and track your streak of correct answers.</p>
      </article>
    </div>

    <section class="requirements">
      <h2 id="requirements-heading">What you need</h2>
      <div class="requirements-list">
        <div>
          <h3>Software</h3>
          <ul>
            <li>A terminal (Terminal on Mac, Windows Terminal, or a Linux shell)</li>
            <li>A text editor</li>
            <li>A modern browser (Chrome, Firefox, Safari, or Edge)</li>
          </ul>
        </div>
        <div>
          <h3>Materials</h3>
          <ul>
            <li>A computer with an internet connection</li>
            <li>Your RIT login, if you want to practice on the RIT web server</li>
          </ul>
        </div>
        <div>
          <h3>Prerequisites</h3>
          <ul>
            <li>None. If you can open folders and files on your computer, you are ready.</li>
          </ul>
        </div>
      </div>
    </section>

    <div class="next-wrap">
      <a class="next-button" href="topics.html">Start the first topic</a>
    </div>
  </main>
</body>

<?php 
    include("includes/site-footer.php");
?>

</html>