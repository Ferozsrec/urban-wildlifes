<?php
session_start();

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isUser() {
    return isset($_SESSION['role']) && $_SESSION['role'] == 'user';
}

function isWorker() {
    return isset($_SESSION['role']) && $_SESSION['role'] == 'worker';
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] == 'admin';
}

function redirectIfNotLoggedIn() {
    if (!isLoggedIn()) {
        header("Location: /urban-expansion-project/auth/login.php");
        exit();
    }
}

function redirectIfNotAdmin() {
    redirectIfNotLoggedIn();
    if (!isAdmin()) {
        header("Location: /urban-expansion-project/dashboards/user/dashboard.php");
        exit();
    }
}

function redirectIfNotWorker() {
    redirectIfNotLoggedIn();
    if (!isWorker() && !isAdmin()) {
        header("Location: /urban-expansion-project/dashboards/user/dashboard.php");
        exit();
    }
}
?>