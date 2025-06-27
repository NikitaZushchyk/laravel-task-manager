<?php
session_start();
require_once 'conn.php';

$login = trim($_POST['login'] ?? '');
$password = trim($_POST['password'] ?? '');

if ($login === '' || $password === '') {
    $_SESSION['error'] = 'Пожалуйста, введите логин и пароль';
    header('Location: reg.php');
    exit;
}

$stmt = $conn->prepare("SELECT id FROM users WHERE login = ?");
$stmt->bind_param("s", $login);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $_SESSION['error'] = "Такой логин уже существует";
    header('Location: reg.php');
    exit;
}

$passwordHash = password_hash($_POST['password'], PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users (login, password) VALUES (?, ?)");
$stmt->bind_param("ss", $_POST['login'], $passwordHash);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    $_SESSION['user'] = ['login' => $login];
    header('Location: main.php');
    exit;
} else {
    echo "Ошибка при регистрации";
}