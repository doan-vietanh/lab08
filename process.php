<?php
session_start();


$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';
$token = $_POST['token'] ?? '';


if ($username === 'Doan Viet Anh' && $password === '106202446') {

    $_SESSION['user'] = $username;
    $_SESSION['token'] = $token;
    header('Location: welcome.php');
    exit();
} else {
 
    echo "Invalid login. <a href='login.html'> Try Again </a>";
}
?>