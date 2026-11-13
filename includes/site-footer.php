<?php  
    // classes:
    // required-topics (div containing Required and Extra lists)
    // priority-label (for the h3 labels)
    // topics-label (for the p labels, may be changed to h4)
    // lesson-list (contains both lesson links and a quiz link)
    // lesson-link
    // quiz-link
?>

<footer class="site-footer">
    <ul class="footer-nav" aria-label="Footer">
        <li><a href="index.html">Home</a></li>
        <li>
            <a href="about.html">About Us</a>
        </li>
        <li>
            <a href="help.html">Help</a>
        </li>
        <li>
            <a href="topics.html">Topics</a>
            <div class="required-topics" aria-label="Required Topics">
                <h3 class="priority-label">Required</h3>
                    <ul>
                        <li>
                            <p class="topics-label">Basic Commands</p>
                            <ul class="lesson-list">
                                <li><a href="" class="lesson-link">Navigating Directories</a></li>
                                <li><a href="" class="lesson-link">Listing Directory Contents</a></li>
                                <li><a href="" class="lesson-link">Printing Working Directory</a></li>
                                <li><a href="" class="lesson-link">Creating Directories</a></li>
                                <li><a href="" class="lesson-link">Removing Files and Directories</a></li>
                                <li><a href="" class="quiz-link">Basic Commands Quiz</a></li>
                            </ul>
                        </li>

                        <li>
                            <p class="topics-label">Text Processing</p>
                            <ul class="lesson-list">
                                <li><a href="" class="lesson-link">Viewing File Contents</a></li>
                                <li><a href="" class="lesson-link">Printing Working Directory</a></li>
                                <li><a href="" class="lesson-link">Searching Text Patterns</a></li>
                                <li><a href="" class="lesson-link">Editing Files with Nano</a></li>
                                <li><a href="" class="quiz-link">Text Processing Quiz</a></li>
                            </ul>
                        </li>

                        <li>
                            <p class="topics-label">Networking</p>
                            <ul class="lesson-list">
                                <li><a href="" class="lesson-link">Secure Shell Remote Login</a></li>
                                <li><a href="" class="lesson-link">Secure Copy File Transfer</a></li>
                                <li><a href="" class="quiz-link">Networking Quiz</a></li>
                            </ul>
                        </li>

                        <li>
                            <p class="topics-label">File Permissions</p>
                            <ul class="lesson-list">
                                <li><a href="" class="lesson-link">Changing File Permissions</a></li>
                                <li><a href="" class="lesson-link">Changing File Ownership</a></li>
                                <li><a href="" class="quiz-link">File Permission Quiz</a></li>
                            </ul>
                        </li>
                    </ul>
            </div>
            <div class="extra-topics" aria-label="Extra Topics">
                <h3 class="priority-label">Extra</h3>
                <li><a href="" class="lesson-link">Advanced Editing with Vim</a></li>
                <li><a href="" class="lesson-link">Displaying System Resource Usage</a></li>
                <li><a href="" class="lesson-link">Viewing Process Snapshots</a></li>
                <li><a href="" class="lesson-link">Archiving and Compressing Files</a></li>
                <li><a href="" class="lesson-link">Executing Shell Scripts</a></li>
            </div>
        </li>
    </ul>
</footer>