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

    <!-- Ajax -->
    <script src="https://code.jquery.com/jquery-3.3.1.min.js" integrity="sha256-FgpCb/KJQlLNfOu91ta32o/NMZxltwRo8QtmkMRdAu8=" crossorigin="anonymous" defer></script>

    <link rel="icon" type="image/x-icon" href="/views/favicon.ico">
    <!-- Scripts -->
    <script src="/views/home/requests.js" defer></script>

</head>

<body style="background-color: black; color: white;">
    <?php
    echo 'Welcome, ' . $_SESSION['username'] . '!<br>';
    ?>

    <div class="col-lg-12 logout-button-container">
        <button type="button" id="logout-btn" class="lougout-btn">LOGOUT</button>
    </div>
</body>

</html>