<?php

session_start();

if (!isset($_SESSION['username'])) {
    header('Location: /');
};
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homepage</title>

    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" integrity="sha512-iBBXm8fW90+nuLcSKlbmrPcLa0OT92xO1BIsZ+ywDWZCvqsWgccV3gFoRBv0z+8dLJgyAHIhR35VZc2oM/gI1w==" crossorigin="anonymous" referrerpolicy="no-referrer">

    <!-- CSS -->
    <link rel="stylesheet" href="style.css">

    <!-- Ajax -->
    <script src="https://code.jquery.com/jquery-3.3.1.min.js" integrity="sha256-FgpCb/KJQlLNfOu91ta32o/NMZxltwRo8QtmkMRdAu8=" crossorigin="anonymous" defer></script>

    <link rel="icon" type="image/x-icon" href="/views/favicon.ico">
    <!-- Scripts -->
    <script src="/views/home/requests.js" defer></script>

</head>

<body>
    <?php
    // echo 'Welcome, ' . $_SESSION['username'] . '!<br>';
    ?>

    <div class="col-lg-12 logout-button-container">
        <button type="button" id="logout-btn" class="lougout-btn">LOGOUT</button>
    </div>
    <div class="sidebar">
        <i class="fab fa-twitter"></i>
        <div class="sidebarOption active">
            <span class="material-icons">home</span>
            <h2>Home</h2>
        </div>

        <div class="sidebarOption">
            <span class="material-icons">tag</span>
            <h2>Explore</h2>
        </div>

        <div class="sidebarOption">
            <span class="material-icons"> notifications </span>
            <h2>Notifications</h2>
        </div>
        <div class="sidebarOption">
            <span class="material-icons">chat</span>
            <h2>chat</h2>
        </div>
        <div class="sidebarOption">
            <span class="material-icons">bookmarks</span>
            <h2>Bookmark</h2>
        </div>
        <div class="sidebarOption">
            <span class="material-icons">person</span>
            <h2>Profile</h2>
        </div>
        <div class="sidebarOption">
            <span class="material-icons">more</span>
            <h2>More</h2>
        </div>
        <button class="sidebar__tweet">Tweet</button>
    </div>
    <header>
        <section>
            <nav>
                <ul>
                    <li><a href="#">About</a></li>
                    <li><a href="#">Help</a></li>
                </ul>
            </nav>

        </section>
    </header>

    <section class="left_bar">
        <div class="search_bar">
            <span class="material-icons">search</span>
            <input type="text" placeholder="Search on twitter">
        </div>
    </section>

</body>

</html>