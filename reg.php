<?php session_start()?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Crud</title>
    <link rel="stylesheet" href="main.css">
</head>
<body>

<form method="post" action="add.php">
    <label> Логин
        <input type="text" name="login">
    </label><br>
    <label> Пароль
        <input type="text" name="password">
    </label><br>
    <input type="submit" value="Зарегистироваться">
    <p>
        Войти - <a href ="index.php">Тута</a>
    </p>
    <p class="message"> <?php
        if (isset($_SESSION['error'])) {
            echo $_SESSION['error'];
            unset($_SESSION['error']);
        }
        ?></p>
</form>
</body>
</html>