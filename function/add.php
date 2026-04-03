<?php
include_once '../database/koneksi.php';

if (isset($_POST['add'])) {
    $email = $_POST['email'];
    $username = $_POST['username'];
    $role = $_POST['role'];

    try {
        $conn->query("INSERT INTO login (email, username, role) VALUES ('$email', '$username', '$role')");
        header('location: ../crud/index.php');
        exit(); 
    } catch (mysqli_sql_exception $e) {
        echo 'sepertinya ada yang salah', 401;
    }
}