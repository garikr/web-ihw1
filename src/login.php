<?php
include "functions.php";

$login = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $login = strtolower(trim($_POST["login"]));
    $users = getUsers();

    if (isset($users[$login]) && password_verify($_POST["password"], $users[$login])) {
        logIn($login);
    }
    $error = "Неправильний логін або пароль.";
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вхід</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Мій блог</h1>
    </header>

    <main class="card auth">
        <h2>Вхід</h2>
        <?php if ($error !== ""): ?>
            <p class="error"><?= $error ?></p>
        <?php endif; ?>
        <form method="post" action="login.php">
            <label for="login">Логін</label>
            <input type="text" id="login" name="login" value="<?= htmlspecialchars($login) ?>">
            <label for="password">Пароль</label>
            <input type="password" id="password" name="password">
            <button type="submit">Увійти</button>
        </form>
        <p>Ще немає акаунта? <a href="register.php">Зареєструватися</a></p>
    </main>

    <footer>
        <p>ІДЗ 1. PHP, Блог</p>
    </footer>
</body>
</html>
