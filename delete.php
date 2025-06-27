<?php
session_start();
require_once 'conn.php';

if (isset($_SESSION['user']['login'])) {
    $stmt = $conn->prepare("DELETE FROM users WHERE login = ?");
    $stmt->bind_param("s", $_SESSION['user']['login']);
    $stmt->execute();
    $stmt->close();
}

$conn->close();
header("Location: index.php");
exit;