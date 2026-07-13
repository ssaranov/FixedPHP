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
    <div class="card">
        <h2>Зарег Пользователи</h2>

<?php if(count($users) === 0):?>
    <p>Пользователей пока нету</p>
    <?php else: ?>
        <table>
        <tr>
            <th>ID</th>
            <th>Login</th>
            <th>Email</th>
            <th>Name</th>
            <th>Age</th>
            <th>City</th>
            <th>Profile</th>
            <th>Edit</th>
            <th>Delete</th>
        </tr>

        <?php foreach($users as $user): ?>
            <tr>
                <td><?php echo htmlspecialchars($user["id"])?></td>
                <td><?php echo htmlspecialchars($user["login"])?></td>
                <td><?php echo htmlspecialchars($user["email"])?></td>
                <td><?php echo htmlspecialchars($user["name"])?></td>
                <td><?php echo htmlspecialchars($user["age"])?></td>
                <td><?php echo htmlspecialchars($user["city"])?></td>
            </tr>
            <td>
                <a href="profile.php?id=<?php echo urldecode($user["id"]); ?>">Открыть</a>
            </td>
              <td>
                <a href="editUser.php?id=<?php echo urldecode($user["id"]); ?>">Изменить</a>
            </td>
            <td>
                <form action="deleteUser.php" method="post" onsubmit="return confirm('Вы хотите удалить пользователя?');">
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($user["id"]); ?>">
                    <button type="submit" class="delete-button">Удалить</button>
                </form>
            </td>

        <?php endforeach; ?>    
        </table>
        <?php endif; ?>

    </div>


</div>
</div>
</body>
</html>