<?php
include "functions.php";

$login = requireLogin();
$title = "";
$text = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST["title"]);
    $text = trim($_POST["text"]);

    if ($title === "" || $text === "") {
        $error = "Заповніть заголовок і текст.";
    } else {
        addPost($login, $title, $text);
        header("Location: index.php");
        exit;
    }
}

$posts = array_reverse(getPosts($login), true); // нові зверху
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мій блог</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Мій блог</h1>
        <nav>
            <a href="avatar.php" class="photo" title="Змінити аватарку"><?= avatar($login) ?></a>
            <span><?= $login ?></span>
            <a href="logout.php">Вийти</a>
        </nav>
    </header>

    <main>
        <section class="card">
            <h2>Новий запис</h2>
            <?php if ($error !== ""): ?>
                <p class="error"><?= $error ?></p>
            <?php endif; ?>
            <form method="post" action="index.php">
                <label for="title">Заголовок</label>
                <input type="text" id="title" name="title" value="<?= htmlspecialchars($title) ?>">
                <label for="text">Текст</label>
                <textarea id="text" name="text" rows="4"><?= htmlspecialchars($text) ?></textarea>
                <button type="submit">Додати запис</button>
            </form>
        </section>

        <h2>Мої записи (<?= count($posts) ?>)</h2>
        <?php if (count($posts) === 0): ?>
            <p>Записів поки немає.</p>
        <?php endif; ?>
        <?php foreach ($posts as $id => $post): ?>
            <article class="card">
                <time><?= $post["date"] ?></time>
                <h3><?= htmlspecialchars($post["title"]) ?></h3>
                <p><?= nl2br(htmlspecialchars($post["text"])) ?></p>
                <form method="post" action="delete.php" class="actions" onsubmit="return confirm('Видалити запис?')">
                    <a href="edit.php?id=<?= $id ?>" class="button">Змінити</a>
                    <input type="hidden" name="id" value="<?= $id ?>">
                    <button type="submit" class="delete">Видалити</button>
                </form>
            </article>
        <?php endforeach; ?>
    </main>

    <footer>
        <p>ІДЗ 1. PHP, Блог</p>
    </footer>
</body>
</html>
