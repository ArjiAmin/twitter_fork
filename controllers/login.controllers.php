<?php
session_start();

require_once $_SERVER['DOCUMENT_ROOT'] . '/models/user.models.php';
try {

    $username = $_POST["username"];
    $password = $_POST["password"];

    if (!$username || !$password) {
        return http_response_code(400);
    };

    $users = new users();

    if (!$users->username_exists($username)) {
        echo "invalid username";
        return;
    };

    $fetched_user = $users->get_username($username);
    $user_id = $fetched_user[0]["id"];
    $fetched_password = $users->check_password($user_id, $password);

    if (!$fetched_password) {
        echo "invalid password";
        return;
    };

    $arr_cookie_options = array(
        'expires' => time() + 3600, // One hour 
        'path' => '/',
        'domain' => '',
        'secure' => true,
        'httponly' => true,
        'samesite' => 'None'
    );
    // Cookie to keep the user logged in.
    setcookie('session_id', session_id(), $arr_cookie_options);

    $_SESSION['username'] = $username;
    $_SESSION['id'] = $user_id;
    echo "ok";
} catch (Exception $e) {
    echo "error $e";
    return;
};
