<?php
session_start();
?>
<html>
    <head>
        <title>Skills</title>
        <link rel="stylesheet" href="css/reset.css">
        <link rel="stylesheet" href="css/style.css">
        <link href="https://fonts.googleapis.com/css2?family=Playfair+Display&display=swap" rel="stylesheet">
    </head>
    <body id="skills">
        <header>
            <h1>Skills</h1>
            <nav>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="education.php">Education</a></li>
                    <li><a href="portfolio.php">Portfolio</a></li>
                    <li><a href="skills.php">Skills</a></li>
                    <li><a href="addEntry.php">Add Entry</a></li>
                    <li><a href="viewBlog.php">View Blog</a></li>
                    <?php if (isset($_SESSION["loggedIn"])): ?>
                        <li><a href="logout.php">Logout</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </header>
        <article>
            <section>
                <h3>Programming</h3>
                <ul>
                    <li>Java</li>
                    <li>Python</li>
                    <li>HTML</li>
                    <li>CSS</li>
                    <li>OOP</li>
                    <li>Assembly</li>
                </ul>
            </section>

            <section>
                <h3>Other Skills</h3>
                <ul>
                    <li>Problem Solving</li>
                    <li>Logical Thinking</li>
                    <li>Teamwork</li>
                    <li>Microsft Excel</li>
                    <li></li>
                </ul>
            </section>
        </article>
        <footer>
            <hr />
            <p><i>Copyright © Mohammed Shazaib Mirza</i></p>
        </footer>
    </body>
</html>