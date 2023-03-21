<?php

session_start();

if (!isset($_SESSION['username'])) {
    header('Location: /');
};

if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on')
    $url = "https://";
else
    $url = "http://";
$url .= $_SERVER['HTTP_HOST'];
$_SERVER['TWITTER_URL'] = $url;

$client_avatar = $_SERVER['DOCUMENT_ROOT'] . "/assets/avatars/" . $_SESSION['username'] . ".png";
if (!file_exists($client_avatar)) {
    $client_avatar = $_SERVER['TWITTER_URL'] . "/assets/avatars/default.png";
} else {
    $client_avatar = $_SERVER['TWITTER_URL'] . "/assets/avatars/" . $_SESSION['username'] . ".png";
};

require_once $_SERVER['DOCUMENT_ROOT'] . '/models/user.models.php';

$users = new users();
$results = $users->get_user_from_id($_SESSION["id"]);

if (!$results) {
    echo "<h2>ERROR: 404, THIS PROFILE PAGE WAS NOT FOUND!</h2>";
    return http_response_code(404);
}

$results = $results[0];

$name = $results["name"];
$username = $results["username"];
$created_at = $results["created_at"];
$birthday = $results["birthday"];

if (isset($results["avatar"])) {
    $user_avatar = $_SERVER['TWITTER_URL'] . "/assets/avatars/" . $results['avatar'] . ".png";
} else {
    $user_avatar = $_SERVER['TWITTER_URL'] . "/assets/avatars/default.png";
}

if (isset($results["bio"])) {
    $bio = $results["bio"];
} else {
    $bio = "";
};

if (isset($results["banner"])) {
    $banner = $results["banner"];
} else {
    $banner = "";
};

if (isset($results["location"])) {
    $location = $results["location"] . " | ";
} else {
    $location = "";
};

require_once $_SERVER['DOCUMENT_ROOT'] . '/models/follow.models.php';

$followers = new followers();
$followers_count = $followers->count_followers($results["id"]);
$following_count = $followers->count_following($results["id"]);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile / Twitter</title>

    <!-- Css -->
    <link rel="stylesheet" href="style.css">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/css/all.min.css">

    <!-- Fonts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>

    <!-- Ajax -->
    <script src="https://code.jquery.com/jquery-3.3.1.min.js" integrity="sha256-FgpCb/KJQlLNfOu91ta32o/NMZxltwRo8QtmkMRdAu8=" crossorigin="anonymous" defer></script>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">


    <!-- Scripts -->
    <script src="./scripts/script.js" defer></script>
    <script src="./scripts/tweet_delete.js"></script>
    <script src="./scripts/hashtag_post.js" defer></script>
    <script src="./scripts/date_format.js"></script>
    <script src="./scripts/search_requests.js" defer></script>
    <script src="./scripts/users_requests.js" defer></script>
    <script src="./scripts/tweets_requests.js" defer></script>
    <script src="./scripts/tweet_modal.js" defer></script>
    <script src="./scripts/tweet_post.js" defer></script>

    <!-- dark mode -->
    <script>
        function myFunction() {
            var html = document.querySelector('html');
            html.dataset.bsTheme = html.dataset.bsTheme === 'light' ? 'dark' : 'light';
        }
    </script>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:100,300,300i,400,500,700,900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Montserrat:200,300,400,500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Josefin+Sans|Quicksand:300,400,500|Raleway:200,300,400,500&display=swap" rel="stylesheet">

    <!-- page icon -->
    <link rel="icon" type="image/x-icon" href="/views/favicon.ico">
</head>

