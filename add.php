<?php
$host = 'db';
$user = 'user';
$pass = '1234';
$db   = 'my_database';

$conn = new mysqli($host, $user, $pass, $db);

if(empty($_POST['login'])) exit ("login is empty");
if(empty($_POST['password'])) exit ("password is empty");

$sql = "INSERT INTO users (login, password) VALUES ('".$_POST['login']."', '".$_POST['password']."')";

$conn->query($sql);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$conn->close();
header("Location: /index.php");
exit;