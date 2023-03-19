<?php
session_start();

require_once $_SERVER['DOCUMENT_ROOT'] . '/models/search.models.php';

try {



    $hashtag_search = $_POST["hashtag"];
    if (!$hashtag_search) {
        return http_response_code(400);
    }


    $hashtag_search = ltrim($hashtag_search, '#');

    $search = new Search();

    $results = $search->searchHashtags($hashtag_search);

    if (!$results) {
        http_response_code(404);
        return;
    }

    echo json_encode($results);
} catch (Exception $e) {
    echo "error $e";
    return;
}
