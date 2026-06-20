<?php
session_start();

if (!isset($_SESSION["loggedIn"])) {
    header("Location: index.php");
    exit();
}

require_once "database.php";

$title = $_POST["title"];
$content = $_POST["content"];

$sql = "INSERT INTO posts (title, content, created_at)
        VALUES ('$title', '$content', NOW())";

if ($conn->query($sql) === TRUE) {
    header("Location: viewBlog.php");
    exit();
} else {
    echo "Error: " . $conn->error;
}
?>
