<?php
session_start();
?>
<html>
    <head>
        <title>Education</title>
        <link rel="stylesheet" href="css/reset.css">
        <link rel="stylesheet" href="css/style.css">
        <link href="https://fonts.googleapis.com/css2?family=Playfair+Display&display=swap" rel="stylesheet">
    </head>
    <body id="education">
        <header>
            <h1>Education</h1>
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
                <div class="educationImages">
                    <figure>
                        <img src="images/qmul.png" alt="Photo of Queen Mary University of London">
                    </figure>
                    <figure>
                        <img src="images/bgs.png" alt="Photo of Burnham Grammar School">
                    </figure>
                </div>
                <table>
                        <tr>
                            <th>Institution</th>
                            <th>Course and Grades</th>
                            <th>Years</th>
                        </tr>

                        <tr>
                            <td>Queen Mary University of London</td>
                            <td>BSc Computer Science, 67% average for semester 1</td>
                            <td>2025 to 2028</td>
                        </tr>

                        <tr>
                            <td>Burnham Grammar School</td>
                            <td>A Levels, A*AA in Further Maths, Maths and Physics</td>
                            <td>2023 to 2025</td>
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