<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($username === 'admin' && $password === '111') {
        $_SESSION['username'] = $username;
        header("Location: home.php");
        exit();
    } else {
        header("Location: login.php?error=Username atau Password salah!");
        exit();
    }
} else {
    header("Location: login.php");
    exit();
}
?>
