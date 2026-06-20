<?php
session_start();
require_once "database.php";

$email = $_POST["email"];
$password = $_POST["password"];

$sql = "SELECT * FROM users WHERE email = '$email' AND password = '$password'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $_SESSION["loggedIn"] = true;
    header("Location: addEntry.php");
    exit();
} else {
    header("Location: index.php?error=invalid");
    exit();
}
?>