<?php
session_start();

require_once $_SERVER['DOCUMENT_ROOT'] . '/models/tweet.models.php';
try {

    $tweets = new tweet();

    if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
        parse_str(file_get_contents("php://input"), $data);
        if (!$data["tweet_id"]) return http_response_code(400);
        $results = $tweets->delete_tweet($data["tweet_id"], $_SESSION["id"]);
        if (!$results) return http_response_code(500);
        echo json_encode($results);
    }
    
    if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET["user"])) {
        $results = $tweets->user_timeline_fetch($_SESSION["id"]);
        if (!$results) return http_response_code(404);
        echo json_encode($results);
    } else if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $results = $tweets->timeline_fetch($_SESSION["id"]);
        if (!$results) return http_response_code(404);
        echo json_encode($results);
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        if (!$_POST["message"]) return http_response_code(400);

        $imgs_paths = [];

        if (isset($_FILES['image'])) {

            $images = $_FILES['image'];

            for ($i = 0; $i < count($images['name']); $i++) {
                $name = $images['name'][$i];
                // $type = $images['type'][$i];
                // $size = $images['size'][$i];
                $tmp_name = $images['tmp_name'][$i];

                $uuid = uniqid();
                $ext = pathinfo($name, PATHINFO_EXTENSION);

                if ($ext === "mp4" || $ext === "jpg" || $ext === "png" || $ext === "jpeg") {
                } else {
                    return http_response_code(400);
                }

                $filename = "{$uuid}.{$ext}";
                $path = $_SERVER['DOCUMENT_ROOT'] . "/assets/tweet_images/";
                $dest_file = $path . $filename;

                move_uploaded_file($tmp_name, $dest_file);

                $imgs_paths[] = $filename;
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
