<?php

session_start();
    require_once "functions.php";
    $users = readUsers();
?>


<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Список пользователей</title>
</head>
<body>
    <div class="container">
   <nav class="menu">
        <a href="index.php">Главная</a>

        <?php if (isAuth()): ?>
            <a href="cabinet.php">Личный кабинет</a>
            <a href="showUsers.php">Пользователи</a>
            <a href="logoutp.php">Выход</a>
        <?php else: ?>
            <a href="addUser.php">Регистрация</a>
            <a href="login.php">Вход</a>
            <a href="showUsers.php">Пользователи</a>
        <?php endif; ?>
    </nav>

    <hr>
<div class="card">
    <?php

            if (count($users) === 0)
            {
                echo "<p>Пользователей пока нет</p>";
            }
            else
            {
                echo "<table border='1'>";
                    echo "<tr>";
                        echo"<th>ID<th>";
                        echo "<th>Логин</th>";
                        echo "<th>Пароль</th>";
                        echo "<th>Email</th>";
                        echo "<th>Name</th>";
                        echo "<th>City</th>";
                        echo "<th>Age</th>";
                    echo "</tr>";

                    foreach ($users as $user)
                    {
                        $id = htmlspecialchars($user["id"]);
                        $login = htmlspecialchars($user["login"]);
                        $password = htmlspecialchars($user["password"]);
                        $email = htmlspecialchars($user["email"]);
                        $name = htmlspecialchars($user["name"]);
                        $age = htmlspecialchars($user["age"]);
                        $city = htmlspecialchars($user["city"]);

                        $profileUrl = "profile.php?login=" . urlencode($user["login"]);


                        echo "<tr>";
                            echo"<th>$id<th>";
                            echo "<td>$login</td>";
                            echo "<td>$password</td>";
                            echo "<td>$email[2]</td>";
                            echo "<td>$name</td>";
                            echo "<td>$age</td>";
                            echo "<td>$city</td>";
                            echo "<td><a href='$profileUrl'>Открыть</a></td>";                            
                        echo "</tr>";                   
                    }       

                echo "</table>";
            }
    ?>
</div>
</div>
</body>
</html>