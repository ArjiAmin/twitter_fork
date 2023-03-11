<?php
session_start();


require_once $_SERVER['DOCUMENT_ROOT'] . '/models/user.models.php';
try {

    $users = new users();
    $results = $users->get_random_users();

    if (!$results) {
        http_response_code(404);
        return;
    };

    echo json_encode($results);
} catch (Exception $e) {
    echo "error $e";
    return;
};