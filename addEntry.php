<?php
session_start();

if (!isset($_SESSION["loggedIn"])) {
    header("Location: index.php");
    exit();
}

require_once "database.php";

$previewTitle = "";
$previewContent = "";
$showPreview = false;

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["action"]) && $_POST["action"] === "preview") {
    $previewTitle = $_POST["title"];
    $previewContent = $_POST["content"];
    $showPreview = true;
}

$sql = "SELECT * FROM posts";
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
        <title>Add Entry to Blog</title>
        <link rel="stylesheet" href="css/reset.css">
        <link rel="stylesheet" href="css/style.css">
        <link href="https://fonts.googleapis.com/css2?family=Playfair+Display&display=swap" rel="stylesheet">
        <script src="js/validation.js" defer></script>
    </head>
    <body id="addEntry">
        <header>
            <h1>Add Entry to Blog</h1>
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
            <h2>Blog Entry:</h2>
            <p id="formMessage"></p>
            <form class="blog-form" action="addEntry.php" method="post">
                <input type="text" name="title" placeholder="Title" id="title" value="<?php echo htmlspecialchars($previewTitle); ?>">
                <textarea name="content" placeholder="Enter your new blog here" id="content"><?php echo nl2br(htmlspecialchars($previewContent)); ?></textarea>

                <button type="submit" name="action" value="preview">Preview</button>
                <button type="submit" formaction="addPost.php" name="action" value="post">Post</button>
                <button type="button" id="clearButton">Clear</button>
            </form>
            <?php if ($showPreview): ?>
                <section class="blog-preview">
                    <h2>Preview</h2>
                    <h3><?php echo htmlspecialchars($previewTitle); ?></h3>
                    <p><?php echo nl2br(htmlspecialchars($previewContent)); ?></p>
                    <p>If you want to change the entry, edit the form above. If you are happy with it, click Post.</p>
                </section>

                <section class="previous-posts">
                    <h2>Previous Blog Entries</h2>

                    <?php
                    if (count($posts) === 0) {
                        echo "<p>No previous blog entries yet.</p>";
                    } else {
                        foreach ($posts as $post) {
                            echo "<section class='blog-post'>";
                            echo "<h3>" . htmlspecialchars($post["title"]) . "</h3>";
                            echo "<p>" . nl2br(htmlspecialchars($post["content"])) . "</p>";
                            echo "<p><i>Posted on " . $post["created_at"] . "</i></p>";
                            echo "</section>";
                        }
                    }
                    ?>
                </section>
            <?php endif; ?>
            </section>
        </article>
        <footer>
            <hr />
            <p><i>Copyright © Mohammed Shazaib Mirza</i></p>
        </footer>
    </body>
</html>