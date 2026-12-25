<?php
include "functions.php";

$login = requireLogin();
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $error = isset($_FILES["avatar"]) ? saveAvatar($login, $_FILES["avatar"]) : "Файл не завантажено. Максимальний розмір 10 МБ.";
    if ($error === "") {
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
    <title>Аватарка</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Мій блог</h1>
        <nav>
            <a href="index.php">До блогу</a>
        </nav>
    </header>

    <main class="card auth">
        <h2>Аватарка</h2>
        <?= avatar($login) ?>
        <?php if ($error !== ""): ?>
            <p class="error"><?= $error ?></p>
        <?php endif; ?>
        <form method="post" action="avatar.php" enctype="multipart/form-data">
            <label for="avatar">Зображення до 10 МБ</label>
            <input type="file" id="avatar" name="avatar" accept="image/jpeg,image/png,image/gif,image/webp">
            <button type="submit">Зберегти</button>
        </form>
    </main>

    <footer>
        <p>ІДЗ 1. PHP, Блог</p>
    </footer>
</body>
</html>
