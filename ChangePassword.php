<?php

session_start();

require_once "functions.php";


if(!isAuth()){
    header("Location: login.php");
    exit;
}

$currentUser = getCurrentUser();

if($currentUser === null){
    unset($_SESSION["login"]);
    session_destroy();

    header("Location: login.php");
    exit;
}


$message = "";
$messageClass = "";


if($_SERVER["REQUEST_METHOD"] === "POST"){
    $oldPassword = isset($_POST["old_password"])
    ? $_POST["old_password"]
    :"";
    $newPassword = isset($_POST["new_password"])
    ? $_POST["new_password"]
    : "";
    $confirmpassword = isset($_POST["confirm_password"])
    ? $_POST["confirm_password"]
    : "";

if ($oldPassword === "" || $newPassword === "" ||  $confirmpassword === "") {
    $message = "Заполните все поля";
    $messageClass = "error";
} elseif (!password_verify($oldPassword, $currentUser["password"])) {
    $message = "Старый пароль указан неверно";
    $messageClass = "error";
} elseif (strlen($newPassword) < 4) {
    $message = "Слишком маленький пароль";
    $messageClass = "error";
} elseif ($newPassword !==  $confirmpassword) {
    $message = "Новый пароль и подтверждение не совпадают.";
    $messageClass = "error";
} elseif (password_verify($newPassword, $currentUser["password"])) {
    $message = "Новый пароль должен отличаться от старого.";
    $messageClass = "error";
} else {
    $newPasswordHash = password_hash($newPassword, PASSWORD_DEFAULT);

    updateUserPassword($currentUser["id"], $newPasswordHash);
    $message = "Пароль успешно изменён.";
    $messageClass = "success";

    $currentUser = getCurrentUser();
}
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <link rel="stylesheet" href="style.css">
    <title>Смена пароля</title>
</head>
<body>
    <div class="container">
        <h1>Смена пароля</h1>

        <nav class="menu">
            <a href="index.php">Главная</a>
            <a href="showUsers.php">Пользователи</a>
            <a href="searchUser.php">Поиск</a>
            <a href="cabinet.php">Лич кабинет</a>
            <a href="ChangePassword.php">сменить пароль </a>
            <a href="logoutp.php">Выход</a>
        </nav>

        <div class="card">
            <h2>изменение пароля пользователя <?php echo htmlspecialchars($currentUser["login"]); ?></h2>

            <?php if($message !== ""): ?>
                <p class="<?php echo $messageClass ?>">
                    <?php echo htmlspecialchars($message) ?>
                </p>
                <?php endif; ?>


                <form action="ChangePassword.php" method="post">
                    <div class="form-group">
                    <label for="old_password">Старый пароль</label>
                    <input type="password" name="old_password" id="old_password" autocomplete="current-password"
                    >
                    </div>
                    <div class="form-group">
                        <label for="new_password">Новый пароль</label>
                        <input type="password" name="new_password"  id="new_password" autocomplete="new-password"
                        >
                    </div>
                    <div class="form-group">
                        <label for="confirm_password">подтверждение нового пароля</label>
                        <input type="password" name="confirm_password"  id="confirm_password" autocomplete="new-password">
                    </div>
                    <button type="submit">Изменить пароль</button>
                </form>
        </div>
    </div>
</body>
</html>