<?php
include "functions.php";

$login = requireLogin();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $posts = getPosts($login);
    unset($posts[$_POST["id"]]);
    savePosts($login, $posts);
}
header("Location: index.php");
