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

// записи користувача, нові зверху
function getPosts($login) {
    $posts = [];
    if (file_exists("data/posts_$login.txt")) {
        foreach (file("data/posts_$login.txt") as $line) {
            $posts[] = json_decode($line, true);
        }
    }

    return array_reverse($posts);
}

// додавання запису: один запис - один рядок файлу
function addPost($login, $title, $text) {
    $post = ["date" => date("d.m.Y H:i"), "title" => $title, "text" => $text];
    $line = json_encode($post, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    file_put_contents("data/posts_$login.txt", "$line\n", FILE_APPEND | LOCK_EX);
}
