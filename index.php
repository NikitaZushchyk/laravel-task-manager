<?php
echo date("l jS \of F Y h:i:s A") . "<br>";?>
<form method="post" action="add.php">
    <label>
        <input type="text" name="login">
    </label><br>
    <label>
        <input type="text" name="password">
    </label><br>
    <input type="submit" value="Добавить">
</form>