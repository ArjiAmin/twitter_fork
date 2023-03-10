<?php
session_start();


// require_once $_SERVER['DOCUMENT_ROOT'] . '/models/user.models.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/models/tweet.models.php';
try {

    // $user_search = array_keys($_POST)[0];
    // if (!$user_search) {
    //     return http_response_code(400);
    // };

    $tweets = new tweet();

    // print_r($_SESSION["username"]);

    $results = $tweets->timeline_fetch();

    if (!$results) {
        http_response_code(404);
        return;
    };

    echo json_encode($results);
} catch (Exception $e) {
    echo "error $e";
    return;
};