<?php

session_start();


    require_once "functions.php";

    $users = readUsers();
    $usersCount = count($users);

    $lastUserText = "";

    if (isset($_COOKIE["last_login"]))
    {
        $lastLogin = $_COOKIE["last_login"];
        $user = findUserByLogin($lastLogin);
        if ($user !== null)
        {
            $lastLogin = $_COOKIE["last_login"];
        }
        else
        {
            $lastUserText = $lastLogin;
        }    
    }
?>


<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
   <link rel="stylesheet" href="style.css">
    <title>Главная страница</title>
</head>
<body>
    <h1>Регистрация пользователей</h1>
<div class="container">
   <nav class="menu">
        <a href="index.php">Главная</a>

        <?php if (isAuth()): ?>
            <a href="cabinet.php">Личный кабинет</a>
            <a href="showUsers.php">Пользователи</a>
            <a href="logoutp.php">Выход</a>
            <a href="usersOnline.php">Онлайн пользователи</a>
            <a href="searchUser.php">Пользователи с Элисты</a>
        <?php else: ?>
            <a href="addUser.php">Регистрация</a>
            <a href="login.php">Вход</a>
            <a href="showUsers.php">Пользователи</a>
             <a href="usersOnline.php">Онлайн пользователи</a>
        <?php endif; ?>
    </nav>

    <div class="card">
        <h2>страница Регистрации</h2>
    <p>Это страница PHP-приложения </p>

    <p class='count'>Количетсво пользователей <?php
        echo $usersCount;
    ?> </p>

    <?php if($lastUserText !== ""): ?>
        <p class="success">
            Последний пользователь
            <?php echo htmlspecialchars($lastUserText) ?>
        </p>
        <?php endif; ?>

    <p>Используйте страницу Регистрации</p>
    </div>
    </div>
</body>
</html>