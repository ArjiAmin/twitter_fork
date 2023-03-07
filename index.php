<?php

session_start();

if (isset($_SESSION['username'])) {
    header('Location: ./views/home/home.php');
}else{
    include_once './views/login/login.php';
};
