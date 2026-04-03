<?php 

require_once '../database/koneksi.php';

function e($string) 
{
    return htmlspecialchars(trim($string), ENT_QUOTES, 'UTF-8');
}

if (isset($_POST['login'])) {
    $email = e($_POST['email']);
    $password = e($_POST['password']);
    $username = e($_POST['username']);
    $role = e('operator');

    $sql = "INSERT INTO login (email, username, password, role) VALUES ('$email', '$username', '$password', 'operator')";

    try {
        if ($conn->query($sql)) {
            header('location: ../index.php');
        } else {
            echo 'error database rusak', 500;
        }
    } catch (mysqli_sql_exception $e) {
        echo $e->getMessage();
    }
}