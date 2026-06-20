<?php
session_start();
?>
<html>
    <head>
        <title>Portfolio</title>
        <link rel="stylesheet" href="css/reset.css">
        <link rel="stylesheet" href="css/style.css">
        <link href="https://fonts.googleapis.com/css2?family=Playfair+Display&display=swap" rel="stylesheet">
    </head>
    <body id="portfolio">
        <header>
            <h1>Portfolio</h1>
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
                <table>
                    <tr>
                        <td>
                            <h3>Paralympics Country Checker</h3>
                            <p>
                                A Java application that checks whether a Paralympic cycling relay team
                                is legal based on disability classification points. The program asks the user
                                for cyclist disability ratings, validates the input, and determines whether the
                                team meets the allowed point limit for the race.
                            </p>
                            <p>
                                <a href="https://github.com/shazaibmirza15/paralympics-country-checker">
                                    View on GitHub
                                </a>
                            </p>
                        </td>
                        <td>
                            <h3>Personal Portfolio Website</h3>
                            <p>
                                A personal portfolio website created using HTML and CSS. This website presents
                                my education, skills, and programming projects. It demonstrates my understanding
                                of semantic HTML structure, navigation between pages, and styling using CSS.
                            </p>
                        </td>
                    </tr>
                </table>
            </section>
        </article>
        <footer>
            <hr />
            <p><i>Copyright © Mohammed Shazaib Mirza</i></p>
        </footer>
    </body>
</html>