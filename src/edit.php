<?php
include "functions.php";

$login = requireLogin();
$posts = getPosts($login);
$id = $_GET["id"] ?? "";
$error = "";

// шукаємо запис серед записів цього користувача
if (!isset($posts[$id])) {
    header("Location: index.php");
    exit;
}
$post = $posts[$id];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $post["title"] = trim($_POST["title"]);
    $post["text"] = trim($_POST["text"]);

    if ($post["title"] === "" || $post["text"] === "") {
        $error = "Заповніть заголовок і текст.";
    } else {
        $posts[$id] = $post;
        savePosts($login, $posts);
        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Редагування запису</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Мій блог</h1>
        <nav>
            <a href="index.php">До блогу</a>
        </nav>
    </header>

    <main class="card">
        <h2>Редагування запису</h2>
        <?php if ($error !== ""): ?>
            <p class="error"><?= $error ?></p>
        <?php endif; ?>
        <form method="post" action="edit.php?id=<?= $id ?>">
            <label for="title">Заголовок</label>
            <input type="text" id="title" name="title" value="<?= htmlspecialchars($post["title"]) ?>">
            <label for="text">Текст</label>
            <textarea id="text" name="text" rows="6"><?= htmlspecialchars($post["text"]) ?></textarea>
            <button type="submit">Зберегти</button>
        </form>
    </main>

    <footer>
        <p>ІДЗ 1. PHP, Блог</p>
    </footer>
</body>
</html>
