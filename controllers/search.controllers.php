<?php
session_start();


require_once $_SERVER['DOCUMENT_ROOT'] . '/models/search.models.php';
try {

    $user_search = array_keys($_POST)[0];
    if (!$user_search) {
        return http_response_code(400);
    };

    $search = new search();

    $results = $search->searchUsers($user_search);

    if (!$results) {
        http_response_code(404);
        return;
    };

    echo json_encode($results);
} catch (Exception $e) {
    echo "error $e";
    return;
};
