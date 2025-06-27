<?php session_start()?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Crud</title>
    <link rel="stylesheet" href="main.css">
</head>
<body>
<?php
    if(isset($_SESSION['user'])){
        echo '<pre>';
        print_r($_SESSION['user']);
        echo '</pre>';
    }
?>
<form action="delete.php" method="post">
    <button>Удалить запись</button>
</form>
<p>
    Изменить пароль - <a href ="updatepass.php">Тута</a>
</p>
</body>
</html>