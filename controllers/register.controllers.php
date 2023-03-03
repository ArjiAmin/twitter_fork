<?php

session_start();

require_once $_SERVER['DOCUMENT_ROOT'] . '/models/user.models.php';
try {

    $email = $_POST["email"];
    $name = $_POST["name"];
    $username = $_POST["username"];
    $password = $_POST["password"];

    $birthday = $_POST["birthday"];
    $biography = $_POST["biography"];

    if (!$email) {
        echo "invalid email";
        return;
    };

    if (!$username || strlen($username) < 3) {
        echo "invalid username";
        return;
    };

    if (!$password) {
        echo "invalid password";
        return;
    };

    $mandatory = [$email, $username, $birthday, $password];

    for ($i = 0; $i < count($mandatory); $i++) {
        if (!$mandatory[$i]) return http_response_code(400);
    };


    $users = new users();

    if ($users->username_exists($username)) {
        echo "username exists";
        return;
    };

    if ($users->mail_exists($email)) {
        echo "mail exists";
        return;
    };

    $users->set_user($email, $username, $birthday, $password, $biography, $name);

    echo "ok";
} catch (Exception $e) {
    echo "error $e";
    return;
};
