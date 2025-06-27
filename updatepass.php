<?php session_start()?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Crud</title>
    <link rel="stylesheet" href="main.css">
</head>
<body>
<form action="update.php" method="post">
    <label> Новый пароль
        <input type="text" name="new_password">
    </label>
    <input type="submit" value="Изменить">
</form>
<p class="message"> <?php
    if (isset($_SESSION['error'])) {
        echo $_SESSION['error'];
        unset($_SESSION['error']);
    }
    ?></p>
<p>
    Вернутся назад - <a href="main.php">Тута</a>
</p>
</body>
</html>