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
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home / Twitter</title>

    <!-- Css -->
    <link rel="stylesheet" href="style.css">

    <!-- Fonts -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/css/all.min.css">

    <!-- Fonts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>

    <!-- Ajax -->
    <script src="https://code.jquery.com/jquery-3.3.1.min.js" integrity="sha256-FgpCb/KJQlLNfOu91ta32o/NMZxltwRo8QtmkMRdAu8=" crossorigin="anonymous" defer></script>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">


    <!-- Scripts -->
    <script src="script.js" defer></script>
    <script src="requests.js" defer></script>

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

            <a>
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
            <a>
                <i class="far fa-list-alt"></i>
                <span>Lists</span>
            </a>
            <a>
                <img src="<?= $_SERVER['TWITTER_URL'] . "/views/avatars/" . "default_profile_400x400.png" ?>" alt="">
                <span><?php echo "@" . $_SESSION['username']; ?></span>
            </a>
            <a id="logout">
                <i class="fas fa-plug" href="<?= $_SERVER['TWITTER_URL'] . "/controllers/logout.controllers.php"; ?>"></i>
                <span>Disconnect</span>
            </a>
            <a href="#inp" class="left-tweet">
                Tweet
            </a>
        </div>
        <div class="mid">
            <div class="mid-1">
                <h2>Home</h2>
                <i class="fas fa-star-of-life"></i>
            </div>
            <div class="mid-2">
                <div class="mid-2-1">
                    <img class="img" src="<?= $_SERVER['TWITTER_URL'] . "/views/avatars/" . "default_profile_400x400.png" ?>" alt="">
                </div>
                <div class="mid-2-2">
                    <div class="mid-input">
                        <input class="inp" id="inp" type="text" placeholder="What's happening?">
                    </div>
                    <div class="mid-icon">
                        <div>
                            <i class="far fa-image"></i>
                            <span>GIF</span>
                            <i class="fas fa-poll-h"></i>
                            <i class="far fa-smile"></i>
                        </div>
                        <div>
                            <i class="far fa-circle cr"></i>
                            <i class="fas fa-plus pl"></i>
                            <a class="mid-tweet">Tweet</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tweet flx">
                <div class="tweet-1">
                    <img class="img" src="<?= $_SERVER['TWITTER_URL'] . "/views/avatars/" . "default_profile_400x400.png" ?>" alt="">
                </div>
                <div class="tweet-2">
                    <div class="t-1">
                        <span class="name">Turko</span>
                        <span class="uname">@TurkoSharko</span>
                        <span class="uname">7s</span>
                    </div>
                    <div class="t-2">
                        <span class="content-2">Lorem ipsum dolor sit amet.</span>
                    </div>
                    <div class="t-3">
                        <i class="far fa-comment"></i>
                        <i class="fas fa-retweet rt"></i>
                        <i class="far fa-heart fav"></i>
                        <i class="fas fa-external-link-alt"></i>
                    </div>
                </div>
            </div>

            <section id="tweets">
                <div class="tweet tb">
                    <div class="tweet-1">
                        <img class="img" src="<?= $_SERVER['TWITTER_URL'] . "/views/avatars/" . "default_profile_400x400.png" ?>" alt="">
                    </div>
                    <div class="tweet-2">
                        <div class="t-1">
                            <span class="name">Turko</span>
                            <span class="uname">@TurkoSharko</span>
                            <span class="uname">39s</span>
                        </div>
                        <div class="t-2">
                            <span class="content">Ptn j'ai envie de bouffer la table</span>
                        </div>
                        <div class="t-3">
                            <i class="far fa-comment"></i>
                            <i class="fas fa-retweet rt"></i>
                            <i class="far fa-heart fav"></i>
                            <i class="fas fa-external-link-alt"></i>
                        </div>
                    </div>
                </div>

                <div class="tweet tb">
                    <div class="tweet-1">
                        <img class="img" src="<?= $_SERVER['TWITTER_URL'] . "/views/avatars/" . "default_profile_400x400.png" ?>" alt="">
                    </div>
                    <div class="tweet-2">
                        <div class="t-1">
                            <span class="name">Turko</span>
                            <span class="uname">@TurkoSharko</span>
                            <span class="uname">3m</span>
                        </div>
                        <div class="t-2">
                            <span class="content">Demain soir y'a blue lock ptn <span style="color:#00acee ">#Kawaii</span>
                            </span>
                        </div>
                        <div class="t-3">
                            <i class="far fa-comment"></i>
                            <i class="fas fa-retweet rt"></i>
                            <i class="far fa-heart fav"></i>
                            <i class="fas fa-external-link-alt"></i>
                        </div>
                    </div>
                </div>


                <div class="tweet tb">
                    <div class="tweet-1">
                        <img class="img" src="<?= $_SERVER['TWITTER_URL'] . "/views/avatars/" . "default_profile_400x400.png" ?>" alt="">
                    </div>
                    <div class="tweet-2">
                        <div class="t-1">
                            <span class="name">Turko</span>
                            <span class="uname">@TurkoSharko</span>
                            <span class="uname">3m</span>
                        </div>
                        <div class="t-2">
                            <span class="content">Demain soir y'a blue lock ptn <span style="color:#00acee ">#Kawaii</span>
                            </span>
                        </div>
                        <div class="t-3">
                            <i class="far fa-comment"></i>
                            <i class="fas fa-retweet rt"></i>
                            <i class="far fa-heart fav"></i>
                            <i class="fas fa-external-link-alt"></i>
                        </div>
                    </div>
                </div>
                <div class="tweet tb">
                    <div class="tweet-1">
                        <img class="img" src="<?= $_SERVER['TWITTER_URL'] . "/views/avatars/" . "default_profile_400x400.png" ?>" alt="">
                    </div>
                    <div class="tweet-2">
                        <div class="t-1">
                            <span class="name">Turko</span>
                            <span class="uname">@TurkoSharko</span>
                            <span class="uname">3m</span>
                        </div>
                        <div class="t-2">
                            <span class="content">Demain soir y'a blue lock ptn <span style="color:#00acee ">#Kawaii</span>
                            </span>
                        </div>
                        <div class="t-3">
                            <i class="far fa-comment"></i>
                            <i class="fas fa-retweet rt"></i>
                            <i class="far fa-heart fav"></i>
                            <i class="fas fa-external-link-alt"></i>
                        </div>
                    </div>
                </div>
                <div class="tweet tb">
                    <div class="tweet-1">
                        <img class="img" src="<?= $_SERVER['TWITTER_URL'] . "/views/avatars/" . "default_profile_400x400.png" ?>" alt="">
                    </div>
                    <div class="tweet-2">
                        <div class="t-1">
                            <span class="name">Turko</span>
                            <span class="uname">@TurkoSharko</span>
                            <span class="uname">3m</span>
                        </div>
                        <div class="t-2">
                            <span class="content">Demain soir y'a blue lock ptn <span style="color:#00acee ">#Kawaii</span>
                            </span>
                        </div>
                        <div class="t-3">
                            <i class="far fa-comment"></i>
                            <i class="fas fa-retweet rt"></i>
                            <i class="far fa-heart fav"></i>
                            <i class="fas fa-external-link-alt"></i>
                        </div>
                    </div>
                </div>
                <div class="tweet tb">
                    <div class="tweet-1">
                        <img class="img" src="<?= $_SERVER['TWITTER_URL'] . "/views/avatars/" . "default_profile_400x400.png" ?>" alt="">
                    </div>
                    <div class="tweet-2">
                        <div class="t-1">
                            <span class="name">Turko</span>
                            <span class="uname">@TurkoSharko</span>
                            <span class="uname">3m</span>
                        </div>
                        <div class="t-2">
                            <span class="content">Demain soir y'a blue lock ptn <span style="color:#00acee ">#Kawaii</span>
                            </span>
                        </div>
                        <div class="t-3">
                            <i class="far fa-comment"></i>
                            <i class="fas fa-retweet rt"></i>
                            <i class="far fa-heart fav"></i>
                            <i class="fas fa-external-link-alt"></i>
                        </div>
                    </div>
                </div>
                <div class="tweet tb">
                    <div class="tweet-1">
                        <img class="img" src="<?= $_SERVER['TWITTER_URL'] . "/views/avatars/" . "default_profile_400x400.png" ?>" alt="">
                    </div>
                    <div class="tweet-2">
                        <div class="t-1">
                            <span class="name">Turko</span>
                            <span class="uname">@TurkoSharko</span>
                            <span class="uname">3m</span>
                        </div>
                        <div class="t-2">
                            <span class="content">Demain soir y'a blue lock ptn <span style="color:#00acee ">#Kawaii</span>
                            </span>
                        </div>
                        <div class="t-3">
                            <i class="far fa-comment"></i>
                            <i class="fas fa-retweet rt"></i>
                            <i class="far fa-heart fav"></i>
                            <i class="fas fa-external-link-alt"></i>
                        </div>
                    </div>
                </div>
                <div class="tweet tb">
                    <div class="tweet-1">
                        <img class="img" src="<?= $_SERVER['TWITTER_URL'] . "/views/avatars/" . "default_profile_400x400.png" ?>" alt="">
                    </div>
                    <div class="tweet-2">
                        <div class="t-1">
                            <span class="name">Turko</span>
                            <span class="uname">@TurkoSharko</span>
                            <span class="uname">3m</span>
                        </div>
                        <div class="t-2">
                            <span class="content">Demain soir y'a blue lock ptn <span style="color:#00acee ">#Kawaii</span>
                            </span>
                        </div>
                        <div class="t-3">
                            <i class="far fa-comment"></i>
                            <i class="fas fa-retweet rt"></i>
                            <i class="far fa-heart fav"></i>
                            <i class="fas fa-external-link-alt"></i>
                        </div>
                    </div>
                </div>
                <div class="tweet tb">
                    <div class="tweet-1">
                        <img class="img" src="<?= $_SERVER['TWITTER_URL'] . "/views/avatars/" . "default_profile_400x400.png" ?>" alt="">
                    </div>
                    <div class="tweet-2">
                        <div class="t-1">
                            <span class="name">Turko</span>
                            <span class="uname">@TurkoSharko</span>
                            <span class="uname">3m</span>
                        </div>
                        <div class="t-2">
                            <span class="content">Demain soir y'a blue lock ptn <span style="color:#00acee ">#Kawaii</span>
                            </span>
                        </div>
                        <div class="t-3">
                            <i class="far fa-comment"></i>
                            <i class="fas fa-retweet rt"></i>
                            <i class="far fa-heart fav"></i>
                            <i class="fas fa-external-link-alt"></i>
                        </div>
                    </div>
                </div>

                <div class="tweet tb">
                    <div class="tweet-1">
                        <img class="img" src="<?= $_SERVER['TWITTER_URL'] . "/views/avatars/" . "default_profile_400x400.png" ?>" alt="">
                    </div>
                    <div class="tweet-2">
                        <div class="t-1">
                            <span class="name">Turko</span>
                            <span class="uname">@TurkoSharko</span>
                            <span class="uname">3m</span>
                        </div>
                        <div class="t-2">
                            <span class="content">Demain soir y'a blue lock ptn <span style="color:#00acee ">#Kawaii</span>
                            </span>
                        </div>
                        <div class="t-3">
                            <i class="far fa-comment"></i>
                            <i class="fas fa-retweet rt"></i>
                            <i class="far fa-heart fav"></i>
                            <i class="fas fa-external-link-alt"></i>
                        </div>
                    </div>
                </div>

                <div class="tweet tb">
                    <div class="tweet-1">
                        <img class="img" src="<?= $_SERVER['TWITTER_URL'] . "/views/avatars/" . "default_profile_400x400.png" ?>" alt="">
                    </div>
                    <div class="tweet-2">
                        <div class="t-1">
                            <span class="name">Turko</span>
                            <span class="uname">@TurkoSharko</span>
                            <span class="uname">3m</span>
                        </div>
                        <div class="t-2">
                            <span class="content">Demain soir y'a blue lock ptn <span style="color:#00acee ">#Kawaii</span>
                            </span>
                        </div>
                        <div class="t-3">
                            <i class="far fa-comment"></i>
                            <i class="fas fa-retweet rt"></i>
                            <i class="far fa-heart fav"></i>
                            <i class="fas fa-external-link-alt"></i>
                        </div>
                    </div>
                </div>

                <div class="tweet tb">
                    <div class="tweet-1">
                        <img class="img" src="<?= $_SERVER['TWITTER_URL'] . "/views/avatars/" . "default_profile_400x400.png" ?>" alt="">
                    </div>
                    <div class="tweet-2">
                        <div class="t-1">
                            <span class="name">Turko</span>
                            <span class="uname">@TurkoSharko</span>
                            <span class="uname">3m</span>
                        </div>
                        <div class="t-2">
                            <span class="content">Demain soir y'a blue lock ptn <span style="color:#00acee ">#Kawaii</span>
                            </span>
                        </div>
                        <div class="t-3">
                            <i class="far fa-comment"></i>
                            <i class="fas fa-retweet rt"></i>
                            <i class="far fa-heart fav"></i>
                            <i class="fas fa-external-link-alt"></i>
                        </div>
                    </div>
                </div>

                <div class="tweet tb">
                    <div class="tweet-1">
                        <img class="img" src="<?= $_SERVER['TWITTER_URL'] . "/views/avatars/" . "default_profile_400x400.png" ?>">
                    </div>
                    <div class="tweet-2">
                        <div class="t-1">
                            <span class="name">Turko</span>
                            <span class="uname">@TurkoSharko</span>
                            <span class="uname">3m</span>
                        </div>
                        <div class="t-2">
                            <span class="content">Demain soir y'a blue lock ptn <span style="color:#00acee ">#Kawaii</span>
                            </span>
                        </div>
                        <div class="t-3">
                            <i class="far fa-comment"></i>
                            <i class="fas fa-retweet rt"></i>
                            <i class="far fa-heart fav"></i>
                            <i class="fas fa-external-link-alt"></i>
                        </div>
                    </div>
                </div>

                <div class="tweet tb">
                    <div class="tweet-1">
                        <img class="img" src="<?= $_SERVER['TWITTER_URL'] . "/views/avatars/" . "default_profile_400x400.png" ?>" alt="">
                    </div>
                    <div class="tweet-2">
                        <div class="t-1">
                            <span class="name">Turko</span>
                            <span class="uname">@TurkoSharko</span>
                            <span class="uname">3m</span>
                        </div>
                        <div class="t-2">
                            <span class="content">Demain soir y'a blue lock ptn <span style="color:#00acee ">#Kawaii</span>
                            </span>
                        </div>
                        <div class="t-3">
                            <i class="far fa-comment"></i>
                            <i class="fas fa-retweet rt"></i>
                            <i class="far fa-heart fav"></i>
                            <i class="fas fa-external-link-alt"></i>
                        </div>
                    </div>
                </div>

                <div class="tweet tb">
                    <div class="tweet-1">
                        <img class="img" src="<?= $_SERVER['TWITTER_URL'] . "/views/avatars/" . "default_profile_400x400.png" ?>" alt="">
                    </div>
                    <div class="tweet-2">
                        <div class="t-1">
                            <span class="name">Turko</span>
                            <span class="uname">@TurkoSharko</span>
                            <span class="uname">3m</span>
                        </div>
                        <div class="t-2">
                            <span class="content">Demain soir y'a blue lock ptn <span style="color:#00acee ">#Kawaii</span>
                            </span>
                        </div>
                        <div class="t-3">
                            <i class="far fa-comment"></i>
                            <i class="fas fa-retweet rt"></i>
                            <i class="far fa-heart fav"></i>
                            <i class="fas fa-external-link-alt"></i>
                        </div>
                    </div>
                </div>

                <div class="tweet tb">
                    <div class="tweet-1">
                        <img class="img" src="<?= $_SERVER['TWITTER_URL'] . "/views/avatars/" . "default_profile_400x400.png" ?>" alt="">
                    </div>
                    <div class="tweet-2">
                        <div class="t-1">
                            <span class="name">Turko</span>
                            <span class="uname">@TurkoSharko</span>
                            <span class="uname">3m</span>
                        </div>
                        <div class="t-2">
                            <span class="content">Demain soir y'a blue lock ptn <span style="color:#00acee ">#Kawaii</span>
                            </span>
                        </div>
                        <div class="t-3">
                            <i class="far fa-comment"></i>
                            <i class="fas fa-retweet rt"></i>
                            <i class="far fa-heart fav"></i>
                            <i class="fas fa-external-link-alt"></i>
                        </div>
                    </div>
                </div>

            </section>

        </div>
        <div class="right">
            <div id="search-twitter">

                <div class="r-inp">
                    <i class="fas fa-search"></i>
                    <input class="search" type="text" id="search" placeholder="Search Twitter">
                </div>

                <div class="collection">
                    <div class="search-results">Banane</div>
                    <div class="search-results">banane</div>
                </div>
            </div>

            <div class="gundem">
                <div class="g-1">
                    <h2>Trends for you</h2>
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
            <div class="oneri">
                <div class="o-1">
                    <h2>Who to follow</h2>
                </div>
                <div class="o-div">
                    <div class="o-ic">
                        <img class="img" src="<?= $_SERVER['TWITTER_URL'] . "/views/avatars/" . "default_profile_400x400.png" ?>" alt="">
                        <div>
                            <span class="o-name">Elon musk...</span>
                            <span class="o-uname">@ElonMusk</span>
                        </div>
                    </div>
                    <a class="follow">Follow</a>
                </div>
                <div class="o-div">
                    <div class="o-ic">
                        <img class="img" src="<?= $_SERVER['TWITTER_URL'] . "/views/avatars/" . "default_profile_400x400.png" ?>" alt="">
                        <div>
                            <span class="o-name">Bing Chilling</span>
                            <span class="o-uname">@John_Cena_off</span>
                        </div>
                    </div>
                    <a class="follow">Follow</a>
                </div>
                <div class="o-div">
                    <div class="o-ic">
                        <img class="img" src="<?= $_SERVER['TWITTER_URL'] . "/views/avatars/" . "default_profile_400x400.png" ?>" alt="">
                        <div>
                            <span class="o-name">Elden Ring</span>
                            <span class="o-uname">@Fromsoftware</span>
                        </div>
                    </div>
                    <a class="follow">Follow</a>
                </div>
                <div class="o-div more last">
                    <a class="m-2">Show more</a>
                </div>
            </div>
        </div>
    </section>
</body>

</html>