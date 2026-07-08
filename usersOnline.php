<?php
session_start();
require_once "functions.php";
$user = getCurrentUser();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Пользователи онлайн</title>
</head>
<body>
    <div class="container">
        <h1>Онлайн странички</h1>

        <nav class="menu">
            <?php if (isAuth()): ?>
                <a href="cabinet.php">Личный кабинет</a>
                <a href="showUsers.php">Пользователи</a>
            <?php else: ?>
              
            <?php endif; ?>
        </nav>

        <?php if(isAuth()): ?>
            <p>Прямо сейчас на сайте: <?php echo htmlspecialchars($user["login"]); ?></p>
        <?php else: ?>
             <p>Войдите в аккаунт</p>
                <a href="index.php">Перейти на главную</a>
        <?php endif; ?> 
    </div>      
</body>
</html>

