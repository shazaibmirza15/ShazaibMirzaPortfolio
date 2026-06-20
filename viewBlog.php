<?php
session_start();
require_once "database.php";

$month = "";

if (isset($_GET["month"])) {
    $month = $_GET["month"];
}

if ($month !== "") {
    $sql = "SELECT * FROM posts WHERE DATE_FORMAT(created_at, '%Y-%m') = '$month'";
} else {
    $sql = "SELECT * FROM posts";
}

$result = $conn->query($sql);

$posts = [];

while ($row = $result->fetch_assoc()) {
    $posts[] = $row;
}

usort($posts, function($a, $b) {
    return strtotime($b["created_at"]) <=> strtotime($a["created_at"]);
});
?>

<html>
    <head>
        <title>View Blog</title>
        <link rel="stylesheet" href="css/reset.css">
        <link rel="stylesheet" href="css/style.css">
        <link href="https://fonts.googleapis.com/css2?family=Playfair+Display&display=swap" rel="stylesheet">
    </head>

    <body>
        <header>
            <h1>View Blog</h1>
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
                
                <form action="viewBlog.php" method="get" class="filterForm">
                    <label for="month">Filter by month:</label> 
                    <input type="month" id="month" name="month"> 
                    <button type="submit">Filter</button> 
                    <a href="viewBlog.php">Show all</a> 
                </form>
                
                <?php
                if (count($posts) === 0) {
                    echo "<p>No blog posted.</p>";
                } else {
                    foreach ($posts as $post) {
                        echo "<section class='blog-post'>";
                        echo "<h2>" . htmlspecialchars($post["title"]) . "</h2>";
                        echo nl2br(htmlspecialchars($post["content"]));
                        echo "<p><i>Posted on " . $post["created_at"] . "</i></p>"; 
                        echo "</section>";
                    }
                }
                ?>
            </article>
        </main>

        <footer>
            <hr>
            <p><i>Copyright © Mohammed Shazaib Mirza</i></p>
        </footer>
    </body>
</html>