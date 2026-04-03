<?php 

require_once '../database/koneksi.php';
session_start();

function e($string) 
{
    return htmlspecialchars(trim($string), ENT_QUOTES, 'UTF-8');
}

if (isset($_POST['login'])) {
    $email = e($_POST['email']);
    $password = e($_POST['password']);

    $sql = "SELECT * FROM login WHERE email = '$email' AND password = '$password'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        session_start();
        $row = $result->fetch_assoc();

        $_SESSION['username'] = $row['username'];
        $_SESSION['email'] = $row['email'];
        $_SESSION['isLogin'] = true;
        $_SESSION['role'] = $row['role'];

        header('location: ../dashboard.php');
        exit();
    } else {
        echo 'email atau password salah';
    }
}