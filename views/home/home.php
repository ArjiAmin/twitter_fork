<?php

session_start();

if (!isset($_SESSION['username'])) {
    header('Location: /views/login/login.php');
};
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>


    <link rel="icon" type="image/x-icon" href="/views/favicon.ico">
    <script src="/views/home/requests.js" defer></script>

</head>

<body>
    <?php
    echo 'Welcome, ' . $_SESSION['username'] . '!<br>';
    ?>

    <div class="col-lg-12 logout-button-container">
        <button type="button" id="logout-btn" class="lougout-btn">LOGOUT</button>
    </div>
</body>

</html>