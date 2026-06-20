<?php
session_start();
?>
<html>
    <head>
        <title>My Portfolio</title>
        <link rel="stylesheet" href="css/reset.css">
        <link rel="stylesheet" href="css/style.css">
        <link href="https://fonts.googleapis.com/css2?family=Playfair+Display&display=swap" rel="stylesheet">
    </head>
    <body id="home">
        <header>
            <h1>Mohammed Shazaib Mirza</h1>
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
        <main>
            <article>
                <h2>About me</h2>
                <section>
                    <figure>
                        <img src="images/profile.jpeg" alt="Photo of Mohammed Shazaib Mirza">
                        <figcaption>Aspiring cyber security professional</figcaption>
                    </figure>
                    <p>
                        My name is Mohammed Shazaib Mirza and I am an undergraduate student studying Computer Science 
                        at Queen Mary University of London. My course also includes a year in industry, which I hope 
                        will add to my skills which allow me to enter the sector of cyber security.
                    </p>
                </section>
            </article>
            <aside>
                <h2>Blog Login</h2>
                <form action="loginProcess.php" method="post">
                    <p>
                    <label for="email">Email:</label><br>
                    <input type="email" id="email" name="email" required>
                    </p>
                    <p>
                    <label for="password">Password:</label><br>
                    <input type="password" id="password" name="password" required>
                    </p>
                    <p>
                    <input type="submit" value="Login">
                    </p>
                </form>
                <?php
                if (isset($_GET["error"]) && $_GET["error"] === "invalid") {
                    echo "<p>Invalid login details.</p>";
                }
                ?>
            </aside>
        </main>
        <footer>
            <hr />
            <p><i>Copyright © Mohammed Shazaib Mirza</i></p>
        </footer>
    </body>
</html>