<?php
if (defined('TE_NN_HEADER_INCLUDED')) {
    return; // если уже подключён — выходим (без фатала)
}
define('TE_NN_HEADER_INCLUDED', true);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="TeNNine - Музыка твоей души">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>TeNNine — Музыка твоей души</title>

    <link rel="icon" href="/img/core-img/favicon.ico">

    <!-- Bootstrap, плагины и шрифты -->
    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/classy-nav.css">
    <link rel="stylesheet" href="/css/owl.carousel.min.css">
    <link rel="stylesheet" href="/css/animate.css">
    <link rel="stylesheet" href="/css/magnific-popup.css">
    <link rel="stylesheet" href="/css/font-awesome.min.css">
    <link rel="stylesheet" href="/css/one-music-icon.css">
    <link rel="stylesheet" href="/css/audioplayer.css">
    <link rel="stylesheet" href="/css/event.css">
    <link rel="stylesheet" href="/css/style.css">

    <!-- Шрифты -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Rubik:wght@400;500;700&display=swap" rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&family=Rubik:ital,wght@0,300..900;1,300..900&display=swap"
        rel="stylesheet">
</head>

<div id="playerAlert" class="player-alert"></div>

<body>
    <!-- Прелоадер -->
    <div class="preloader d-flex align-items-center justify-content-center">
        <div class="lds-ellipsis">
            <div></div>
            <div></div>
            <div></div>
            <div></div>
        </div>
    </div>

    <!-- Шапка сайта -->
    <header class="header-area">
        <!-- Navbar Area -->
        <div class="oneMusic-main-menu">
            <div class="classy-nav-container breakpoint-off">
                <div class="container">
                    <!-- Menu -->
                    <nav class="classy-navbar justify-content-between" id="oneMusicNav">

                        <!-- Nav brand -->
                        <a href="index.php?page=home" class="nav-brand">
                            <img src="/img/core-img/logo.png" alt="TeNNine" style="max-height:35px;">
                        </a>

                        <!-- Navbar Toggler -->
                        <div class="classy-navbar-toggler">
                            <span class="navbarToggler"><span></span><span></span><span></span></span>
                        </div>

                        <!-- Menu -->
                        <div class="classy-menu">

                            <!-- Close Button -->
                            <div class="classycloseIcon">
                                <div class="cross-wrap"><span class="top"></span><span class="bottom"></span></div>
                            </div>

                            <!-- Nav Start -->
                            <div class="classynav">
                                <ul>
                                    <li><a href="/index.php?page=home">Главная</a></li>
                                    <li><a href="/index.php?page=albums-store">Релизы</a></li>
                                    <li><a href="/index.php?page=event">События</a></li>
                                    <li><a href="/index.php?page=blog">Новости</a></li>
                                    <li><a href="/index.php?page=contact">Контакты</a></li>
                                </ul>

                                <!-- Login/Register & Cart Button -->
                                <div class="login-register-cart-button d-flex align-items-center">
                                    <div class="login-register-btn mr-50">

                                        <?php if (isset($_SESSION['user'])): ?>
                                            <!-- ======== Выпадающее меню профиля ======== -->
                                            <div class="profile-menu">
                                                <button class="profile-btn">
                                                    <?php
                                                    $avatarPath = !empty($_SESSION['user']['avatar']) ? htmlspecialchars($_SESSION['user']['avatar']) : '/img/core-img/default-avatar.png';
                                                    ?>
                                                    <img src="<?= $avatarPath ?>" alt="Аватар" class="header-avatar"
                                                        id="headerAvatar">
                                                    <span><?= htmlspecialchars($_SESSION['user']['username']); ?></span>
                                                    <i class="fa fa-chevron-down"></i>
                                                </button>
                                                <div class="profile-dropdown">
                                                    <a href="/auth/profile.php">Профиль</a>
                                                    <a href="/auth/logout.php">Выйти</a>
                                                </div>
                                            </div>
                                        <?php else: ?>
                                            <a href="/auth/login.php">Авторизация</a>
                                            <label></label>
                                            <a href="/auth/register.php">Регистрация</a>
                                        <?php endif; ?>

                                    </div>
                                </div>
                            </div>
                            <!-- Nav End -->

                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </header>