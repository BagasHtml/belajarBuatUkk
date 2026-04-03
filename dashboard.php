<?php
include_once 'database/koneksi.php';
session_start();

function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

if ($_SESSION['isLogin'] == false) {
    header('location: index.php');
    exit();
}

if ($_SESSION['role'] !== 'admin') {
    header('location: dashboard_operator.php');
    exit();
}

$username = $_SESSION['username'];
$email = $_SESSION['email'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div>
      <div>
        <a href="crud/index.php">Kelola User</a>
      </div>
    </div>

    <h1>dashboard admin</h1>
    <b><?= e($username) ?></b> <br />
    <b><?= e($email) ?></b>

    <form action="function/logout.php" method="post">
        <button name="logout" method="post">Logout</button>
    </form>
</body>
</html>