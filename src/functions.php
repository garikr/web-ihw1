<?php
session_start();
date_default_timezone_set("Europe/Kyiv");

// список користувачів: логін => хеш пароля
function getUsers() {
    $users = [];
    if (file_exists("data/users.txt")) {
        foreach (file("data/users.txt", FILE_IGNORE_NEW_LINES) as $line) {
            [$login, $hash] = explode(":", $line);
            $users[$login] = $hash;
        }
    }

    return $users;
}

// додавання користувача в кінець файлу
function addUser($login, $password) {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    file_put_contents("data/users.txt", "$login:$hash\n", FILE_APPEND | LOCK_EX);
}

// вхід: запам'ятовуємо логін у сесії
function logIn($login) {
    session_regenerate_id(true);
    $_SESSION["login"] = $login;
    header("Location: index.php");
    exit;
}

// без входу перенаправляємо на сторінку входу
function requireLogin() {
    if (!isset($_SESSION["login"])) {
        header("Location: login.php");
        exit;
    }

    return $_SESSION["login"];
}

// записи користувача: id => запис
function getPosts($login) {
    $posts = [];
    if (file_exists("data/posts_$login.txt")) {
        foreach (file("data/posts_$login.txt") as $line) {
            $post = json_decode($line, true);
            $id = $post["id"] ?? md5($line); // у старих записів немає id
            $posts[$id] = $post;
        }
    }

    return $posts;
}

// один запис - один рядок файлу
function postToLine($post) {
    return json_encode($post, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE) . "\n";
}

// додавання запису в кінець файлу
function addPost($login, $title, $text) {
    $post = ["id" => uniqid(), "date" => date("d.m.Y H:i"), "title" => $title, "text" => $text];
    file_put_contents("data/posts_$login.txt", postToLine($post), FILE_APPEND | LOCK_EX);
}

// перезапис файлу після зміни або видалення запису
function savePosts($login, $posts) {
    $lines = array_map("postToLine", $posts);
    file_put_contents("data/posts_$login.txt", $lines, LOCK_EX);
}

// збереження аватарки, повертає текст помилки або порожній рядок
function saveAvatar($login, $file) {
    $types = [IMAGETYPE_JPEG => "jpg", IMAGETYPE_PNG => "png", IMAGETYPE_GIF => "gif", IMAGETYPE_WEBP => "webp"];

    if ($file["error"] === UPLOAD_ERR_NO_FILE) {
        return "Виберіть файл.";
    }
    if ($file["error"] !== UPLOAD_ERR_OK) {
        return "Файл не завантажено. Максимальний розмір 10 МБ.";
    }
    $info = getimagesize($file["tmp_name"]);
    if (!$info || !isset($types[$info[2]])) {
        return "Потрібне зображення JPG, PNG, GIF або WebP.";
    }

    // видаляємо стару аватарку
    foreach (glob("avatars/$login.*") as $old) {
        unlink($old);
    }
    move_uploaded_file($file["tmp_name"], "avatars/$login." . $types[$info[2]]);

    return "";
}

// аватарка або перша літера логіна
function avatar($login) {
    $files = glob("avatars/$login.*");
    if ($files) {
        return "<img class=\"avatar\" src=\"$files[0]?" . filemtime($files[0]) . "\" alt=\"\">";
    }

    return "<span class=\"avatar\">" . strtoupper($login[0]) . "</span>";
}
