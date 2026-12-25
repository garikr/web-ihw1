<?php
include "functions.php";

$login = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $login = strtolower(trim($_POST["login"]));
    $password = $_POST["password"];

    if (!preg_match("/^[a-z0-9_]{3,20}$/", $login)) {
        $error = "Логін: від 3 до 20 латинських літер, цифр або _.";
    } elseif (strlen($password) < 6) {
        $error = "Пароль має містити щонайменше 6 символів.";
    } elseif (isset(getUsers()[$login])) {
        $error = "Такий логін уже зайнятий.";
    } else {
        addUser($login, $password);
        logIn($login);
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Реєстрація</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Мій блог</h1>
    </header>

    <main class="card auth">
        <h2>Реєстрація</h2>
        <?php if ($error !== ""): ?>
            <p class="error"><?= $error ?></p>
        <?php endif; ?>
        <form method="post" action="register.php">
            <label for="login">Логін</label>
            <input type="text" id="login" name="login" value="<?= htmlspecialchars($login) ?>">
            <label for="password">Пароль</label>
            <input type="password" id="password" name="password">
            <button type="submit">Зареєструватися</button>
        </form>
        <p>Уже є акаунт? <a href="login.php">Увійти</a></p>
    </main>

    <footer>
        <p>ІДЗ 1. PHP, Блог</p>
    </footer>
</body>
</html>
