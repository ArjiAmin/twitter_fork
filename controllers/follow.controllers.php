<?php
session_start();

require_once $_SERVER['DOCUMENT_ROOT'] . '/models/user.models.php';
try {

    $users = new users();

    if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET["user_id"])) {
        $results = $users->get_user_from_id($_GET["user_id"]);
        if (!$results) return http_response_code(404);
        echo json_encode($results);
    } else if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        if (!$results) return http_response_code(400);
    }
} catch (Exception $e) {
    echo "error $e";
    return;
};
