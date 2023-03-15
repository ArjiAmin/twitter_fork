<?php
session_start();


// require_once $_SERVER['DOCUMENT_ROOT'] . '/models/user.models.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/models/tweet.models.php';
try {
    $tweets = new tweet();

    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $results = $tweets->timeline_fetch();
        if (!$results) return http_response_code(404);
        echo json_encode($results);
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        if (!$_POST["message"]) return http_response_code(400);

        $imgs_paths = [];

        if ($_FILES['image']) {

            $images = $_FILES['image'];

            for ($i = 0; $i < count($images['name']); $i++) {
                $name = $images['name'][$i];
                // $type = $images['type'][$i];
                // $size = $images['size'][$i];
                $tmp_name = $images['tmp_name'][$i];


                $uuid = uniqid();
                $ext = pathinfo($name, PATHINFO_EXTENSION);
                $filename = "{$uuid}.{$ext}";

                $path = $_SERVER['DOCUMENT_ROOT'] . "/assets/tweet_images/{$filename}";
                move_uploaded_file($tmp_name, $path);

                $imgs_paths[] = $path;
            }
        }

        $results = $tweets->tweet($_SESSION["id"], $_POST["message"], $imgs_paths);
        if (!$results) return http_response_code(404);
        echo json_encode($results);
    }
} catch (Exception $e) {
    echo "error $e";
    return;
};
