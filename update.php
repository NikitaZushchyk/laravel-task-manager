<?php
session_start();
require_once 'conn.php';

$password = trim($_POST['new_password'] ?? '');

if ($password === '') {
    $_SESSION['error'] = 'Пожалуйста, введите новый пароль';
    header('Location: updatepass.php');
    exit;
}
$login = $_SESSION['user']['login'] ?? '';
if ($login === '') {
    $_SESSION['error'] = 'Ошибка авторизации';
    header('Location: index.php');
    exit;
}
$stmt = $conn->prepare("UPDATE users SET password = ? WHERE login = ?");
$stmt->bind_param("ss", $password, $login);
$stmt->execute();
$stmt->close();

header('Location: main.php');
exit;