<body>
    <section class="main">
        <div class="left">
            <div>
                <i class="fab fa-twitter logo"></i>
            </div>

            <a href="../home/home.php">
                <i class="fas fa-home"></i>
                <span>Home</span>
            </a>
            <a>
                <i class="fas fa-hashtag"></i>
                <span>Explore</span>
            </a>
            <a>
                <i class="far fa-bell"></i>
                <span>Notifications</span>
            </a>
            <a>
                <i class="far fa-envelope"></i>
                <span>Messages</span>
            </a>
            <a>
                <i class="far fa-bookmark"></i>
                <span>Bookmarks</span>
            </a>
            <a onclick="myFunction()">
                <i class="fas fa-moon"></i>
                <span>Dark Mode</span>
            </a>
            <a>
                <img src="<?= $user_avatar ?>">
                <span><?php echo "@" . $_SESSION['username']; ?></span>
            </a>
            <a id="logout">
                <i class="fas fa-plug" href="<?= $_SERVER['TWITTER_URL'] . "/controllers/logout.controllers.php"; ?>"></i>
                <span>Disconnect</span>
            </a>
            <a class="left-tweet">
                Tweet
            </a>
        </div>

        <div class="mid">

            <!-- TWEET MODAL -->
            <div id="myModal" class="modal">
                <div class="modal-content">
                    <span class="modal-close">&times;</span>
                    <div class="mid-2" id="mid-2-modal">
                        <div class="mid-2-1">
                            <img class="img" src="<?= $client_avatar ?>" alt="">
                        </div>
                        <div class="mid-2-2">
                            <div class="mid-input" id="modal-tweet">
                                <label for="tweet-input" id="tweet-preview"></label>
                                <input name="inp" id="tweet-input" placeholder="What's happening?">
                            </div>
                            <div class="mid-icon">
                                <div>
                                    <label for="image-input">
                                        <i class="far fa-image"></i>
                                        <input type="file" id="image-input" name="image[]" accept="image/*" multiple style="display: none;">
                                    </label>
                                    <span><a href="https://tenor.com/" target="_blank">GIF</a></span>
                                    <input type="file" id="image-input" name="image" accept="image/*" style="display: none;">
                                    <i class="far fa-smile"></i>
                                </div>
                                <div>
                                    <i class="far fa-circle cr"></i>
                                    <a class="mid-tweet disabled" id="tweet-btn">Tweet</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- END TWEET -->


            <div class="mid-1">
                <h2>Profile</h2>
                <i class="fas fa-star-of-life"></i>
            </div>

            <section id="user-profile">
                <div style="position: relative; top: 0; left: 0;">
                    <div id="banner" style="background-color: #c9c9c9; min-height: 200px; max-height: 300px">
                        <img src="../../assets/tweet_images/641822a138e66.png" style="max-width: 100%; object-fit: cover; position: relative; top: 0; left: 0;">
                    </div>
                    <img src="<?= $client_avatar ?>" style="position: absolute; width: 130px; border-radius: 50%; top: 80%; left: 5%; border: 4px black solid;">
                </div>
                <div id="profile-text" style="min-height: 200px; padding-top: 30px;">

                    <a class="follow" style="position: absolute; position: absolute; left: 50%; top: 39.9%; font-size: 24px;">Edit</a>
                    <a class="follow" style="position: absolute; position: relative; left: 77%; font-size: 24px;">Follow</a>
                    <h2 style="padding-left: 10px; color: black;"><?= $name ?></h2>
                    <h4 style="padding-left: 10px; color: gray;">@<?= $username ?></h4>

                    <p id="biography" style="margin-left: 10px; font-size: 20px; color: black;"><?= $bio ?></p>
                    <div style="padding-top: 10px; padding-left: 5px; color: gray;">
                    <span><?= $location ?></span>
                    <?php
                    $birthday = date("d-m-Y", strtotime($birthday));?>  
                    <span id="acc_birthday">Birthdate: <?php echo $birthday ?>  -  </span>

                    <span id="acc_creation"><script>document.getElementById("acc_creation").innerHTML = "Account creation: " + fromNow(`<?php echo $created_at ?>`)</script></span>
                </div>

                <div id="followers" style="padding-left: 15px; display: inline-flex;">
                   <h5>Followers: <?php echo $followers_count ?></h5>
                   <h5>&zwnj; &zwnj;  &zwnj;  &zwnj; &zwnj; &zwnj; &zwnj; Following: <?php echo $followers_count ?></h5>
                </div>
                </div>
            </section>

            <section style="border-top: 1px solid #e4e4e4;" id="tweets">

            </section>

        </div>

        <div class="right">

            <div id="search-twitter">
                <div class="r-inp">
                    <i class="fas fa-search"></i>
                    <input class="search" type="text" id="search" placeholder="Search Twitter">
                </div>

                <div class="results" id="results">

                </div>

                <div class="gundem">
                    <div class="g-1">
                        <h2>Top Hashtags</h2>
                        <i class="fas fa-cog"></i>
                    </div>
                    <div class="g-div">
                        <span class="tr">World · Trending</span>
                        <span class="g-content gc-1">Baby foot bientôt interdit</span>
                        <span class="sayi s-1">4.341 Tweet</span>
                    </div>
                    <div class="g-div">
                        <span class="tr">World · Trending</span>
                        <span class="g-content">GitHub > GitLab</span>
                        <span class="sayi">2.011 Tweet</span>
                    </div>
                    <div class="g-div">
                        <span class="tr">World · Trending</span>
                        <span class="g-content">John jones perd</span>
                        <span class="sayi">9.545 Tweet</span>
                    </div>
                    <div class="g-div">
                        <span class="tr">World · Trending</span>
                        <span class="g-content">Gane à perdu...</span>
                        <span class="sayi">1.392 Tweet</span>
                    </div>
                    <div class="g-div">
                        <span class="tr">World · Trending</span>
                        <span class="g-content">SCSS > CSS</span>
                        <span class="sayi">1.370 Tweet</span>
                    </div>
                    <div class="g-div">
                        <a class="more">Show more</a>
                    </div>
                </div>
                <div class="oneri" id="rand_follow">
                    <div class="o-1">
                        <h2>Who to follow</h2>
                    </div>
                    <!-- Three random users -->
                </div>
            </div>
    </section>
</body>

</html>