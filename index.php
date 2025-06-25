<?php
echo date("l jS \of F Y h:i:s A") . "<br>";

$host = 'db';
$user = 'user';
$pass = '1234';
$db   = 'my_database';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Connected to MySQL successfully!";
echo "<br>";



$conn->close();
