<?php
include_once '../database/koneksi.php';
session_start();

// Ambil ID dari URL
$id = $_GET['id'];

if (isset($_POST['edit'])) {
    $id = $_POST['id'];
    $email = $_POST['email'];
    $username = $_POST['username'];
    $role = $_POST['role'];

    // 1. Jalankan Update ke Database
    $query = "UPDATE login SET email = '$email', username = '$username', role = '$role' WHERE id = '$id'";
    $conn->query($query);

    // 3. Redirect
    header('location: ../crud/index.php');
    exit();
}
?>