<?php
session_start();
require_once "functions.php";
$users = [];
$city = "";
$searchStarted = false;

if(isset($_GET["city"])) {
    $searchStarted = true;
    $city = trim($_GET["city"]);

    if($city !== ""){
        $users = findUserByCity($city);
    } 
}   

?>

!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Список пользователей с опред города</title>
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
    <h2>Поиск по городу</h2>



    <form action="searchUsers.php" method="get">
        <div class="form-group">
            <label for="city">Город</label>
            <input
            id="city"
            type="text"
            name="city"
            value="<?php echo htmlspecialchars($city) ?>"
            placeholder="Например Москва"
            >
        </div>
        <button type="submit">Найти</button>

        <?php  if($city !== ""): ?>
        <a href="searchUsers.php" class="reset-link">Сбросить</a>
        <?php endif; ?>
    </form>
<?php if ($searchStarted): ?>
    <h2>Результаты поиска</h2>

    <?php if ($city === ""): ?>
        <p class="error">Введите название города.</p>
    <?php elseif (count($users) === 0): ?>
        <p>Пользователи из города "<?php echo htmlentities($city); ?>" не найдены.</p>
    <?php else: ?>
        <p class="success">Найдено пользователей: <?php echo count($users); ?></p>

        <table>
            <tr>
                <th>ID</th>
                <th>Login</th>
                <th>Email</th>
                <th>Name</th>
                <th>Age</th>
                <th>City</th>
                <th>Profile</th>
            </tr>

            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?php echo htmlspecialchars($user["id"]); ?></td>
                    <td><?php echo htmlspecialchars($user["login"]); ?></td>
                    <td><?php echo htmlspecialchars($user["email"]); ?></td>
                    <td><?php echo htmlspecialchars($user["name"]); ?></td>
                    <td><?php echo htmlspecialchars($user["age"]); ?></td>
                    <td><?php echo htmlspecialchars($user["city"]); ?></td>
                    <td>
                        <a href="profile.php?id=<?php echo urldecode($user["id"]); ?>">
                            Открыть
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
<?php endif; ?>
</div>        
</div>
</div>
</body>
</html>