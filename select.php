<?php
session_start();
require_once 'conn.php';

$login = trim($_POST['login'] ?? '');
$password = trim($_POST['password'] ?? '');

if ($login === '' || $password === '') {
    $_SESSION['error'] = 'Пожалуйста, введите логин и пароль';
    header('Location: index.php');
    exit;
}

$stmt = $conn->prepare("SELECT * FROM users WHERE login = ?");
$stmt->bind_param("s", $login);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $_SESSION['user'] = ['login' => $login];
    header('Location: main.php');
    $conn->close();
    exit;
} else {
    $_SESSION['error'] = 'Неправильный логин или пароль';
    header('Location: index.php');
    exit;
}